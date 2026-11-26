<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateExperienceRequest;
use Illuminate\Http\RedirectResponse;

class ExperienceController extends Controller
{
    public function store(StoreCandidateExperienceRequest $request): RedirectResponse
    {
        auth()->user()->candidate->experiences()->create($request->validated());

        return redirect()->route('candidate.profile.edit')->with('success', 'Experiência profissional adicionada.');
    }

    public function update(StoreCandidateExperienceRequest $request, int $experience): RedirectResponse
    {
        $record = auth()->user()->candidate->experiences()->findOrFail($experience);
        $record->update($request->validated());

        return redirect()->route('candidate.profile.edit')->with('success', 'Experiência profissional atualizada.');
    }

    public function destroy(int $experience): RedirectResponse
    {
        auth()->user()->candidate->experiences()->findOrFail($experience)->delete();

        return redirect()->route('candidate.profile.edit')->with('success', 'Experiência profissional removida.');
    }
}
