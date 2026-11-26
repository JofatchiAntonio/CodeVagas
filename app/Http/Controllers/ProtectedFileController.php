<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\LearningMaterial;
use App\Services\CvStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProtectedFileController extends Controller
{
    public function cv(Application $application, CvStorageService $cvStorage): StreamedResponse
    {
        Gate::authorize('view-cv', $application);

        $candidate = $application->candidate;

        abort_unless($candidate && $candidate->resume_path, 404);
        abort_unless($cvStorage->exists($candidate->resume_path), 404);

        return $cvStorage->download(
            $candidate->resume_path,
            $candidate->cv_original_name ?: 'curriculo.pdf',
        );
    }

    public function ownCv(CvStorageService $cvStorage): StreamedResponse
    {
        abort_unless(auth()->user()?->role === 'candidate', 403);

        $candidate = auth()->user()->candidate;

        abort_unless($candidate && $candidate->resume_path, 404);
        abort_unless($cvStorage->exists($candidate->resume_path), 404);

        return $cvStorage->download(
            $candidate->resume_path,
            $candidate->cv_original_name ?: 'curriculo.pdf',
        );
    }

    public function material(Request $request, LearningMaterial $material): StreamedResponse|RedirectResponse
    {
        // URLs assinadas são emitidas apenas para donos da sessão e para
        // materiais de cursos publicados.
        abort_unless((int) $request->query('uid') === auth()->id(), 403);

        $material->loadMissing('course');
        abort_unless($material->course?->is_published, 404);

        if ($material->url) {
            abort_unless(Str::startsWith($material->url, ['http://', 'https://']), 404);

            $host = parse_url($material->url, PHP_URL_HOST);
            $allowed = array_map('strtolower', (array) config('trust.material_url_hosts', []));
            abort_unless($host !== false && $host !== null && in_array(strtolower($host), $allowed, true), 404);

            return redirect()->away($material->url);
        }

        abort_unless($material->path, 404);
        abort_unless(Storage::disk('materials')->exists($material->path), 404);

        return Storage::disk('materials')->download($material->path, $material->title);
    }
}
