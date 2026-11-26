<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class CandidateSearchController extends Controller
{
    public function index(Request $request): View
    {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        $search = trim($request->string('q')->toString());
        $skillId = $request->integer('skill') ?: null;
        $status = $request->string('status')->toString();
        $jobId = $request->integer('job') ?: null;

        $candidates = Candidate::query()
            ->whereHas('applications', fn ($applications) => $applications
                ->whereHas('job', fn ($jobs) => $jobs->where('company_id', $company->id)))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereHas('user', function ($users) use ($search): void {
                        $users->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                        ->orWhere('headline', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('bio', 'like', "%{$search}%");
                });
            })
            ->when($skillId, fn ($query) => $query->whereHas('skills', fn ($skills) => $skills->where('skills.id', $skillId)))
            ->when($status, function ($query) use ($status, $company): void {
                $query->whereHas('applications', fn ($applications) => $applications
                    ->where('status', $status)
                    ->whereHas('job', fn ($jobs) => $jobs->where('company_id', $company->id)));
            })
            ->when($jobId, function ($query) use ($jobId, $company): void {
                $query->whereHas('applications', fn ($applications) => $applications
                    ->where('job_id', $jobId)
                    ->whereHas('job', fn ($jobs) => $jobs->where('company_id', $company->id)));
            })
            ->with([
                'user',
                'skills',
                'applications' => fn ($applications) => $applications
                    ->whereHas('job', fn ($jobs) => $jobs->where('company_id', $company->id))
                    ->with('job')
                    ->latest(),
            ])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $cvUrls = [];
        foreach ($candidates as $candidate) {
            if (! filled($candidate->resume_path)) {
                continue;
            }

            foreach ($candidate->applications as $application) {
                $cvUrls[$application->id] = URL::temporarySignedRoute(
                    'private.cv',
                    now()->addMinutes(config('trust.cv_ttl_minutes', 15)),
                    ['application' => $application->id],
                );
            }
        }

        return view('company.candidates.index', [
            'candidates' => $candidates,
            'cvUrls' => $cvUrls,
            'jobs' => $company->jobs()->orderBy('title')->get(['id', 'title']),
            'skills' => Skill::orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'skill' => $skillId,
                'status' => in_array($status, ['in_progress', 'approved', 'rejected'], true) ? $status : '',
                'job' => $jobId,
            ],
        ]);
    }
}
