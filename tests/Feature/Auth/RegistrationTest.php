<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_offers_a_candidate_or_company_account_type(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('name="role"', false);
        $response->assertSee('name="company_name"', false);
        $response->assertSeeText('Tipo de conta');
    }

    public function test_homepage_company_button_opens_company_registration(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('register.company', absolute: false));
        $response->assertSeeText('Criar conta de empresa');
    }

    public function test_company_shortcut_preselects_the_company_account_type(): void
    {
        $this->get(route('register.company'))
            ->assertRedirect(route('register', ['role' => 'company']));

        $this->get(route('register', ['role' => 'company']))
            ->assertOk()
            ->assertSee('value="company" selected', false);
    }

    public function test_candidate_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'candidate',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'role' => 'candidate']);
        $user = User::where('email', 'test@example.com')->firstOrFail();
        $this->assertDatabaseHas('candidates', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('companies', ['user_id' => $user->id]);
    }

    public function test_company_users_can_register_and_access_company_job_options(): void
    {
        $response = $this->post('/register', [
            'name' => 'Company Admin',
            'company_name' => 'Example Company',
            'email' => 'company@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'company',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'company@example.com', 'role' => 'company']);

        $user = User::where('email', 'company@example.com')->firstOrFail();
        $this->assertDatabaseHas('companies', [
            'user_id' => $user->id,
            'company_name' => 'Example Company',
        ]);
        $this->assertDatabaseMissing('candidates', ['user_id' => $user->id]);

        $this->get(route('company.jobs.index'))
            ->assertOk()
            ->assertSeeText('Publicar vaga');
        $this->get(route('company.jobs.create'))->assertOk();
    }

    public function test_company_registration_requires_a_company_name(): void
    {
        $response = $this->post('/register', [
            'name' => 'Company Admin',
            'email' => 'company@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'company',
        ]);

        $response->assertSessionHasErrors([
            'company_name' => 'O campo nome da empresa é obrigatório.',
        ]);
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'company@example.com']);
    }

    public function test_invalid_account_type_is_rejected_with_a_portuguese_error(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'someone@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'administrator',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors([
            'role' => 'O valor selecionado para tipo de conta é inválido.',
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'someone@example.com']);
        $this->assertDatabaseCount('companies', 0);
    }
}
