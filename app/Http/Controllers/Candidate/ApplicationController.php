<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Job;
use App\Models\Notification as AppNotification;
use App\Services\CvStorageService;
use App\Services\InAppNotifier;
use App\Services\ResumeTextExtractor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    // Lista todas as vagas disponíveis para o candidato
    public function index(Request $request): View
    {
        $candidate = auth()->user()->candidate;

        abort_unless($candidate, 403);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'work_mode' => ['nullable', 'in:remote,on_site,hybrid'],
            'experience_level' => ['nullable', 'in:internship,junior,mid,senior,lead'],
            'location' => ['nullable', 'string', 'max:120'],
        ]);

        $jobs = Job::visibleToCandidates()
            ->with('company', 'skills')
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('title', 'like', '%'.$term.'%')
                        ->orWhere('description', 'like', '%'.$term.'%')
                        ->orWhere('requirements', 'like', '%'.$term.'%')
                        ->orWhere('keywords', 'like', '%'.$term.'%');
                });
            })
            ->when($filters['work_mode'] ?? null, fn ($query, string $mode): mixed => $query->where('work_mode', $mode))
            ->when($filters['experience_level'] ?? null, fn ($query, string $level): mixed => $query->where('experience_level', $level))
            ->when($filters['location'] ?? null, fn ($query, string $location): mixed => $query->where('location', 'like', '%'.$location.'%'))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $appliedJobIds = $candidate->applications()->pluck('job_id')->all();
        $favoriteJobIds = $candidate->favoriteJobs()->pluck('jobs_listings.id')->all();

        return view('candidate.jobs.index', compact('jobs', 'appliedJobIds', 'favoriteJobIds', 'candidate'));
    }

    // Realizar a candidatura com upload opcional/obrigatório de CV e cálculo de match
    public function store(
        StoreApplicationRequest $request,
        Job $job,
        CvStorageService $cvStorage,
        ResumeTextExtractor $extractor,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $candidate = auth()->user()->candidate;

        abort_unless($candidate, 403);

        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $oldPath = $candidate->resume_path;
            $path = $cvStorage->store($file);

            $candidate->update([
                'resume_path' => $path,
                'resume_text' => $extractor->extract($cvStorage->absolutePath($path), $file->getClientOriginalExtension()),
                'cv_original_name' => $file->getClientOriginalName(),
                'cv_uploaded_at' => now(),
            ]);

            if ($oldPath && $oldPath !== $path) {
                $cvStorage->delete($oldPath);
            }
        }

        abort_unless($candidate->resume_path, 422, 'Você precisa enviar um Currículo (CV) antes de se candidatar.');

        $match = $job->explainMatch($candidate);
        $firstStage = $job->stages()->orderBy('order_column')->first();

        $application = Application::firstOrCreate(
            [
                'job_id' => $job->id,
                'candidate_id' => $candidate->id,
            ],
            [
                'job_stage_id' => $firstStage?->id,
                'match_percentage' => $match['score'],
                'status' => 'in_progress',
            ]
        );

        if ($application->wasRecentlyCreated && $job->company?->user) {
            $notifier->notify(
                $job->company->user,
                'application_received',
                'Nova candidatura recebida',
                'Uma pessoa candidatou-se à vaga "'.$job->title.'".',
                ['application_id' => $application->id, 'job_id' => $job->id],
            );
        }

        return redirect()->route('candidate.applications.my')->with('success', 'Candidatura realizada com sucesso!');
    }

    // Minhas candidaturas
    public function myApplications(): View
    {
        $candidate = auth()->user()->candidate;
        $applications = $candidate->applications()->with('job.company', 'stage')->latest()->get();

        return view('candidate.applications.index', compact('applications'));
    }

    public function notifications(): View
    {
        $applications = auth()->user()->candidate
            ->applications()
            ->whereIn('status', ['approved', 'rejected'])
            ->with('job.company')
            ->latest('updated_at')
            ->get();

        $notifications = auth()->user()->appNotifications()->paginate(15);

        return view('candidate.notifications.index', compact('applications', 'notifications'));
    }

    public function markNotificationAsRead(AppNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === auth()->id(), 404);

        $notification->update(['read_at' => now()]);

        return back()->with('success', 'Notificação marcada como lida.');
    }

    public function markAllNotificationsAsRead(): RedirectResponse
    {
        auth()->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Todas as notificações foram marcadas como lidas.');
    }
}
