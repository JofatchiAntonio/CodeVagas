<?php

namespace Tests\Feature\Company;

use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class CloseJobTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_company_can_close_a_job_without_resending_it_to_moderation(): void
    {
        $user = $this->companyUser();
        $job = $this->jobFor($user, ['status' => 'open', 'moderation_status' => 'approved']);

        $this->actingAs($user)
            ->patch(route('company.jobs.close', $job))
            ->assertRedirect();

        $job->refresh();

        $this->assertSame('closed', $job->status);
        $this->assertSame('approved', $job->moderation_status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'job.closed',
            'subject_type' => $job->getMorphClass(),
            'subject_id' => $job->id,
        ]);
        $this->assertInstanceOf(AuditLog::class, AuditLog::first());
    }

    public function test_other_companies_and_candidates_cannot_close_the_job(): void
    {
        $owner = $this->companyUser();
        $job = $this->jobFor($owner);
        $otherCompany = $this->companyUser();
        $candidate = $this->candidateUser();
        $this->candidateFor($candidate);

        $this->actingAs($otherCompany)
            ->patch(route('company.jobs.close', $job))
            ->assertForbidden();

        $this->actingAs($candidate)
            ->patch(route('company.jobs.close', $job))
            ->assertForbidden();

        $this->assertSame('open', $job->fresh()->status);
    }

    public function test_closing_an_already_closed_job_is_harmless(): void
    {
        $user = $this->companyUser();
        $job = $this->jobFor($user, ['status' => 'closed']);

        $this->actingAs($user)
            ->patch(route('company.jobs.close', $job))
            ->assertRedirect();

        $this->assertSame('closed', $job->fresh()->status);
    }
}
