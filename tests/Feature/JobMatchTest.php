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

    public function test_match_compares_resume_text_with_job_keywords(): void
    {
        $job = $this->makeJob(['keywords' => 'PHP, Laravel, REST API, Docker']);
        $candidate = $this->makeCandidate([
            'resume_text' => 'Tenho experiência com PHP e Laravel no dia a dia.',
        ]);

        // 2 dos 4 termos aparecem no currículo.
        $this->assertSame(50.0, $job->calculateMatchPercentage($candidate));
    }

    public function test_match_ignores_accents_and_casing(): void
    {
        $job = $this->makeJob(['keywords' => 'Comunicação, Gestão de equipas']);
        $candidate = $this->makeCandidate([
            'resume_text' => 'Boa COMUNICACAO e gestao de equipas em ambientes ágeis.',
        ]);

        $this->assertSame(100.0, $job->calculateMatchPercentage($candidate));
    }

    public function test_match_falls_back_to_candidate_skills_without_resume_text(): void
    {
        $job = $this->makeJob(['keywords' => 'PHP, Laravel']);
        $candidate = $this->makeCandidate(['resume_text' => null]);
        $candidate->skills()->attach(Skill::create(['name' => 'PHP']));

        // 1 de 2 termos está nas competências do candidato.
        $this->assertSame(50.0, $job->calculateMatchPercentage($candidate));
    }

    public function test_job_without_keywords_or_skills_is_fully_compatible(): void
    {
        $job = $this->makeJob(['keywords' => null]);
        $candidate = $this->makeCandidate(['resume_text' => 'Qualquer currículo.']);

        $this->assertSame(100.0, $job->calculateMatchPercentage($candidate));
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
    private function makeCandidate(array $attributes): Candidate
    {
        $user = User::factory()->create(['role' => 'candidate']);

        return Candidate::create([
            'user_id' => $user->id,
            ...$attributes,
        ]);
    }
}
