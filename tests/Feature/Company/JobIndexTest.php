<?php

namespace Tests\Feature\Company;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_sees_its_jobs_and_application_counts(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Minha Empresa',
        ]);
        $job = Job::create([
            'company_id' => $company->id,
            'title' => 'Desenvolvedor Laravel',
            'description' => 'Desenvolvimento web.',
            'requirements' => 'Experiência com Laravel.',
            'work_mode' => 'remote',
            'status' => 'open',
        ]);
        $candidateUser = User::factory()->create(['role' => 'candidate']);
        $candidate = Candidate::create(['user_id' => $candidateUser->id]);
        Application::create([
            'job_id' => $job->id,
            'candidate_id' => $candidate->id,
            'match_percentage' => 80,
            'status' => 'in_progress',
        ]);

        $otherCompanyUser = User::factory()->create(['role' => 'company']);
        $otherCompany = Company::create([
            'user_id' => $otherCompanyUser->id,
            'company_name' => 'Outra Empresa',
        ]);
        Job::create([
            'company_id' => $otherCompany->id,
            'title' => 'Vaga de outra empresa',
            'description' => 'Não deve aparecer.',
            'requirements' => 'Nenhum.',
            'work_mode' => 'remote',
            'status' => 'open',
        ]);

        $response = $this->actingAs($companyUser)->get(route('company.jobs.index'));

        $response->assertOk();
        $response->assertSeeText('Desenvolvedor Laravel');
        $response->assertSeeText('1 candidatura');
        $response->assertDontSeeText('Vaga de outra empresa');
    }

    public function test_company_sees_an_empty_state_when_it_has_no_jobs(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Minha Empresa',
        ]);

        $response = $this->actingAs($companyUser)->get(route('company.jobs.index'));

        $response->assertOk();
        $response->assertSeeText('Ainda não publicou nenhuma vaga');
        $response->assertSee(route('company.jobs.create'));
    }
}
