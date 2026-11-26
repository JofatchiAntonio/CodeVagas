<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\CloseJobRequest;
use App\Http\Requests\Company\StoreJobRequest;
use App\Http\Requests\Company\UpdateApplicationStatusRequest;
use App\Http\Requests\Company\UpdateJobRequest;
use App\Models\Application;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\InAppNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;
        $jobs = $company->jobs()->withCount('applications')->latest()->get();

        return view('company.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $skills = Skill::orderBy('name')->get();

        return view('company.jobs.create', compact('skills'));
    }

    public function show(Job $job)
    {
        $company = auth()->user()->company;

        abort_if(! $company, 403);
        abort_unless($job->company_id === $company->id, 403);

        // Candidatos da vaga, do mais compatível para o menos compatível.
        $applications = $job->applications()
            ->with(['candidate.user', 'candidate.skills', 'stage', 'interviews'])
            ->orderByDesc('match_percentage')
            ->get();

        $explanations = $applications->mapWithKeys(
            fn (Application $application): array => [$application->id => $job->explainMatch($application->candidate)]
        );

        $cvUrls = $applications
            ->filter(fn (Application $application): bool => filled($application->candidate?->resume_path))
            ->mapWithKeys(fn (Application $application): array => [
                $application->id => URL::temporarySignedRoute(
                    'private.cv',
                    now()->addMinutes(config('trust.cv_ttl_minutes', 15)),
                    ['application' => $application->id],
                ),
            ]);

        return view('company.jobs.show', compact('job', 'applications', 'explanations', 'cvUrls'));
    }

    public function edit(Job $job): View
    {
        abort_unless(auth()->user()->can('manage-job', $job), 403);

        return view('company.jobs.edit', [
            'job' => $job,
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function store(
        StoreJobRequest $request,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $company = auth()->user()->company;
        $data = $request->safe()->except('skills');
        $data['status'] = 'open';
        $data['moderation_status'] = config('trust.moderation.auto_approve') ? 'approved' : config('trust.moderation.new_jobs_status', 'pending');
        $data['salary_currency'] = $data['salary_currency'] ?? 'AOA';
        $data['experience_level'] = $data['experience_level'] ?? 'junior';

        $job = $company->jobs()->create($data);
        $job->skills()->sync($request->validated()['skills'] ?? []);

        $this->createDefaultStages($job);
        $this->notifyAdmins($notifier, 'job_pending_moderation', 'Nova vaga aguardando moderação', $job);

        return redirect()->route('company.jobs.index')->with('success', 'Vaga enviada para moderação.');
    }

    public function update(
        UpdateJobRequest $request,
        Job $job,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $data = $request->safe()->except('skills');
        $data['moderation_status'] = config('trust.moderation.auto_approve') ? 'approved' : config('trust.moderation.new_jobs_status', 'pending');
        unset($data['moderation_notes']);

        $job->fill($data)->forceFill([
            'moderation_notes' => null,
            'moderated_at' => null,
            'moderated_by' => null,
        ])->save();
        $job->skills()->sync($request->validated()['skills'] ?? []);

        $this->notifyAdmins($notifier, 'job_pending_moderation', 'Vaga atualizada aguardando moderação', $job);

        return redirect()->route('company.jobs.index')->with('success', 'Vaga atualizada e enviada para nova moderação.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-job', $job), 403);

        $job->delete();

        return redirect()->route('company.jobs.index')->with('success', 'Vaga removida.');
    }

    /**
     * Encerra uma vaga sem a reenviar para moderação: as candidaturas
     * existentes permanecem consultáveis.
     */
    public function close(CloseJobRequest $request, Job $job, ActivityLogger $logger): RedirectResponse
    {
        $previous = ['status' => $job->status];
        $job->update(['status' => 'closed']);

        $logger->log('job.closed', $job, $previous, ['status' => 'closed']);

        return back()->with('success', 'Vaga encerrada. As candidaturas continuam disponíveis para consulta.');
    }

    public function updateApplicationStatus(
        UpdateApplicationStatusRequest $request,
        Job $job,
        Application $application,
        InAppNotifier $notifier,
        ActivityLogger $logger,
    ): RedirectResponse {
        $previous = ['status' => $application->status];
        $status = $request->validated('status');

        $application->update(['status' => $status]);

        if ($application->candidate?->user) {
            $notifier->notify(
                $application->candidate->user,
                'application_status_changed',
                $status === 'approved' ? 'Candidatura aceite' : 'Atualização da candidatura',
                'A empresa '.$job->company->company_name.' atualizou o estado da sua candidatura à vaga "'.$job->title.'".',
                ['application_id' => $application->id, 'job_id' => $job->id, 'status' => $status],
            );
        }

        $logger->log(
            'application.status_changed',
            $application,
            $previous,
            ['status' => $status],
        );

        $message = $status === 'approved'
            ? 'Candidato aceito. Ele já pode ver a decisão nas notificações.'
            : 'Candidato rejeitado. Ele já pode ver a decisão nas notificações.';

        return redirect()->route('company.jobs.show', $job)->with('success', $message);
    }

    private function createDefaultStages(Job $job): void
    {
        $defaultStages = ['Inscrição', 'Triagem', 'Entrevista Técnica', 'Proposta', 'Contratado'];

        foreach ($defaultStages as $index => $stageName) {
            $job->stages()->create([
                'name' => $stageName,
                'order_column' => $index + 1,
            ]);
        }
    }

    private function notifyAdmins(
        InAppNotifier $notifier,
        string $type,
        string $title,
        Job $job,
    ): void {
        foreach (User::where('is_admin', true)->get() as $admin) {
            $notifier->notify(
                $admin,
                $type,
                $title,
                'A vaga "'.$job->title.'" aguarda análise.',
                ['job_id' => $job->id],
            );
        }
    }
}
