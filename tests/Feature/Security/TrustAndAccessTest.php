<?php

namespace Tests\Feature\Security;

use App\Models\Interview;
use App\Models\Notification as AppNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class TrustAndAccessTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_pending_and_unverified_jobs_are_hidden_and_cannot_be_applied_to(): void
    {
        Storage::fake('cv');

        $company = $this->companyUser();
        $candidateUser = $this->candidateUser();
        $candidate = $this->candidateFor($candidateUser);

        $pending = $this->jobFor($company, [
            'title' => 'Vaga pendente de moderação',
            'moderation_status' => 'pending',
        ]);
        $unverifiedCompany = $this->companyUser(false);
        $unverified = $this->jobFor($unverifiedCompany, ['title' => 'Vaga de empresa não verificada']);

        $this->actingAs($candidateUser)
            ->get(route('candidate.jobs.index'))
            ->assertOk()
            ->assertDontSee('Vaga pendente de moderação')
            ->assertDontSee('Vaga de empresa não verificada');

        $this->actingAs($candidateUser)
            ->post(route('candidate.jobs.apply', $pending), ['resume' => null])
            ->assertForbidden();

        $this->actingAs($candidateUser)
            ->post(route('candidate.jobs.apply', $unverified), ['resume' => null])
            ->assertForbidden();

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_company_cannot_use_admin_moderation_endpoints(): void
    {
        $company = $this->companyUser();
        $job = $this->jobFor($company, ['moderation_status' => 'pending']);

        $this->actingAs($company)
            ->patch(route('admin.jobs.approve', $job))
            ->assertForbidden();

        $this->assertSame('pending', $job->fresh()->moderation_status);
    }

    public function test_regular_users_cannot_open_admin_panel(): void
    {
        $this->actingAs($this->candidateUser())
            ->get(route('admin.index'))
            ->assertForbidden();

        $this->actingAs($this->companyUser())
            ->get(route('admin.index'))
            ->assertForbidden();
    }

    public function test_company_cannot_access_another_companys_job_or_application(): void
    {
        $owner = $this->companyUser();
        $job = $this->jobFor($owner);
        $application = $this->applicationFor($this->candidateFor($this->candidateUser()), $job);

        $other = $this->companyUser();

        $this->actingAs($other)
            ->get(route('company.jobs.show', $job))
            ->assertForbidden();

        $this->actingAs($other)
            ->patch(route('company.jobs.applications.update', [$job, $application]), ['status' => 'approved'])
            ->assertForbidden();

        $this->assertSame('in_progress', $application->fresh()->status);
    }

    public function test_cv_download_requires_a_signature_and_authorization(): void
    {
        Storage::fake('cv');

        $company = $this->companyUser();
        $job = $this->jobFor($company);
        $candidate = $this->candidateFor($this->candidateUser());

        Storage::disk('cv')->put('curriculums/cv.txt', 'CONTEUDO CONFIDENCIAL DO CV');
        $candidate->forceFill([
            'resume_path' => 'curriculums/cv.txt',
            'cv_original_name' => 'curriculo.txt',
        ])->save();

        $application = $this->applicationFor($candidate, $job);
        $signedUrl = URL::temporarySignedRoute(
            'private.cv',
            now()->addMinutes(10),
            ['application' => $application->id],
        );

        $this->actingAs($company)
            ->get(route('private.cv', $application))
            ->assertForbidden();

        $response = $this->actingAs($company)
            ->get($signedUrl)
            ->assertOk();

        $this->assertStringContainsString('CONTEUDO CONFIDENCIAL DO CV', $response->streamedContent());

        $this->actingAs($this->companyUser())
            ->get($signedUrl)
            ->assertForbidden();

        $ownCvResponse = $this->actingAs($candidate->user)
            ->get(route('private.cv.own'))
            ->assertOk();

        $this->assertStringContainsString('CONTEUDO CONFIDENCIAL DO CV', $ownCvResponse->streamedContent());
    }

    public function test_candidate_cannot_mark_another_users_notification_as_read(): void
    {
        $owner = $this->candidateUser();
        $other = $this->candidateUser();

        $notification = AppNotification::create([
            'user_id' => $owner->id,
            'type' => 'application_status_changed',
            'title' => 'Privada',
            'body' => 'Apenas do outro utilizador.',
        ]);

        $this->actingAs($other)
            ->patch(route('candidate.notifications.read', $notification))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_job_reports_are_limited_to_visible_jobs_and_valid_reasons(): void
    {
        $company = $this->companyUser();
        $job = $this->jobFor($company);
        $candidateUser = $this->candidateUser();
        $this->candidateFor($candidateUser);

        $this->actingAs($candidateUser)
            ->post(route('candidate.jobs.report', $job), ['reason' => 'motivo-invalido'])
            ->assertSessionHasErrors('reason');

        $pending = $this->jobFor($company, ['moderation_status' => 'pending']);

        $this->actingAs($candidateUser)
            ->post(route('candidate.jobs.report', $pending), ['reason' => 'fraud'])
            ->assertNotFound();

        $this->actingAs($candidateUser)
            ->post(route('candidate.jobs.report', $job), [
                'reason' => 'fraud',
                'details' => 'Possível fraude.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('job_reports', [
            'job_id' => $job->id,
            'reporter_id' => $candidateUser->id,
            'reason' => 'fraud',
            'status' => 'pending',
        ]);
    }

    public function test_interviews_are_owner_scoped_and_notify_the_candidate(): void
    {
        $company = $this->companyUser();
        $job = $this->jobFor($company);
        $candidateUser = $this->candidateUser();
        $application = $this->applicationFor($this->candidateFor($candidateUser), $job);

        $payload = [
            'scheduled_at' => now()->addDays(2)->format('Y-m-d\TH:i:s'),
            'duration_minutes' => 45,
            'meeting_url' => 'https://meet.example.com/entrevista',
            'notes' => 'Nota interna.',
            'status' => 'scheduled',
        ];

        $this->actingAs($company)
            ->post(route('company.jobs.interviews.store', [$job, $application]), $payload)
            ->assertRedirect(route('company.jobs.interviews.index', [$job, $application]));

        $this->assertDatabaseHas('interviews', [
            'application_id' => $application->id,
            'job_id' => $job->id,
            'status' => 'scheduled',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $candidateUser->id,
            'type' => 'interview_updated',
        ]);

        $interview = Interview::firstOrFail();

        $otherCompany = $this->companyUser();
        $otherJob = $this->jobFor($otherCompany);
        $otherApplication = $this->applicationFor($this->candidateFor($this->candidateUser()), $otherJob);

        $this->actingAs($otherCompany)
            ->get(route('company.jobs.interviews.edit', [$otherJob, $otherApplication, $interview]))
            ->assertNotFound();

        $this->actingAs($company)
            ->post(route('company.jobs.interviews.store', [$job, $application]), [
                ...$payload,
                'scheduled_at' => now()->subDay()->format('Y-m-d\TH:i:s'),
            ])
            ->assertSessionHasErrors('scheduled_at');
    }

    public function test_admin_can_moderate_jobs_and_verify_companies_with_audit_trail(): void
    {
        $admin = $this->adminUser();
        $company = $this->companyUser(false);
        $job = $this->jobFor($company, ['moderation_status' => 'pending']);

        $this->actingAs($admin)
            ->patch(route('admin.companies.approve', $company->company))
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch(route('admin.jobs.approve', $job))
            ->assertRedirect();

        $this->assertSame('verified', $company->company->fresh()->verification_status);
        $this->assertNotNull($company->company->fresh()->verified_at);
        $this->assertSame('approved', $job->fresh()->moderation_status);
        $this->assertNotNull($job->fresh()->moderated_at);
        $this->assertSame($admin->id, $job->fresh()->moderated_by);
        $this->assertDatabaseHas('audit_logs', ['action' => 'company.verified']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job.moderated_approved']);

        // Depois de aprovada, a vaga passa a estar visível para candidatos.
        $candidate = $this->candidateUser();
        $this->candidateFor($candidate);

        $this->actingAs($candidate)
            ->get(route('candidate.jobs.index'))
            ->assertSee($job->title);
    }

    public function test_interview_store_rejects_a_job_that_does_not_own_the_application(): void
    {
        $owner = $this->companyUser();
        $job = $this->jobFor($owner);
        $application = $this->applicationFor($this->candidateFor($this->candidateUser()), $job);

        $other = $this->companyUser();
        $otherJob = $this->jobFor($other);

        $this->actingAs($other)
            ->post(route('company.jobs.interviews.store', [$otherJob, $application]), [
                'scheduled_at' => now()->addDay()->format('Y-m-d\TH:i:s'),
                'duration_minutes' => 30,
                'status' => 'scheduled',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('interviews', 0);
        $this->assertDatabaseMissing('notifications', ['type' => 'interview_updated']);
    }

    public function test_blocked_users_are_logged_out_and_cannot_authenticate(): void
    {
        $user = $this->candidateUser();
        $user->forceFill(['blocked_at' => now()])->save();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
    }

    public function test_dangerous_url_schemes_are_rejected(): void
    {
        $user = $this->candidateUser();
        $this->candidateFor($user);

        $this->actingAs($user)
            ->post(route('candidate.portfolio.store'), [
                'title' => 'Projeto',
                'url' => 'data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==',
            ])
            ->assertSessionHasErrors('url');

        $this->assertDatabaseCount('candidate_portfolio_projects', 0);
    }

    public function test_admin_can_review_verification_documents_with_signed_links(): void
    {
        Storage::fake('verification');

        $admin = $this->adminUser();
        $company = $this->companyUser(false)->company;
        Storage::disk('verification')->put('documents/prova.txt', 'DOCUMENTO DE VERIFICACAO');

        $company->forceFill([
            'verification_status' => 'pending',
            'verification_documents' => ['documents/prova.txt'],
        ])->save();

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertSee('Abrir documento 1');

        $this->actingAs($admin)
            ->get(route('admin.companies.document', [$company, 0]))
            ->assertForbidden();

        $url = URL::temporarySignedRoute(
            'admin.companies.document',
            now()->addMinutes(10),
            ['company' => $company->id, 'index' => 0],
        );

        $response = $this->actingAs($admin)->get($url)->assertOk();

        $this->assertStringContainsString('DOCUMENTO DE VERIFICACAO', $response->streamedContent());
    }
}
