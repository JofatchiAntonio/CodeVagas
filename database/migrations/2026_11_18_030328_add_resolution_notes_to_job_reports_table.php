<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_reports', function (Blueprint $table): void {
            if (! Schema::hasColumn('job_reports', 'resolution_notes')) {
                $table->text('resolution_notes')->nullable()->after('reviewed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_reports', function (Blueprint $table): void {
            $table->dropColumn('resolution_notes');
        });
    }
};
