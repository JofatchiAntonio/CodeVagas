<?php

namespace Tests\Support;

use App\Models\Application;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;

trait CreatesPlatformData
{
    protected function candidateUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => 'candidate'], $attributes));
    }

    protected function companyUser(bool $verified = true, array $attributes = []): User
    {
        $user = User::factory()->create(array_merge(['role' => 'company'], $attributes));

        $company = Company::create([
            'user_id' => $user->id,
            'company_name' => fake()->company(),
        ]);

        $company->forceFill([
            'verification_status' => $verified ? 'verified' : 'unverified',
            'verified_at' => $verified ? now() : null,
            'slug' => 'empresa-'.$user->id,
        ])->save();

        return $user->refresh();
    }

    protected function candidateFor(User $user): Candidate
    {
        return Candidate::create(['user_id' => $user->id]);
    }

    protected function jobFor(User $companyUser, array $attributes = []): Job
    {
        return Job::create(array_merge([
            'company_id' => $companyUser->company->id,
            'title' => 'Desenvolvedor Laravel',
            'description' => 'Descrição da vaga.',
            'keywords' => 'PHP, Laravel',
            'work_mode' => 'remote',
            'status' => 'open',
            'moderation_status' => 'approved',
        ], $attributes));
    }

    protected function applicationFor(Candidate $candidate, Job $job): Application
    {
        return Application::create([
            'job_id' => $job->id,
            'candidate_id' => $candidate->id,
            'status' => 'in_progress',
        ]);
    }

    protected function adminUser(): User
    {
        $user = $this->candidateUser();
        $user->forceFill(['is_admin' => true])->save();

        return $user->refresh();
    }
}
