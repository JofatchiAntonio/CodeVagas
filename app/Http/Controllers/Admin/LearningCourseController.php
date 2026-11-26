<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Learning\ImportYoutubeCourseRequest;
use App\Models\Course;
use App\Services\YouTubeCourseImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LearningCourseController extends Controller
{
    public function __construct(private readonly YouTubeCourseImporter $importer) {}

    public function index(): View
    {
        return view('admin.learning.courses.index', [
            'courses' => Course::where('provider', 'YouTube')
                ->withCount('materials')
                ->latest()
                ->get(),
            'hasApiKey' => $this->importer->hasApiKey(),
        ]);
    }

    public function create(): View
    {
        return view('admin.learning.courses.create', [
            'hasApiKey' => $this->importer->hasApiKey(),
        ]);
    }

    public function store(ImportYoutubeCourseRequest $request): RedirectResponse
    {
        $course = $this->importer->import($request->validated());

        return redirect()->route('admin.learning.courses.index')
            ->with('success', 'Curso do YouTube importado: '.$course->title);
    }

    public function toggle(Course $course): RedirectResponse
    {
        $course->update(['is_published' => ! $course->is_published]);

        return back()->with('success', $course->is_published
            ? 'Curso publicado.'
            : 'Curso retirado da publicação.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        DB::transaction(function () use ($course): void {
            $course->materials()->delete();
            $course->quizzes()->delete();
            $course->delete();
        });

        return back()->with('success', 'Curso removido.');
    }
}
