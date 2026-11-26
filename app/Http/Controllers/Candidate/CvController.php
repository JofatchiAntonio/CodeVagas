<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Services\CandidateCvService;
use Illuminate\View\View;

class CvController extends Controller
{
    public function __construct(private CandidateCvService $cvService) {}

    public function show(): View
    {
        $candidate = $this->candidate();

        return view('candidate.cv.show', [
            'candidate' => $candidate,
            'cv' => $this->cvService->document($candidate),
            'checklist' => $this->cvService->checklist($candidate),
        ]);
    }

    public function print(): View
    {
        $candidate = $this->candidate();

        return view('candidate.cv.print', [
            'cv' => $this->cvService->document($candidate),
        ]);
    }

    private function candidate(): Candidate
    {
        return auth()->user()->candidate()
            ->with(['user', 'skills', 'educations', 'experiences', 'portfolioProjects'])
            ->firstOrFail();
    }
}
