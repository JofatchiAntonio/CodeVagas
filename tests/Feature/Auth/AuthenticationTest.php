<?php

namespace Tests\Feature\Auth;

use App\Models\Candidate;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('candidate.jobs.index', absolute: false));
    }

    public function test_company_login_redirects_to_company_jobs_if_candidate_jobs_were_intended(): void
    {
        $user = User::factory()->create(['role' => 'company']);
        Company::create([
            'user_id' => $user->id,
            'company_name' => 'Minha Empresa',
        ]);

        $this->get(route('candidate.jobs.index'))->assertRedirect(route('login'));

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('company.jobs.index', absolute: false));
        $this->get(route('company.jobs.index'))->assertOk();
    }

    public function test_candidate_login_redirects_to_candidate_jobs_if_company_jobs_were_intended(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        Candidate::create(['user_id' => $user->id]);

        $this->get(route('company.jobs.index'))->assertRedirect(route('login'));

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('candidate.jobs.index', absolute: false));
        $this->get(route('candidate.jobs.index'))->assertOk();
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors([
            'email' => 'Estas credenciais não correspondem aos nossos registos.',
        ]);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
