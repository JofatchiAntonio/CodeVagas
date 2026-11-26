<?php

namespace Tests\Feature\Company;

use App\Models\Company;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_can_publish_a_job_with_keywords_and_default_stages(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Minha Empresa',
        ]);
        $company->forceFill([
            'verification_status' => 'verified',
            'verified_at' => now(),
        ])->save();
        $skill = Skill::create(['name' => 'Laravel']);

        $response = $this->actingAs($companyUser)->post(route('company.jobs.store'), [
            'title' => 'Desenvolvedor Laravel',
            'description' => 'Desenvolvimento de aplicações web.',
            'requirements' => 'Experiência com Laravel.',
            'keywords' => 'PHP, Laravel, REST API',
            'work_mode' => 'remote',
            'location' => 'Luanda',
            'skills' => [$skill->id],
        ]);

        $response->assertRedirect(route('company.jobs.index'));

        $this->assertDatabaseHas('jobs_listings', [
            'company_id' => $company->id,
            'title' => 'Desenvolvedor Laravel',
            'keywords' => 'PHP, Laravel, REST API',
        ]);

        $job = $company->jobs()->where('title', 'Desenvolvedor Laravel')->firstOrFail();

        $this->assertSame([$skill->id], $job->skills()->pluck('skills.id')->all());
        $this->assertSame(
            ['Inscrição', 'Triagem', 'Entrevista Técnica', 'Proposta', 'Contratado'],
            $job->stages()->pluck('name')->all(),
        );
    }

    public function test_unverified_company_cannot_publish_a_job(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Empresa por verificar',
        ]);

        $this->actingAs($companyUser)
            ->post(route('company.jobs.store'), [
                'title' => 'Vaga bloqueada',
                'description' => 'Descrição.',
                'requirements' => 'Requisitos.',
                'keywords' => 'PHP',
                'work_mode' => 'remote',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('jobs_listings', ['title' => 'Vaga bloqueada']);
    }

    public function test_candidate_cannot_publish_a_job(): void
    {
        $candidateUser = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($candidateUser)
            ->get(route('company.jobs.create'))
            ->assertForbidden();
    }
}
