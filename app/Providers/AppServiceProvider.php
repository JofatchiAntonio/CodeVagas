<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Call;
use App\Models\Company;
use App\Models\Interview;
use App\Models\Job;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(fn (User $user, string $ability): ?bool => $user->blocked_at ? false : null);

        Gate::define('candidate', fn (User $user): bool => $user->role === 'candidate');
        Gate::define('company', fn (User $user): bool => $user->role === 'company');
        Gate::define('admin', fn (User $user): bool => (bool) $user->is_admin);
        Gate::define('verified-company', fn (User $user): bool => $user->role === 'company'
            && $user->company?->verification_status === 'verified');

        Gate::define('manage-company', fn (User $user, Company $company): bool => $user->company?->id === $company->id);

        Gate::define('manage-job', fn (User $user, Job $job): bool => $user->company?->id === $job->company_id);

        Gate::define('view-application', function (User $user, Application $application): bool {
            if ($user->company?->id === $application->job?->company_id) {
                return true;
            }

            return $user->candidate?->id === $application->candidate_id;
        });

        Gate::define('manage-interview', fn (User $user, Interview $interview): bool => $user->company?->id === $interview->job?->company_id);

        Gate::define('view-call', fn (User $user, Call $call): bool => $call->isParticipant($user));

        Gate::define('answer-call', fn (User $user, Call $call): bool => $call->receiver_id === $user->id);

        Gate::define('view-cv', function (User $user, Application $application): bool {
            if ($user->candidate?->id === $application->candidate_id) {
                return true;
            }

            return $user->company?->id === $application->job?->company_id;
        });
    }
}
