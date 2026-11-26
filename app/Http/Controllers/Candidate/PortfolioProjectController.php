<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidatePortfolioProjectRequest;
use Illuminate\Http\RedirectResponse;

class PortfolioProjectController extends Controller
{
    public function store(StoreCandidatePortfolioProjectRequest $request): RedirectResponse
    {
        auth()->user()->candidate->portfolioProjects()->create($request->validated());

        return redirect()->route('candidate.profile.edit')->with('success', 'Projeto adicionado ao portfólio.');
    }

    public function update(StoreCandidatePortfolioProjectRequest $request, int $project): RedirectResponse
    {
        $record = auth()->user()->candidate->portfolioProjects()->findOrFail($project);
        $record->update($request->validated());

        return redirect()->route('candidate.profile.edit')->with('success', 'Projeto atualizado.');
    }

    public function destroy(int $project): RedirectResponse
    {
        auth()->user()->candidate->portfolioProjects()->findOrFail($project)->delete();

        return redirect()->route('candidate.profile.edit')->with('success', 'Projeto removido.');
    }
}
