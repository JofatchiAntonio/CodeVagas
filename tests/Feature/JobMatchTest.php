<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Company;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobMatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_match_compares_declared_skills_with_job_keywords(): void
    {
        $job = $this->makeJob(['keywords' => 'PHP, Laravel, REST API, Docker']);
        $candidate = $this->makeCandidate();
        $candidate->skills()->attach(Skill::create(['name' => 'PHP']));
        $candidate->skills()->attach(Skill::create(['name' => 'Laravel']));

        // 2 dos 4 termos são competências declaradas.
        $this->assertSame(50.0, $job->calculateMatchPercentage($candidate));
    }

    public function test_match_ignores_accents_and_casing(): void
    {
        $job = $this->makeJob(['keywords' => 'Comunicação, Gestão de equipas']);
        $candidate = $this->makeCandidate();
        $candidate->skills()->attach(Skill::create(['name' => 'COMUNICACAO']));
        $candidate->skills()->attach(Skill::create(['name' => 'gestao de equipas']));

        $this->assertSame(100.0, $job->calculateMatchPercentage($candidate));
    }

    public function test_resume_text_alone_does_not_influence_the_score(): void
    {
        $job = $this->makeJob(['keywords' => 'PHP, Laravel']);
        $candidate = $this->makeCandidate([
            'resume_text' => 'PHP Laravel PHP Laravel - estado civil: casado, religião: nenhuma, idade: 30',
        ]);

        // Texto livre do CV não é usado: nenhuma competência declarada.
        $this->assertSame(0.0, $job->calculateMatchPercentage($candidate));
    }

    public function test_match_falls_back_to_candidate_skills_without_resume_text(): void
    {
        $job = $this->makeJob(['keywords' => 'PHP, Laravel']);
        $candidate = $this->makeCandidate(['resume_text' => null]);
        $candidate->skills()->attach(Skill::create(['name' => 'PHP']));

        // 1 de 2 termos está nas competências do candidato.
        $this->assertSame(50.0, $job->calculateMatchPercentage($candidate));
    }

    public function test_job_without_criteria_is_not_scored_as_a_match(): void
    {
        $job = $this->makeJob(['keywords' => null]);
        $candidate = $this->makeCandidate(['resume_text' => 'Qualquer currículo.']);

        // Sem critérios não existe base para afirmar compatibilidade: 0% e
        // explicação transparente, em vez de um 100% enganoso.
        $this->assertSame(0.0, $job->calculateMatchPercentage($candidate));
        $this->assertSame('Sem critérios definidos para esta vaga.', $job->explainMatch($candidate)['message']);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeJob(array $attributes): Job
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Empresa de teste',
        ]);

        return Job::create([
            'company_id' => $company->id,
            'title' => 'Vaga de teste',
            'description' => 'Descrição.',
            'requirements' => 'Requisitos.',
            'work_mode' => 'remote',
            'status' => 'open',
            ...$attributes,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeCandidate(array $attributes = []): Candidate
    {
        $user = User::factory()->create(['role' => 'candidate']);

        return Candidate::create([
            'user_id' => $user->id,
            ...$attributes,
        ]);
    }
}
