<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorite_jobs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_id')->constrained('jobs_listings')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['candidate_id', 'job_id']);
            $table->index('job_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorite_jobs');
    }
};
