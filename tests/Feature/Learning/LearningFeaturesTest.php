<?php

namespace Tests\Feature\Learning;

use App\Models\Course;
use App\Models\KnowledgeQuiz;
use App\Models\LearningMaterial;
use App\Models\LearningPath;
use App\Models\QuizQuestion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class LearningFeaturesTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_only_published_courses_are_listed_and_viewable(): void
    {
        $user = $this->candidateUser();
        $this->candidateFor($user);

        $published = Course::create([
            'title' => 'Laravel seguro',
            'slug' => 'laravel-seguro',
            'description' => 'Boas práticas.',
            'is_published' => true,
        ]);
        $draft = Course::create([
            'title' => 'Rascunho interno',
            'slug' => 'rascunho-interno',
            'description' => 'Não publicado.',
            'is_published' => false,
        ]);

        $this->actingAs($user)
            ->get(route('learning.index'))
            ->assertOk()
            ->assertSee('Laravel seguro')
            ->assertDontSee('Rascunho interno');

        $this->actingAs($user)
            ->get(route('learning.courses.show', $published))
            ->assertOk()
            ->assertSee('Boas práticas.');

        $this->actingAs($user)
            ->get(route('learning.courses.show', $draft))
            ->assertNotFound();
    }

    public function test_learning_paths_list_their_courses(): void
    {
        $user = $this->candidateUser();
        $this->candidateFor($user);

        $course = Course::create([
            'title' => 'PHP moderno',
            'slug' => 'php-moderno',
            'description' => 'Curso de PHP.',
            'is_published' => true,
        ]);
        $path = LearningPath::create([
            'title' => 'Trilha backend',
            'slug' => 'trilha-backend',
            'description' => 'Da base à API.',
        ]);
        $path->courses()->attach($course->id, ['order_column' => 1]);

        $this->actingAs($user)
            ->get(route('learning.paths.show', $path))
            ->assertOk()
            ->assertSee('PHP moderno');
    }

    public function test_quiz_submission_scores_answers_and_records_an_attempt(): void
    {
        $user = $this->candidateUser();
        $this->candidateFor($user);

        $course = Course::create([
            'title' => 'Segurança web',
            'slug' => 'seguranca-web',
            'description' => 'Curso.',
            'is_published' => true,
        ]);
        $quiz = KnowledgeQuiz::create([
            'course_id' => $course->id,
            'title' => 'Questionário final',
            'passing_score' => 70,
        ]);
        $q1 = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => 'O que é CSRF?',
            'options' => ['Um ataque', 'Um cache', 'Um log'],
            'correct_option_index' => 0,
            'sort_order' => 1,
        ]);
        $q2 = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => 'Como guardar CVs?',
            'options' => ['Disco público', 'Disco privado'],
            'correct_option_index' => 1,
            'sort_order' => 2,
        ]);

        $this->actingAs($user)
            ->post(route('learning.quizzes.submit', $quiz), [
                'answers' => [
                    $q1->id => 0,
                    $q2->id => 1,
                ],
            ])
            ->assertSessionHas('quizResult.score', 100)
            ->assertSessionHas('quizResult.passed', true);

        $this->assertDatabaseHas('quiz_attempts', [
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'score' => 100,
            'passed' => true,
        ]);

        $this->actingAs($user)
            ->get(route('learning.quizzes.show', $quiz))
            ->assertOk()
            ->assertSee('Aprovado');
    }

    public function test_material_download_uses_a_signed_private_route(): void
    {
        Storage::fake('materials');

        $user = $this->candidateUser();
        $this->candidateFor($user);

        $course = Course::create([
            'title' => 'CURSO',
            'slug' => 'curso',
            'description' => 'Curso.',
            'is_published' => true,
        ]);
        $material = LearningMaterial::create([
            'course_id' => $course->id,
            'title' => 'Apostila',
            'type' => 'pdf',
            'path' => 'materiais/apostila.txt',
        ]);
        Storage::disk('materials')->put('materiais/apostila.txt', 'CONTEUDO DA APOSTILA');

        $page = $this->actingAs($user)
            ->get(route('learning.materials.show', $material))
            ->assertOk();

        $page->assertSee('Descarregar material');

        $this->actingAs($user)
            ->get(route('private.materials', $material))
            ->assertForbidden();

        $signedUrl = URL::temporarySignedRoute(
            'private.materials',
            now()->addMinutes(10),
            ['material' => $material->id, 'uid' => $user->id],
        );

        $response = $this->actingAs($user)
            ->get($signedUrl)
            ->assertOk();

        $this->assertStringContainsString('CONTEUDO DA APOSTILA', $response->streamedContent());
    }

    public function test_unpublished_course_materials_cannot_be_opened_or_downloaded(): void
    {
        Storage::fake('materials');

        $user = $this->candidateUser();
        $this->candidateFor($user);

        $course = Course::create([
            'title' => 'Curso oculto',
            'slug' => 'curso-oculto',
            'description' => 'Rascunho.',
            'is_published' => false,
        ]);
        $material = LearningMaterial::create([
            'course_id' => $course->id,
            'title' => 'Apostila oculta',
            'type' => 'pdf',
            'path' => 'materiais/oculta.txt',
        ]);
        Storage::disk('materials')->put('materiais/oculta.txt', 'SEGREDO');

        $this->actingAs($user)
            ->get(route('learning.materials.show', $material))
            ->assertNotFound();

        $signedUrl = URL::temporarySignedRoute(
            'private.materials',
            now()->addMinutes(10),
            ['material' => $material->id, 'uid' => $user->id],
        );

        $this->actingAs($user)
            ->get($signedUrl)
            ->assertNotFound();
    }

    public function test_skill_recommendations_are_only_available_to_candidates(): void
    {
        $company = $this->companyUser();
        $job = $this->jobFor($company);

        $candidateUser = $this->candidateUser();
        $candidate = $this->candidateFor($candidateUser);
        $candidate->skills()->create(['name' => 'PHP']);

        // A vaga pede PHP e Laravel; Laravel não existe no perfil, por isso
        // deve ser sugerido como competência a desenvolver.
        $this->actingAs($candidateUser)
            ->get(route('learning.recommendations'))
            ->assertOk()
            ->assertSee('laravel');

        $this->actingAs($company)
            ->get(route('learning.recommendations'))
            ->assertForbidden();
    }

    public function test_internships_page_only_lists_visible_internship_jobs(): void
    {
        $company = $this->companyUser();
        $user = $this->candidateUser();
        $this->candidateFor($user);

        $internship = $this->jobFor($company, [
            'title' => 'Estágio Laravel',
            'experience_level' => 'internship',
        ]);
        $senior = $this->jobFor($company, [
            'title' => 'Vaga sénior',
            'experience_level' => 'senior',
        ]);
        $hidden = $this->jobFor($company, [
            'title' => 'Estágio em moderação',
            'experience_level' => 'internship',
            'moderation_status' => 'pending',
        ]);

        $this->actingAs($user)
            ->get(route('learning.internships'))
            ->assertOk()
            ->assertSee('Estágio Laravel')
            ->assertDontSee('Vaga sénior')
            ->assertDontSee('Estágio em moderação');
    }
}
