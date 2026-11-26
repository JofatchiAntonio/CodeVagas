<?php

namespace Tests\Feature\Learning;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\LearningPath;
use Database\Seeders\LearningCourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class LearningCourseSeederTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_seeder_cria_cursos_publicados_com_videos_do_youtube(): void
    {
        $this->seed(LearningCourseSeeder::class);

        $this->assertSame(6, Course::count());
        $this->assertSame(8, LearningMaterial::count());
        $this->assertDatabaseHas('courses', [
            'slug' => 'javascript-do-zero',
            'provider' => 'YouTube',
            'is_published' => true,
            'thumbnail_path' => 'https://i.ytimg.com/vi/PkZNo7MFNFg/hqdefault.jpg',
        ]);
        $this->assertDatabaseHas('learning_materials', [
            'url' => 'https://www.youtube.com/watch?v=rfscVS0vtbw',
            'type' => 'video',
            'sort_order' => 1,
        ]);

        $path = LearningPath::where('slug', 'trilha-de-desenvolvimento-web')->firstOrFail();
        $this->assertSame(
            ['introducao-a-programacao', 'javascript-do-zero', 'react-primeiros-passos'],
            $path->courses()->orderBy('order_column')->pluck('slug')->all(),
        );

        $this->seed(LearningCourseSeeder::class);

        $this->assertSame(6, Course::count());
        $this->assertSame(8, LearningMaterial::count());
    }

    public function test_aba_de_aprendizagem_mostra_os_videos_semeados(): void
    {
        $this->seed(LearningCourseSeeder::class);

        $user = $this->candidateUser();
        $this->candidateFor($user);

        $this->actingAs($user)
            ->get(route('learning.index'))
            ->assertOk()
            ->assertSee('JavaScript do zero')
            ->assertSee('Python para iniciantes')
            ->assertSee('https://i.ytimg.com/vi/PkZNo7MFNFg/hqdefault.jpg', false);

        $course = Course::where('slug', 'javascript-do-zero')->firstOrFail();

        $this->actingAs($user)
            ->get(route('learning.courses.show', $course))
            ->assertOk()
            ->assertSee('Learn JavaScript - Full Course for Beginners');

        $material = $course->materials()->firstOrFail();

        $this->actingAs($user)
            ->get(route('learning.materials.show', $material))
            ->assertOk()
            ->assertSee('youtube-nocookie.com/embed/PkZNo7MFNFg', false);
    }
}
