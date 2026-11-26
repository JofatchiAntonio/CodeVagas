<?php

namespace Tests\Feature\Candidate;

use App\Models\CandidateEducation;
use App\Models\CandidateExperience;
use App\Models\CandidatePortfolioProject;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class CvBuilderTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_candidate_can_preview_cv_built_from_profile(): void
    {
        $user = $this->candidateUser(['name' => 'Ana Silva']);
        $candidate = $this->candidateFor($user);
        $candidate->forceFill([
            'headline' => 'Engenheira de software',
            'bio' => 'Experiência em Laravel.',
            'location' => 'Lisboa',
        ])->save();
        $candidate->skills()->attach(Skill::create(['name' => 'Laravel']));
        CandidateEducation::create([
            'candidate_id' => $candidate->id,
            'institution' => 'Universidade de Lisboa',
            'degree' => 'Licenciatura',
            'field_of_study' => 'Informática',
            'start_date' => '2020-09-01',
            'end_date' => '2023-06-01',
        ]);
        CandidateExperience::create([
            'candidate_id' => $candidate->id,
            'company' => 'Acme',
            'role' => 'Desenvolvedora',
            'start_date' => '2023-07-01',
            'is_current' => true,
        ]);
        CandidatePortfolioProject::create([
            'candidate_id' => $candidate->id,
            'title' => 'Projetoaberto',
            'url' => 'https://example.com/projeto',
        ]);

        $this->actingAs($user)
            ->get(route('candidate.cv.show'))
            ->assertOk()
            ->assertSee('Ana Silva')
            ->assertSee('Engenheira de software')
            ->assertSee('Experiência em Laravel.')
            ->assertSee('Laravel')
            ->assertSee('Universidade de Lisboa')
            ->assertSee('Acme')
            ->assertSee('Projetoaberto')
            ->assertSee('Completude do CV')
            ->assertSee('Guardar como PDF');
    }

    public function test_checklist_tracks_missing_profile_sections(): void
    {
        $user = $this->candidateUser();
        $candidate = $this->candidateFor($user);

        $this->actingAs($user)
            ->get(route('candidate.cv.show'))
            ->assertOk()
            ->assertSee('Competências técnicas')
            ->assertSee('Formação académica')
            ->assertSee('Experiência profissional')
            ->assertSee('Portfólio')
            ->assertSee(route('candidate.profile.edit').'#competencias', false);

        $candidate->skills()->attach(Skill::create(['name' => 'PHP']));

        $this->actingAs($user)
            ->get(route('candidate.cv.show'))
            ->assertOk()
            ->assertSee('PHP');
    }

    public function test_print_view_is_standalone_and_triggers_browser_print(): void
    {
        $user = $this->candidateUser(['name' => 'João Ribeiro']);
        $this->candidateFor($user);

        $this->actingAs($user)
            ->get(route('candidate.cv.print'))
            ->assertOk()
            ->assertSee('João Ribeiro')
            ->assertSee('window.print()', false)
            ->assertSee('@page', false)
            ->assertDontSee('Vagas favoritas');
    }

    public function test_company_cannot_access_cv_builder(): void
    {
        $user = $this->companyUser();

        $this->actingAs($user)
            ->get(route('candidate.cv.show'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('candidate.cv.print'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('candidate.cv.show'))->assertRedirect(route('login'));
    }

    public function test_profile_content_is_escaped_and_unsafe_links_are_omitted(): void
    {
        $user = $this->candidateUser();
        $candidate = $this->candidateFor($user);
        $candidate->forceFill(['bio' => '<script>alert(1)</script>'])->save();
        CandidatePortfolioProject::create([
            'candidate_id' => $candidate->id,
            'title' => 'Projeto',
            'url' => 'javascript:alert(1)',
        ]);

        $response = $this->actingAs($user)->get(route('candidate.cv.show'));

        $response->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee(e('<script>alert(1)</script>'), false)
            ->assertDontSee('href="javascript:', false);
    }
}
