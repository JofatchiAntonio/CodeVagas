<?php

namespace Tests\Feature\Communication;

use App\Events\CallAccepted;
use App\Events\CallEnded;
use App\Events\CallRejected;
use App\Events\IncomingCall;
use App\Models\Application;
use App\Models\Call;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class CallTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_participants_can_start_answer_and_end_a_video_call(): void
    {
        $company = $this->companyUser();
        $candidateUser = $this->candidateUser(['name' => 'Ana Chamada']);
        $application = $this->applicationFor($this->candidateFor($candidateUser), $this->jobFor($company));

        Event::fake([IncomingCall::class, CallAccepted::class, CallEnded::class]);

        $this->actingAs($company)
            ->postJson(route('calls.store'), [
                'application_id' => $application->id,
                'type' => Call::TYPE_VIDEO,
            ])
            ->assertCreated()
            ->assertJsonPath('redirect', route('calls.show', Call::sole()));

        $call = Call::sole();

        $this->assertDatabaseHas('calls', [
            'id' => $call->id,
            'application_id' => $application->id,
            'caller_id' => $company->id,
            'receiver_id' => $candidateUser->id,
            'type' => Call::TYPE_VIDEO,
            'status' => Call::STATUS_RINGING,
        ]);
        Event::assertDispatched(IncomingCall::class, function (IncomingCall $event) use ($call, $candidateUser): bool {
            return $event->call->is($call)
                && $event->broadcastOn()->name === 'private-user.'.$candidateUser->id
                && $event->broadcastWith()['type'] === Call::TYPE_VIDEO;
        });

        $this->actingAs($candidateUser)
            ->postJson(route('calls.accept', $call))
            ->assertOk()
            ->assertJsonPath('redirect', route('calls.show', $call));

        $this->assertDatabaseHas('calls', ['id' => $call->id, 'status' => Call::STATUS_ACTIVE]);
        $this->assertNotNull($call->fresh()->started_at);
        Event::assertDispatched(CallAccepted::class);

        $this->actingAs($candidateUser)
            ->postJson(route('calls.accept', $call))
            ->assertStatus(409);

        $this->actingAs($company)
            ->postJson(route('calls.end', $call))
            ->assertOk();

        $this->assertDatabaseHas('calls', ['id' => $call->id, 'status' => Call::STATUS_COMPLETED]);
        $this->assertNotNull($call->fresh()->ended_at);
        Event::assertDispatched(CallEnded::class);
    }

    public function test_receiver_can_reject_an_audio_call_and_duplicate_ringing_calls_are_refused(): void
    {
        $company = $this->companyUser();
        $candidateUser = $this->candidateUser();
        $application = $this->applicationFor($this->candidateFor($candidateUser), $this->jobFor($company));

        Event::fake([IncomingCall::class, CallRejected::class, CallEnded::class]);

        $this->actingAs($candidateUser)
            ->postJson(route('calls.store'), [
                'application_id' => $application->id,
                'type' => Call::TYPE_AUDIO,
            ])
            ->assertCreated();

        $this->actingAs($candidateUser)
            ->postJson(route('calls.store'), [
                'application_id' => $application->id,
                'type' => Call::TYPE_AUDIO,
            ])
            ->assertStatus(409);

        $this->assertDatabaseCount('calls', 1);

        $call = Call::sole();

        $this->actingAs($company)
            ->postJson(route('calls.reject', $call))
            ->assertOk()
            ->assertJsonPath('redirect', route('company.messages.show', $application));

        $this->assertDatabaseHas('calls', [
            'id' => $call->id,
            'type' => Call::TYPE_AUDIO,
            'status' => Call::STATUS_REJECTED,
        ]);
        Event::assertDispatched(CallRejected::class);
        Event::assertNotDispatched(CallEnded::class);
    }

    public function test_only_participants_can_view_answer_or_end_a_call(): void
    {
        $company = $this->companyUser();
        $candidateUser = $this->candidateUser();
        $application = $this->applicationFor($this->candidateFor($candidateUser), $this->jobFor($company));
        $call = $this->makeCall($application, $company, $candidateUser);

        $otherCompany = $this->companyUser();
        $otherCandidateUser = $this->candidateUser();

        $this->actingAs($otherCompany)->get(route('calls.show', $call))->assertForbidden();
        $this->actingAs($otherCandidateUser)->get(route('calls.show', $call))->assertForbidden();
        $this->actingAs($otherCompany)->postJson(route('calls.accept', $call))->assertForbidden();
        $this->actingAs($otherCompany)->postJson(route('calls.end', $call))->assertForbidden();
        $this->actingAs($company)->postJson(route('calls.accept', $call))->assertForbidden();

        $this->assertDatabaseHas('calls', ['id' => $call->id, 'status' => Call::STATUS_RINGING]);
    }

    public function test_call_creation_validates_application_and_type(): void
    {
        $company = $this->companyUser();
        $application = $this->applicationFor($this->candidateFor($this->candidateUser()), $this->jobFor($company));

        $this->actingAs($company)
            ->postJson(route('calls.store'), ['application_id' => $application->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('type');

        $this->actingAs($company)
            ->postJson(route('calls.store'), ['application_id' => $application->id, 'type' => 'screen'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('type');

        $this->actingAs($company)
            ->postJson(route('calls.store'), ['type' => Call::TYPE_VIDEO])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('application_id');

        $this->assertDatabaseCount('calls', 0);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $company = $this->companyUser();
        $application = $this->applicationFor($this->candidateFor($this->candidateUser()), $this->jobFor($company));
        $call = $this->makeCall($application, $company, $company);

        $this->get(route('calls.show', $call))
            ->assertRedirect(route('login'));
    }

    public function test_call_room_renders_for_a_participant(): void
    {
        $company = $this->companyUser(true, ['name' => 'Empresa Chamada']);
        $candidateUser = $this->candidateUser();
        $application = $this->applicationFor($this->candidateFor($candidateUser), $this->jobFor($company));
        $call = $this->makeCall($application, $company, $candidateUser);

        $this->actingAs($candidateUser)
            ->get(route('calls.show', $call))
            ->assertOk()
            ->assertSee('Empresa Chamada')
            ->assertSee('Terminar chamada');
    }

    public function test_conversation_offers_audio_and_video_calls(): void
    {
        $company = $this->companyUser();
        $application = $this->applicationFor($this->candidateFor($this->candidateUser()), $this->jobFor($company));

        $this->actingAs($company)
            ->get(route('company.messages.show', $application))
            ->assertOk()
            ->assertSee('Chamada de voz')
            ->assertSee('Videochamada');
    }

    private function makeCall(Application $application, User $caller, User $receiver): Call
    {
        return Call::create([
            'application_id' => $application->id,
            'caller_id' => $caller->id,
            'receiver_id' => $receiver->id,
            'type' => Call::TYPE_VIDEO,
            'status' => Call::STATUS_RINGING,
        ]);
    }
}
