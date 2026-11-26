<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs_listings', function (Blueprint $table): void {
            if (! Schema::hasColumn('jobs_listings', 'salary_min')) {
                $table->decimal('salary_min', 12, 2)->nullable()->after('keywords');
            }

            if (! Schema::hasColumn('jobs_listings', 'salary_max')) {
                $table->decimal('salary_max', 12, 2)->nullable()->after('salary_min');
            }

            if (! Schema::hasColumn('jobs_listings', 'salary_currency')) {
                $table->string('salary_currency', 3)->default('AOA')->after('salary_max');
            }

            if (! Schema::hasColumn('jobs_listings', 'experience_level')) {
                $table->enum('experience_level', ['internship', 'junior', 'mid', 'senior', 'lead'])
                    ->default('junior')
                    ->after('salary_currency');
            }

            if (! Schema::hasColumn('jobs_listings', 'moderation_status')) {
                $table->enum('moderation_status', ['pending', 'approved', 'rejected'])
                    ->default('pending')
                    ->after('experience_level');
            }

            if (! Schema::hasColumn('jobs_listings', 'moderation_notes')) {
                $table->text('moderation_notes')->nullable()->after('moderation_status');
            }

            if (! Schema::hasColumn('jobs_listings', 'moderated_at')) {
                $table->timestamp('moderated_at')->nullable()->after('moderation_notes');
            }

            if (! Schema::hasColumn('jobs_listings', 'moderated_by')) {
                $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete()->after('moderated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jobs_listings', function (Blueprint $table): void {
            $table->dropColumn([
                'salary_min',
                'salary_max',
                'salary_currency',
                'experience_level',
                'moderation_status',
                'moderation_notes',
                'moderated_at',
                'moderated_by',
            ]);
        });
    }
};
