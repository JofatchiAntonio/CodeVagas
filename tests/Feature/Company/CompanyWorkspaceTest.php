<?php

namespace Tests\Feature\Company;

use App\Models\Interview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class CompanyWorkspaceTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_dashboard_shows_only_the_company_data(): void
    {
        $user = $this->companyUser();
        $otherUser = $this->companyUser();
        $candidateUser = $this->candidateUser(['name' => 'Ana Candidata']);
        $candidate = $this->candidateFor($candidateUser);
        $otherCandidateUser = $this->candidateUser(['name' => 'Outro Candidato']);
        $otherCandidate = $this->candidateFor($otherCandidateUser);

        $job = $this->jobFor($user, ['title' => 'Vaga Interna']);
        $otherJob = $this->jobFor($otherUser, ['title' => 'Vaga Alheia']);
        $application = $this->applicationFor($candidate, $job);
        $this->applicationFor($otherCandidate, $otherJob);

        Interview::create([
            'application_id' => $application->id,
            'job_id' => $job->id,
            'scheduled_at' => now()->addDay(),
            'duration_minutes' => 45,
            'status' => 'scheduled',
        ]);

        $this->actingAs($user)
            ->get(route('company.dashboard'))
            ->assertOk()
            ->assertSee('Visão geral')
            ->assertSee('Vaga Interna')
            ->assertSee('Ana Candidata')
            ->assertSee('Candidaturas recentes')
            ->assertSee('Próximas entrevistas')
            ->assertDontSee('Vaga Alheia')
            ->assertDontSee('Outro Candidato');
    }

    public function test_candidate_cannot_open_the_dashboard(): void
    {
        $candidate = $this->candidateUser();
        $this->candidateFor($candidate);

        $this->actingAs($candidate)
            ->get(route('company.dashboard'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('company.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_company_sees_all_its_interviews_but_not_other_company_interviews(): void
    {
        $user = $this->companyUser();
        $otherUser = $this->companyUser();
        $candidate = $this->candidateFor($this->candidateUser(['name' => 'Entrevistado']));
        $otherCandidate = $this->candidateFor($this->candidateUser(['name' => 'Outro Entrevistado']));

        $job = $this->jobFor($user);
        $otherJob = $this->jobFor($otherUser);
        $application = $this->applicationFor($candidate, $job);
        $otherApplication = $this->applicationFor($otherCandidate, $otherJob);

        Interview::create([
            'application_id' => $application->id,
            'job_id' => $job->id,
            'scheduled_at' => now()->addDay(),
        ]);
        Interview::create([
            'application_id' => $otherApplication->id,
            'job_id' => $otherJob->id,
            'scheduled_at' => now()->addDay(),
        ]);

        $this->actingAs($user)
            ->get(route('company.interviews.all'))
            ->assertOk()
            ->assertSee('Entrevistado')
            ->assertDontSee('Outro Entrevistado');
    }
}
