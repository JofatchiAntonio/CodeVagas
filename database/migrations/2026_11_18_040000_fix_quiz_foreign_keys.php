<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * As migrações iniciais de formação usaram `constrained()` para `quiz_id`,
     * que aponta para uma tabela `quizzes` inexistente (a real é
     * `knowledge_quizzes`). Em SQLite isso impede até operações simples como
     * eliminar um utilizador. Recriamos as duas tabelas com a foreign key
     * correta, preservando os dados existentes.
     */
    public function up(): void
    {
        if (! Schema::hasTable('knowledge_quizzes')) {
            return;
        }

        $questions = Schema::hasTable('quiz_questions')
            ? DB::table('quiz_questions')->get()->map(fn ($row): array => (array) $row)->all()
            : [];
        $attempts = Schema::hasTable('quiz_attempts')
            ? DB::table('quiz_attempts')->get()->map(fn ($row): array => (array) $row)->all()
            : [];

        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('quiz_questions');

        Schema::create('quiz_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained('knowledge_quizzes')->cascadeOnDelete();
            $table->text('question');
            $table->json('options');
            $table->unsignedTinyInteger('correct_option_index');
            $table->text('explanation')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('quiz_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained('knowledge_quizzes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->boolean('passed')->default(false);
            $table->json('answers');
            $table->timestamps();

            $table->index(['quiz_id', 'user_id']);
        });

        foreach ($questions as $question) {
            DB::table('quiz_questions')->insert($question);
        }

        foreach ($attempts as $attempt) {
            DB::table('quiz_attempts')->insert($attempt);
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // A correção não é revertida: a definição original é que estava errada.
    }
};
