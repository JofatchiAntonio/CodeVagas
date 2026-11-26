<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateEducationRequest;
use Illuminate\Http\RedirectResponse;

class EducationController extends Controller
{
    public function store(StoreCandidateEducationRequest $request): RedirectResponse
    {
        auth()->user()->candidate->educations()->create($request->validated());

        return redirect()->route('candidate.profile.edit')->with('success', 'Formação académica adicionada.');
    }

    public function update(StoreCandidateEducationRequest $request, int $education): RedirectResponse
    {
        $record = auth()->user()->candidate->educations()->findOrFail($education);
        $record->update($request->validated());

        return redirect()->route('candidate.profile.edit')->with('success', 'Formação académica atualizada.');
    }

    public function destroy(int $education): RedirectResponse
    {
        auth()->user()->candidate->educations()->findOrFail($education)->delete();

        return redirect()->route('candidate.profile.edit')->with('success', 'Formação académica removida.');
    }
}
