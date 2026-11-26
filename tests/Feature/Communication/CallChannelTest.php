<?php

namespace Tests\Feature\Communication;

use App\Models\Application;
use App\Models\Call;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class CallChannelTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function createApplication()
    {
        // As permissões dos canais são registadas no broadcaster ativo no boot.
        putenv('BROADCAST_CONNECTION=reverb');
        $_ENV['BROADCAST_CONNECTION'] = 'reverb';
        $_SERVER['BROADCAST_CONNECTION'] = 'reverb';

        return parent::createApplication();
    }

    public function test_only_participants_can_authenticate_on_the_call_presence_channel(): void
    {
        $company = $this->companyUser();
        $candidateUser = $this->candidateUser();
        $application = $this->applicationFor($this->candidateFor($candidateUser), $this->jobFor($company));
        $call = $this->makeCall($application, $company, $candidateUser);

        $channelName = 'presence-call.'.$call->id;
        $payload = ['socket_id' => '123.456', 'channel_name' => $channelName];

        $response = $this->actingAs($company)
            ->post('/broadcasting/auth', $payload)
            ->assertOk()
            ->assertJsonStructure(['auth', 'channel_data']);

        $this->assertStringContainsString('"user_id":"'.$company->id.'"', $response->json('channel_data'));

        $this->actingAs($this->companyUser())
            ->post('/broadcasting/auth', $payload)
            ->assertForbidden();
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
