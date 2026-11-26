<?php

namespace Tests\Feature\Communication;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class MessagesTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_company_and_candidate_can_exchange_messages_and_are_notified(): void
    {
        $company = $this->companyUser();
        $candidateUser = $this->candidateUser(['name' => 'Ana Mensagem']);
        $candidate = $this->candidateFor($candidateUser);
        $application = $this->applicationFor($candidate, $this->jobFor($company));

        $this->actingAs($company)
            ->post(route('company.messages.store', $application), ['body' => 'Olá Ana, gostaríamos de agendar uma conversa.'])
            ->assertRedirect(route('company.messages.show', $application))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('messages', [
            'application_id' => $application->id,
            'sender_id' => $company->id,
            'body' => 'Olá Ana, gostaríamos de agendar uma conversa.',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $candidateUser->id,
            'type' => 'message_received',
        ]);

        $this->actingAs($candidateUser)
            ->get(route('candidate.messages.show', $application))
            ->assertOk()
            ->assertSee('Olá Ana, gostaríamos de agendar uma conversa.')
            ->assertSee($company->company->company_name);

        $this->actingAs($candidateUser)
            ->post(route('candidate.messages.store', $application), ['body' => 'Obrigada pelo contacto.'])
            ->assertRedirect(route('candidate.messages.show', $application));

        $this->assertDatabaseHas('notifications', [
            'user_id' => $company->id,
            'type' => 'message_received',
        ]);

        $this->actingAs($company)
            ->get(route('company.messages.index'))
            ->assertOk()
            ->assertSee('Obrigada pelo contacto.');
    }

    public function test_messages_are_only_visible_to_the_parties_of_the_application(): void
    {
        $owner = $this->companyUser();
        $candidate = $this->candidateFor($this->candidateUser());
        $application = $this->applicationFor($candidate, $this->jobFor($owner));

        $otherCompany = $this->companyUser();
        $otherCandidateUser = $this->candidateUser();
        $this->candidateFor($otherCandidateUser);

        $this->actingAs($otherCompany)
            ->get(route('company.messages.show', $application))
            ->assertForbidden();
        $this->actingAs($otherCandidateUser)
            ->get(route('candidate.messages.show', $application))
            ->assertForbidden();
        $this->actingAs($otherCompany)
            ->post(route('company.messages.store', $application), ['body' => 'Intrusão'])
            ->assertForbidden();

        $this->assertDatabaseMissing('messages', ['body' => 'Intrusão']);
    }

    public function test_message_body_is_required_and_guests_are_redirected(): void
    {
        $company = $this->companyUser();
        $application = $this->applicationFor($this->candidateFor($this->candidateUser()), $this->jobFor($company));

        $this->actingAs($company)
            ->post(route('company.messages.store', $application), ['body' => ''])
            ->assertSessionHasErrors('body');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('company.messages.index'))
            ->assertRedirect(route('login'));
    }
}
