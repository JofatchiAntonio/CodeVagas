<?php

namespace Tests\Feature\Candidate;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_can_access_available_jobs(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        Candidate::create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('candidate.jobs.index'));

        $response->assertOk();
    }

    public function test_company_cannot_access_candidate_jobs(): void
    {
        $user = User::factory()->create(['role' => 'company']);

        $response = $this->actingAs($user)->get(route('candidate.jobs.index'));

        $response->assertForbidden();
    }

    public function test_candidate_cannot_access_company_jobs(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);

        $response = $this->actingAs($user)->get(route('company.jobs.index'));

        $response->assertForbidden();
    }
}
