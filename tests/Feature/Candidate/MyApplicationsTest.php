<?php

namespace Tests\Feature\Candidate;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobStage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyApplicationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_sees_empty_state_when_they_have_no_applications(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        Candidate::create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('candidate.applications.my'));

        $response->assertOk();
        $response->assertSeeText('Você ainda não se candidatou a nenhuma vaga');
        $response->assertSee(route('candidate.jobs.index'));
    }

    public function test_candidate_sees_their_applications_and_status(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $candidate = Candidate::create(['user_id' => $user->id]);
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Empresa Exemplo',
        ]);
        $job = Job::create([
            'company_id' => $company->id,
            'title' => 'Desenvolvedor Laravel',
            'description' => 'Desenvolvimento de aplicações web.',
            'work_mode' => 'remote',
            'status' => 'open',
        ]);
        $stage = JobStage::create([
            'job_id' => $job->id,
            'name' => 'Entrevista',
            'order_column' => 1,
        ]);
        Application::create([
            'job_id' => $job->id,
            'candidate_id' => $candidate->id,
            'job_stage_id' => $stage->id,
            'match_percentage' => 85,
            'status' => 'in_progress',
        ]);

        $response = $this->actingAs($user)->get(route('candidate.applications.my'));

        $response->assertOk();
        $response->assertSeeText('Desenvolvedor Laravel');
        $response->assertSeeText('Empresa Exemplo');
        $response->assertSeeText('Entrevista');
        $response->assertSeeText('Em andamento');
        $response->assertSeeText('85%');
    }
}
