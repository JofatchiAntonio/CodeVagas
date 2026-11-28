<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\SubmitQuizRequest;
use App\Models\Course;
use App\Models\Job;
use App\Models\KnowledgeQuiz;
use App\Models\LearningMaterial;
use App\Models\LearningPath;
use App\Models\QuizAttempt;
use App\Services\SkillRecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(SkillRecommendationService $skillRecommendations): View
    {
        $courses = Course::where('is_published', true)->with('materials')->latest()->get();
        $paths = LearningPath::latest()->get();
        $internships = Job::visibleToCandidates()
            ->where('experience_level', 'internship')
            ->with('company', 'skills')
            ->latest()
            ->limit(4)
            ->get();

        $recommendedSkills = auth()->user()->candidate
            ? $skillRecommendations->forCandidate(auth()->user()->candidate, 4)
            : collect();

        return view('learning.index', compact('courses', 'paths', 'internships', 'recommendedSkills'));
    }

    public function courseShow(Course $course): View
    {
        abort_unless($course->is_published, 404);

        $course->load('materials', 'quizzes');

        return view('learning.courses.show', compact('course'));
    }

    public function pathShow(LearningPath $learningPath): View
    {
        $learningPath->load(['courses' => fn ($query) => $query->where('is_published', true)]);

        return view('learning.paths.show', ['path' => $learningPath]);
    }

    public function materialShow(LearningMaterial $material): View
    {
        $material->loadMissing('course');
        abort_unless($material->course?->is_published, 404);

        $downloadUrl = $material->path
            ? URL::temporarySignedRoute(
                'private.materials',
                now()->addMinutes(config('trust.cv_ttl_minutes')),
                ['material' => $material->id, 'uid' => auth()->id()],
            )
            : null;

        return view('learning.materials.show', compact('material', 'downloadUrl'));
    }

    public function quizShow(KnowledgeQuiz $quiz): View
    {
        $quiz->loadMissing('course');
        abort_unless($quiz->course?->is_published, 404);

        $quiz->load('questions');

        $previousAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', auth()->id())
            ->latest()
            ->first();

        return view('learning.quizzes.show', compact('quiz', 'previousAttempt'));
    }

    public function quizSubmit(SubmitQuizRequest $request, KnowledgeQuiz $quiz): RedirectResponse
    {
        $quiz->loadMissing('course');
        abort_unless($quiz->course?->is_published, 404);

        $questions = $quiz->questions;
        $answers = $request->validated('answers');
        $correct = 0;

        foreach ($questions as $question) {
            $selected = $answers[$question->id] ?? null;

            if (is_numeric($selected) && (int) $selected === $question->correct_option_index) {
                $correct++;
            }
        }

        $total = $questions->count();
        $score = $total > 0 ? (int) round(($correct / $total) * 100) : 0;

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'score' => $score,
            'passed' => $total > 0 && $score >= $quiz->passing_score,
            'answers' => $answers,
        ]);

        return back()->with('quizResult', [
            'score' => $score,
            'passed' => $total > 0 && $score >= $quiz->passing_score,
            'correct' => $correct,
            'total' => $total,
        ]);
    }

    public function recommendations(SkillRecommendationService $skillRecommendations): View
    {
        $candidate = auth()->user()->candidate;

        abort_unless($candidate, 403);

        return view('learning.recommendations', [
            'skills' => $skillRecommendations->forCandidate($candidate),
        ]);
    }

    public function internships(): View
    {
        $jobs = Job::visibleToCandidates()
            ->where('experience_level', 'internship')
            ->with('company', 'skills')
            ->latest()
            ->paginate(12);

        return view('learning.internships', compact('jobs'));
    }
}
