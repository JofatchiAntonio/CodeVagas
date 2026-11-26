<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\StoreInterviewRequest;
use App\Models\Application;
use App\Models\Interview;
use App\Models\Job;
use App\Services\InAppNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InterviewController extends Controller
{
    /**
     * Todas as entrevistas da empresa, independentemente da vaga.
     */
    public function all(): View
    {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        $interviews = Interview::query()
            ->whereHas('job', fn ($jobs) => $jobs->where('company_id', $company->id))
            ->with(['application.candidate.user', 'job'])
            ->orderByDesc('scheduled_at')
            ->paginate(15);

        return view('company.interviews.all', compact('interviews'));
    }

    public function index(Job $job, Application $application): View
    {
        $this->assertOwnership($job, $application);

        $interviews = $application->interviews()->with('creator')->get();

        return view('company.interviews.index', compact('job', 'application', 'interviews'));
    }

    public function create(Job $job, Application $application): View
    {
        $this->assertOwnership($job, $application);

        return view('company.interviews.create', compact('job', 'application'));
    }

    public function store(
        StoreInterviewRequest $request,
        Job $job,
        Application $application,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $this->assertOwnership($job, $application);

        $interview = $application->interviews()->create([
            'job_id' => $job->id,
            'scheduled_at' => $request->validated('scheduled_at'),
            'duration_minutes' => $request->validated('duration_minutes'),
            'location' => $request->validated('location'),
            'meeting_url' => $request->validated('meeting_url'),
            'notes' => $request->validated('notes'),
            'status' => $request->validated('status') ?: 'scheduled',
            'created_by' => auth()->id(),
        ]);

        $this->notifyCandidate($application, $interview, $notifier, 'Entrevista agendada');

        return redirect()->route('company.jobs.interviews.index', [$job, $application])
            ->with('success', 'Entrevista agendada.');
    }

    public function edit(Job $job, Application $application, Interview $interview): View
    {
        $this->assertInterviewOwnership($job, $application, $interview);

        return view('company.interviews.edit', compact('job', 'application', 'interview'));
    }

    public function update(
        StoreInterviewRequest $request,
        Job $job,
        Application $application,
        Interview $interview,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $this->assertInterviewOwnership($job, $application, $interview);

        $interview->update([
            'scheduled_at' => $request->validated('scheduled_at'),
            'duration_minutes' => $request->validated('duration_minutes'),
            'location' => $request->validated('location'),
            'meeting_url' => $request->validated('meeting_url'),
            'notes' => $request->validated('notes'),
            'status' => $request->validated('status') ?: 'scheduled',
        ]);

        $this->notifyCandidate($application, $interview, $notifier, 'Entrevista atualizada');

        return redirect()->route('company.jobs.interviews.index', [$job, $application])
            ->with('success', 'Entrevista atualizada.');
    }

    public function destroy(Job $job, Application $application, Interview $interview): RedirectResponse
    {
        $this->assertInterviewOwnership($job, $application, $interview);

        $interview->delete();

        return redirect()->route('company.jobs.interviews.index', [$job, $application])
            ->with('success', 'Entrevista removida.');
    }

    private function assertOwnership(Job $job, Application $application): void
    {
        abort_unless(auth()->user()->company?->id === $job->company_id, 403);
        abort_unless($application->job_id === $job->id, 404);
    }

    private function assertInterviewOwnership(Job $job, Application $application, Interview $interview): void
    {
        $this->assertOwnership($job, $application);
        abort_unless($interview->application_id === $application->id, 404);
    }

    private function notifyCandidate(
        Application $application,
        Interview $interview,
        InAppNotifier $notifier,
        string $title,
    ): void {
        $user = $application->candidate?->user;

        if (! $user) {
            return;
        }

        $notifier->notify(
            $user,
            'interview_updated',
            $title,
            'A entrevista da vaga "'.$interview->job->title.'" foi agendada para '.$interview->scheduled_at->format('d/m/Y H:i').'.',
            ['interview_id' => $interview->id, 'application_id' => $application->id],
        );
    }
}
