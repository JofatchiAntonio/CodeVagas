<?php

namespace Tests\Feature\Company;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\Job;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobApplicationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_sees_candidates_ordered_by_compatibility(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Minha Empresa',
        ]);
        $job = Job::create([
            'company_id' => $company->id,
            'title' => 'Desenvolvedor Laravel',
            'description' => 'Descrição.',
            'requirements' => 'Requisitos.',
            'keywords' => 'PHP, Laravel',
            'work_mode' => 'remote',
            'status' => 'open',
        ]);

        $high = $this->makeApplicant('Ana Alta', ['PHP', 'Laravel']);
        $low = $this->makeApplicant('Beto Baixo', ['PHP']);

        foreach ([$high, $low] as $candidate) {
            Application::create([
                'job_id' => $job->id,
                'candidate_id' => $candidate->id,
                'match_percentage' => $job->calculateMatchPercentage($candidate),
                'status' => 'in_progress',
            ]);
        }

        $response = $this->actingAs($companyUser)->get(route('company.jobs.show', $job));

        $response->assertOk();
        $response->assertSeeText('Ana Alta');
        $response->assertSeeText('Beto Baixo');
        $response->assertSeeText('100%');
        $response->assertSeeText('50%');

        // O candidato mais compatível aparece primeiro.
        $this->assertLessThan(
            strpos($response->getContent(), 'Beto Baixo'),
            strpos($response->getContent(), 'Ana Alta'),
        );
    }

    public function test_company_sees_an_empty_state_without_applications(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Minha Empresa',
        ]);
        $job = Job::create([
            'company_id' => $company->id,
            'title' => 'Desenvolvedor Laravel',
            'description' => 'Descrição.',
            'requirements' => 'Requisitos.',
            'work_mode' => 'remote',
            'status' => 'open',
        ]);

        $response = $this->actingAs($companyUser)->get(route('company.jobs.show', $job));

        $response->assertOk();
        $response->assertSeeText('Ainda não há candidaturas');
    }

    public function test_company_cannot_see_another_companys_job_candidates(): void
    {
        $ownerUser = User::factory()->create(['role' => 'company']);
        $owner = Company::create([
            'user_id' => $ownerUser->id,
            'company_name' => 'Empresa Dono',
        ]);
        $job = Job::create([
            'company_id' => $owner->id,
            'title' => 'Vaga privada',
            'description' => 'Descrição.',
            'requirements' => 'Requisitos.',
            'work_mode' => 'remote',
            'status' => 'open',
        ]);

        $otherUser = User::factory()->create(['role' => 'company']);
        Company::create([
            'user_id' => $otherUser->id,
            'company_name' => 'Empresa Curiosa',
        ]);

        $this->actingAs($otherUser)
            ->get(route('company.jobs.show', $job))
            ->assertForbidden();
    }

    /**
     * @param  array<int, string>  $skills
     */
    private function makeApplicant(string $name, array $skills): Candidate
    {
        $user = User::factory()->create(['role' => 'candidate', 'name' => $name]);
        $candidate = Candidate::create(['user_id' => $user->id]);

        foreach ($skills as $skill) {
            $candidate->skills()->attach(Skill::firstOrCreate(['name' => $skill])->id);
        }

        return $candidate;
    }
}
