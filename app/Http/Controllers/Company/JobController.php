<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $jobs = $company->jobs()->withCount('applications')->latest()->get();

        return view('company.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $skills = Skill::all();

        return view('company.jobs.create', compact('skills'));
    }

    public function show(Job $job)
    {
        $company = Auth::user()->company;

        abort_if(! $company, 403);
        abort_unless($job->company_id === $company->id, 403);

        // Candidatos da vaga, do mais compatível para o menos compatível.
        $applications = $job->applications()
            ->with(['candidate.user', 'stage'])
            ->orderByDesc('match_percentage')
            ->get();

        return view('company.jobs.show', compact('job', 'applications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'keywords' => 'nullable|string',
            'work_mode' => 'required|in:remote,on_site,hybrid',
            'location' => 'nullable|string|max:255',
            'skills' => 'array', // IDs das skills selecionadas
        ]);

        $company = Auth::user()->company;

        // Cria a Vaga
        $job = $company->jobs()->create($request->only([
            'title', 'description', 'requirements', 'keywords', 'work_mode', 'location',
        ]));

        // Associa as habilidades/palavras-chave exigidas
        if ($request->has('skills')) {
            $job->skills()->sync($request->skills);
        }

        // Cria as etapas padrões do processo seletivo (Kanban estilo Gupy)
        $defaultStages = ['Inscrição', 'Triagem', 'Entrevista Técnica', 'Proposta', 'Contratado'];
        foreach ($defaultStages as $index => $stageName) {
            $job->stages()->create([
                'name' => $stageName,
                'order_column' => $index + 1,
            ]);
        }

        return redirect()->route('company.jobs.index')->with('success', 'Vaga publicada com sucesso!');
    }
}
