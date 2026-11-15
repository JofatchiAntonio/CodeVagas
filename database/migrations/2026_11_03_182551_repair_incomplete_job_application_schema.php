<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('companies', 'user_id')) {
            Schema::table('companies', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }

        foreach (['company_name', 'description', 'website', 'logo_path'] as $column) {
            if (! Schema::hasColumn('companies', $column)) {
                Schema::table('companies', function (Blueprint $table) use ($column): void {
                    $column === 'description'
                        ? $table->text($column)->nullable()
                        : $table->string($column)->nullable();
                });
            }
        }

        if (! Schema::hasColumn('candidates', 'user_id')) {
            Schema::table('candidates', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }

        foreach (['headline', 'bio', 'resume_path'] as $column) {
            if (! Schema::hasColumn('candidates', $column)) {
                Schema::table('candidates', function (Blueprint $table) use ($column): void {
                    $column === 'bio'
                        ? $table->text($column)->nullable()
                        : $table->string($column)->nullable();
                });
            }
        }

        if (! Schema::hasColumn('skills', 'name')) {
            Schema::table('skills', function (Blueprint $table): void {
                $table->string('name')->nullable();
            });
        }

        if (! Schema::hasTable('jobs_listings')) {
            Schema::create('jobs_listings', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('company_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('description');
                $table->text('requirements')->nullable();
                $table->string('work_mode')->default('remote');
                $table->string('location')->nullable();
                $table->string('status')->default('open');
                $table->timestamps();
            });
        } else {
            if (! Schema::hasColumn('jobs_listings', 'company_id')) {
                Schema::table('jobs_listings', function (Blueprint $table): void {
                    $table->foreignId('company_id')->nullable()->constrained()->cascadeOnDelete();
                });
            }

            foreach (['title', 'description', 'requirements', 'work_mode', 'location', 'status'] as $column) {
                if (! Schema::hasColumn('jobs_listings', $column)) {
                    Schema::table('jobs_listings', function (Blueprint $table) use ($column): void {
                        match ($column) {
                            'description', 'requirements' => $table->text($column)->nullable(),
                            'work_mode' => $table->string($column)->default('remote'),
                            'status' => $table->string($column)->default('open'),
                            default => $table->string($column)->nullable(),
                        };
                    });
                }
            }
        }

        if (! Schema::hasColumn('candidate_skills', 'candidate_id')) {
            Schema::table('candidate_skills', function (Blueprint $table): void {
                $table->foreignId('candidate_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('candidate_skills', 'skill_id')) {
            Schema::table('candidate_skills', function (Blueprint $table): void {
                $table->foreignId('skill_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('job_skills', 'job_id')) {
            Schema::table('job_skills', function (Blueprint $table): void {
                $table->foreignId('job_id')->nullable()->constrained('jobs_listings')->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('job_skills', 'skill_id')) {
            Schema::table('job_skills', function (Blueprint $table): void {
                $table->foreignId('skill_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('job_stages', 'job_id')) {
            Schema::table('job_stages', function (Blueprint $table): void {
                $table->foreignId('job_id')->nullable()->constrained('jobs_listings')->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('job_stages', 'name')) {
            Schema::table('job_stages', function (Blueprint $table): void {
                $table->string('name')->nullable();
            });
        }

        if (! Schema::hasColumn('job_stages', 'order_column')) {
            Schema::table('job_stages', function (Blueprint $table): void {
                $table->integer('order_column')->default(1);
            });
        }

        if (! Schema::hasColumn('applications', 'job_id')) {
            Schema::table('applications', function (Blueprint $table): void {
                $table->foreignId('job_id')->nullable()->constrained('jobs_listings')->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('applications', 'candidate_id')) {
            Schema::table('applications', function (Blueprint $table): void {
                $table->foreignId('candidate_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('applications', 'job_stage_id')) {
            Schema::table('applications', function (Blueprint $table): void {
                $table->foreignId('job_stage_id')->nullable()->constrained()->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('applications', 'match_percentage')) {
            Schema::table('applications', function (Blueprint $table): void {
                $table->decimal('match_percentage', 5, 2)->default(0);
            });
        }

        if (! Schema::hasColumn('applications', 'status')) {
            Schema::table('applications', function (Blueprint $table): void {
                $table->string('status')->default('in_progress');
            });
        }

        if (Schema::hasColumn('users', 'role') && Schema::hasColumn('candidates', 'user_id')) {
            DB::table('users')
                ->where('role', 'candidate')
                ->whereNotExists(function (Builder $query): void {
                    $query->selectRaw('1')
                        ->from('candidates')
                        ->whereColumn('candidates.user_id', 'users.id');
                })
                ->eachById(function (object $user): void {
                    DB::table('candidates')->insert([
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep repaired columns and migrated profiles to avoid losing account data.
    }
};
