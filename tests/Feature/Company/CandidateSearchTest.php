<?php

namespace Tests\Feature\Company;

use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class CandidateSearchTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_company_can_search_its_applicants_by_name_and_skill(): void
    {
        $user = $this->companyUser();
        $otherUser = $this->companyUser();
        $candidateUser = $this->candidateUser(['name' => 'Maria Programadora']);
        $candidate = $this->candidateFor($candidateUser);
        $skill = Skill::create(['name' => 'Laravel']);
        $candidate->skills()->attach($skill);
        $this->applicationFor($candidate, $this->jobFor($user));

        $hiddenUser = $this->candidateUser(['name' => 'Candidato Alheio']);
        $this->applicationFor($this->candidateFor($hiddenUser), $this->jobFor($otherUser));

        $this->actingAs($user)
            ->get(route('company.candidates.index', ['q' => 'Maria', 'skill' => $skill->id]))
            ->assertOk()
            ->assertSee('Maria Programadora')
            ->assertSee('Laravel')
            ->assertDontSee('Candidato Alheio');
    }

    public function test_company_sees_signed_cv_link_and_profile_link(): void
    {
        $user = $this->companyUser();
        $candidateUser = $this->candidateUser(['name' => 'Pedro CV']);
        $candidate = $this->candidateFor($candidateUser);
        $candidate->forceFill(['resume_path' => 'curriculums/pedro.pdf'])->save();
        $this->applicationFor($candidate, $this->jobFor($user));

        $this->actingAs($user)
            ->get(route('company.candidates.index'))
            ->assertOk()
            ->assertSee('Pedro CV')
            ->assertSee('Ver CV')
            ->assertSee('Enviar mensagem')
            ->assertSee(route('company.candidates.show', $candidate), false);
    }

    public function test_candidate_cannot_search_candidates(): void
    {
        $candidate = $this->candidateUser();
        $this->candidateFor($candidate);

        $this->actingAs($candidate)
            ->get(route('company.candidates.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('company.candidates.index'))
            ->assertRedirect(route('login'));
    }
}
