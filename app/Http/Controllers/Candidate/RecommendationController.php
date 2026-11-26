<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Services\JobRecommendationService;
use App\Services\SkillRecommendationService;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function index(
        JobRecommendationService $jobRecommendations,
        SkillRecommendationService $skillRecommendations,
    ): View {
        $candidate = auth()->user()->candidate;

        return view('candidate.recommendations.index', [
            'recommendations' => $jobRecommendations->forCandidate($candidate),
            'skillsToDevelop' => $skillRecommendations->forCandidate($candidate),
        ]);
    }
}
