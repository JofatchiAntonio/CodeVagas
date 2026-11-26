<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\Message;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        $jobs = $company->jobs()->withCount('applications')->latest()->get();
        $jobIds = $jobs->pluck('id');
        $applicationIds = Application::whereIn('job_id', $jobIds)->pluck('id');

        $stats = [
            'jobs' => $jobs->count(),
            'open_jobs' => $jobs->where('status', 'open')->count(),
            'closed_jobs' => $jobs->where('status', 'closed')->count(),
            'pending_moderation' => $jobs->where('moderation_status', 'pending')->count(),
            'applications' => $applicationIds->count(),
            'new_applications' => Application::whereIn('job_id', $jobIds)
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
            'approved' => Application::whereIn('job_id', $jobIds)->where('status', 'approved')->count(),
            'rejected' => Application::whereIn('job_id', $jobIds)->where('status', 'rejected')->count(),
            'interviews' => Interview::whereIn('job_id', $jobIds)
                ->where('status', 'scheduled')
                ->where('scheduled_at', '>=', now())
                ->count(),
            'unread_messages' => Message::whereIn('application_id', $applicationIds)
                ->unreadFor(auth()->id())
                ->count(),
        ];

        $recentApplications = Application::whereIn('job_id', $jobIds)
            ->with(['candidate.user', 'job'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingInterviews = Interview::whereIn('job_id', $jobIds)
            ->with(['application.candidate.user', 'job'])
            ->where('status', 'scheduled')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        return view('company.dashboard', compact('stats', 'jobs', 'recentApplications', 'upcomingInterviews'));
    }
}
