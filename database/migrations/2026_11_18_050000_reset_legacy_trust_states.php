<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Estados legados foram criados antes de existir verificação/moderação
     * reais. Voltam à fila para serem analisados explicitamente.
     */
    public function up(): void
    {
        DB::table('companies')
            ->where('verification_status', 'verified')
            ->update([
                'verification_status' => 'unverified',
                'verified_at' => null,
                'verification_notes' => null,
            ]);

        DB::table('jobs_listings')
            ->where('moderation_status', 'approved')
            ->update([
                'moderation_status' => 'pending',
                'moderation_notes' => null,
                'moderated_at' => null,
                'moderated_by' => null,
            ]);
    }

    public function down(): void
    {
        // Não é possível reconstruir quais registos foram realmente analisados.
    }
};
