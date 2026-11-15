<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Services\ResumeTextExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    // Lista todas as vagas disponíveis para o candidato
    public function index()
    {
        $candidate = Auth::user()->candidate;
        $jobs = Job::where('status', 'open')->with('company', 'skills')->latest()->get();

        // Vagas já aplicadas pelo candidato
        $appliedJobIds = $candidate->applications()->pluck('job_id')->toArray();

        return view('candidate.jobs.index', compact('jobs', 'appliedJobIds', 'candidate'));
    }

    // Realizar a candidatura com upload opcional/obrigatório de CV e cálculo de match
    public function store(Request $request, Job $job)
    {
        $candidate = Auth::user()->candidate;

        // Valida o arquivo de currículo caso ele queira enviar um novo no ato da candidatura
        $request->validate([
            'resume' => 'nullable|mimes:pdf,doc,docx|max:2048', // máx 2MB
        ]);

        if ($request->hasFile('resume')) {
            // Deleta o anterior se existir
            if ($candidate->resume_path) {
                Storage::disk('public')->delete($candidate->resume_path);
            }

            $file = $request->file('resume');

            // Salva o novo currículo
            $path = $file->store('curriculums', 'public');

            // Extrai o texto do currículo para comparar com as palavras-chave da vaga
            $resumeText = app(ResumeTextExtractor::class)->extract(
                Storage::disk('public')->path($path),
                $file->getClientOriginalExtension(),
            );

            $candidate->update([
                'resume_path' => $path,
                'resume_text' => $resumeText,
            ]);
        }

        // Garante que o candidato tem currículo cadastrado
        if (! $candidate->resume_path) {
            return back()->withErrors(['resume' => 'Você precisa enviar um Currículo (CV) antes de se candidatar.']);
        }

        // Calcula a porcentagem de match utilizando o método que criamos na Etapa 3
        $matchPercentage = $job->calculateMatchPercentage($candidate);

        // Pega a primeira etapa do Kanban da vaga (ex: "Inscrição")
        $firstStage = $job->stages()->orderBy('order_column')->first();

        // Cria a candidatura
        Application::firstOrCreate(
            [
                'job_id' => $job->id,
                'candidate_id' => $candidate->id,
            ],
            [
                'job_stage_id' => $firstStage ? $firstStage->id : null,
                'match_percentage' => $matchPercentage,
                'status' => 'in_progress',
            ]
        );

        return redirect()->route('candidate.applications.my')->with('success', 'Candidatura realizada com sucesso!');
    }

    // Minhas candidaturas
    public function myApplications()
    {
        $candidate = Auth::user()->candidate;
        $applications = $candidate->applications()->with('job.company', 'stage')->latest()->get();

        return view('candidate.applications.index', compact('applications'));
    }
}
