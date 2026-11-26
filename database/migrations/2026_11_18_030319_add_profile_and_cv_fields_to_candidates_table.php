<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidates', function (Blueprint $table): void {
            foreach (['phone', 'location', 'portfolio_url', 'github_url', 'linkedin_url', 'desired_role'] as $column) {
                if (! Schema::hasColumn('candidates', $column)) {
                    $table->string($column)->nullable()->after('bio');
                }
            }

            if (! Schema::hasColumn('candidates', 'expected_salary')) {
                $table->decimal('expected_salary', 12, 2)->nullable()->after('desired_role');
            }

            if (! Schema::hasColumn('candidates', 'available_for_internship')) {
                $table->boolean('available_for_internship')->default(false)->after('expected_salary');
            }

            if (! Schema::hasColumn('candidates', 'cv_original_name')) {
                $table->string('cv_original_name')->nullable()->after('resume_text');
            }

            if (! Schema::hasColumn('candidates', 'cv_uploaded_at')) {
                $table->timestamp('cv_uploaded_at')->nullable()->after('cv_original_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table): void {
            $table->dropColumn([
                'phone',
                'location',
                'portfolio_url',
                'github_url',
                'linkedin_url',
                'desired_role',
                'expected_salary',
                'available_for_internship',
                'cv_original_name',
                'cv_uploaded_at',
            ]);
        });
    }
};
