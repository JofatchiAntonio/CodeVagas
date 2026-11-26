<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FavoriteJobController extends Controller
{
    public function index(): View
    {
        $jobs = auth()->user()->candidate
            ->favoriteJobs()
            ->with('company', 'skills')
            ->orderByDesc('favorite_jobs.created_at')
            ->paginate(12);

        return view('candidate.favorites.index', compact('jobs'));
    }

    public function store(Job $job): RedirectResponse
    {
        $visibleJob = Job::visibleToCandidates()->findOrFail($job->id);

        auth()->user()->candidate->favoriteJobs()->syncWithoutDetaching([$visibleJob->id]);

        return back()->with('success', 'Vaga guardada nos favoritos.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        auth()->user()->candidate->favoriteJobs()->detach($job->id);

        return back()->with('success', 'Vaga removida dos favoritos.');
    }
}
