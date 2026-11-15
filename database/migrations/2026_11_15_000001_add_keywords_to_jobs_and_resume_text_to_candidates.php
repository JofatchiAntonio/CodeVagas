<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs_listings', function (Blueprint $table) {
            // Palavras-chave enviadas pela empresa ao publicar a vaga,
            // usadas para calcular a compatibilidade com o currículo.
            $table->text('keywords')->nullable()->after('requirements');
        });

        Schema::table('candidates', function (Blueprint $table) {
            // Texto extraído do currículo (PDF/DOCX) no momento do envio.
            $table->longText('resume_text')->nullable()->after('resume_path');
        });
    }

    public function down(): void
    {
        Schema::table('jobs_listings', function (Blueprint $table) {
            $table->dropColumn('keywords');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropColumn('resume_text');
        });
    }
};
