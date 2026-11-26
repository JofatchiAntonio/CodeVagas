<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateCvRequest;
use App\Http\Requests\Candidate\UpdateCandidateProfileRequest;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\Skill;
use App\Services\CvStorageService;
use App\Services\ResumeTextExtractor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class CandidateProfileController extends Controller
{
    public function edit(): View
    {
        $candidate = auth()->user()->candidate()->with([
            'skills',
            'educations',
            'experiences',
            'portfolioProjects',
        ])->firstOrFail();

        return view('candidate.profile.edit', [
            'candidate' => $candidate,
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    /**
     * Perfil do candidato visível apenas para empresas que já receberam uma
     * candidatura do mesmo (ou para administradores).
     */
    public function show(Candidate $candidate): View
    {
        $company = auth()->user()->company;

        $allowed = auth()->user()->is_admin || ($company && Application::query()
            ->where('candidate_id', $candidate->id)
            ->whereHas('job', fn ($query) => $query->where('company_id', $company->id))
            ->exists());

        abort_unless($allowed, 403);

        $application = Application::query()
            ->where('candidate_id', $candidate->id)
            ->whereHas('job', fn ($jobs) => $jobs->where('company_id', $company?->id))
            ->latest()
            ->first();

        $candidate->load(['user', 'skills', 'educations', 'experiences', 'portfolioProjects']);

        $cvUrl = $application && filled($candidate->resume_path)
            ? URL::temporarySignedRoute(
                'private.cv',
                now()->addMinutes(config('trust.cv_ttl_minutes', 15)),
                ['application' => $application->id],
            )
            : null;

        return view('company.candidates.show', compact('candidate', 'application', 'cvUrl'));
    }

    public function update(UpdateCandidateProfileRequest $request): RedirectResponse
    {
        $candidate = auth()->user()->candidate;
        $data = $request->safe()->except('skills');
        $data['available_for_internship'] = $request->boolean('available_for_internship');

        $candidate->update($data);
        $candidate->skills()->sync($request->validated()['skills'] ?? []);

        return redirect()->route('candidate.profile.edit')->with('success', 'Perfil atualizado com sucesso.');
    }

    public function storeCv(
        StoreCandidateCvRequest $request,
        CvStorageService $cvStorage,
        ResumeTextExtractor $extractor,
    ): RedirectResponse {
        $candidate = auth()->user()->candidate;
        $file = $request->file('resume');
        $path = $cvStorage->store($file);
        $oldPath = $candidate->resume_path;

        $candidate->forceFill([
            'resume_path' => $path,
            'resume_text' => $extractor->extract($cvStorage->absolutePath($path), $file->getClientOriginalExtension()),
            'cv_original_name' => $file->getClientOriginalName(),
            'cv_uploaded_at' => now(),
        ])->save();

        if ($oldPath && $oldPath !== $path) {
            $cvStorage->delete($oldPath);
        }

        return redirect()->route('candidate.profile.edit')->with('success', 'Currículo guardado num local privado.');
    }

    public function destroyCv(CvStorageService $cvStorage): RedirectResponse
    {
        $candidate = auth()->user()->candidate;

        $cvStorage->delete($candidate->resume_path);

        $candidate->forceFill([
            'resume_path' => null,
            'resume_text' => null,
            'cv_original_name' => null,
            'cv_uploaded_at' => null,
        ])->save();

        return redirect()->route('candidate.profile.edit')->with('success', 'Currículo removido.');
    }
}
