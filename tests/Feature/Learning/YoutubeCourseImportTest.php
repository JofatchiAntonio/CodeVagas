<?php

namespace Tests\Feature\Learning;

use App\Models\Course;
use App\Models\LearningMaterial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\Support\CreatesPlatformData;
use Tests\TestCase;

class YoutubeCourseImportTest extends TestCase
{
    use CreatesPlatformData;
    use RefreshDatabase;

    public function test_admin_importa_video_com_metadados_da_api(): void
    {
        config(['services.youtube.key' => 'test-key']);

        Http::preventStrayRequests();
        Http::fake([
            'www.googleapis.com/youtube/v3/videos*' => Http::response([
                'items' => [[
                    'id' => 'dQw4w9WgXcQ',
                    'snippet' => [
                        'title' => 'Laravel do zero',
                        'description' => 'Curso completo de Laravel.',
                        'thumbnails' => ['high' => ['url' => 'https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg']],
                    ],
                    'contentDetails' => ['duration' => 'PT1H30M0S'],
                ]],
            ]),
        ]);

        $this->actingAs($this->adminUser())
            ->post(route('admin.learning.courses.store'), [
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'title' => 'Título local',
                'description' => 'Descrição local',
                'level' => 'intermediate',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.learning.courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'title' => 'Laravel do zero',
            'slug' => 'laravel-do-zero',
            'description' => 'Curso completo de Laravel.',
            'provider' => 'YouTube',
            'level' => 'intermediate',
            'duration_hours' => 2,
            'thumbnail_path' => 'https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            'is_published' => true,
        ]);
        $this->assertDatabaseHas('learning_materials', [
            'title' => 'Laravel do zero',
            'type' => 'video',
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'sort_order' => 1,
        ]);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'id=dQw4w9WgXcQ')
            && str_contains($request->url(), 'key=test-key'));
    }

    public function test_admin_importa_playlist_com_videos_ordenados(): void
    {
        config(['services.youtube.key' => 'test-key']);

        $firstId = str_repeat('a', 11);
        $secondId = str_repeat('b', 11);
        $hiddenId = str_repeat('c', 11);

        Http::preventStrayRequests();
        Http::fake([
            'www.googleapis.com/youtube/v3/playlists*' => Http::response([
                'items' => [[
                    'snippet' => [
                        'title' => 'Trilha PHP',
                        'description' => 'Da base à API.',
                        'thumbnails' => ['high' => ['url' => 'https://i.ytimg.com/vi/'.$firstId.'/hqdefault.jpg']],
                    ],
                ]],
            ]),
            'www.googleapis.com/youtube/v3/playlistItems*' => Http::response([
                'items' => [
                    ['snippet' => ['title' => 'Aula 1', 'description' => 'Introdução', 'resourceId' => ['videoId' => $firstId]]],
                    ['snippet' => ['title' => 'Aula 2', 'description' => 'REST', 'resourceId' => ['videoId' => $secondId]]],
                    ['snippet' => ['title' => 'Private video', 'resourceId' => ['videoId' => $hiddenId]]],
                ],
            ]),
            'www.googleapis.com/youtube/v3/videos*' => Http::response([
                'items' => [
                    ['id' => $firstId, 'contentDetails' => ['duration' => 'PT30M']],
                    ['id' => $secondId, 'contentDetails' => ['duration' => 'PT45M']],
                ],
            ]),
        ]);

        $this->actingAs($this->adminUser())
            ->post(route('admin.learning.courses.store'), [
                'url' => 'https://www.youtube.com/playlist?list=PL1234567890',
                'title' => 'Título local',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.learning.courses.index'));

        $this->assertDatabaseHas('courses', [
            'title' => 'Trilha PHP',
            'slug' => 'trilha-php',
            'provider' => 'YouTube',
            'duration_hours' => 2,
        ]);
        $this->assertDatabaseCount('learning_materials', 2);
        $this->assertDatabaseHas('learning_materials', ['title' => 'Aula 1', 'url' => 'https://www.youtube.com/watch?v='.$firstId, 'sort_order' => 1]);
        $this->assertDatabaseHas('learning_materials', ['title' => 'Aula 2', 'url' => 'https://www.youtube.com/watch?v='.$secondId, 'sort_order' => 2]);
        $this->assertDatabaseMissing('learning_materials', ['title' => 'Private video']);
    }

    public function test_candidato_nao_pode_importar_cursos(): void
    {
        $this->actingAs($this->candidateUser())
            ->post(route('admin.learning.courses.store'), [
                'url' => 'https://youtu.be/dQw4w9WgXcQ',
                'title' => 'Curso',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_importacao_rejeita_link_que_nao_e_do_youtube(): void
    {
        $this->actingAs($this->adminUser())
            ->post(route('admin.learning.courses.store'), [
                'url' => 'https://example.com/watch?v=dQw4w9WgXcQ',
                'title' => 'Curso',
            ])
            ->assertSessionHasErrors([
                'url' => 'Indique um link válido de vídeo ou playlist do YouTube.',
            ]);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_importacao_sem_chave_de_api_usa_os_dados_enviados(): void
    {
        config(['services.youtube.key' => null]);

        Http::preventStrayRequests();

        $this->actingAs($this->adminUser())
            ->post(route('admin.learning.courses.store'), [
                'url' => 'https://youtu.be/dQw4w9WgXcQ?t=10',
                'title' => 'PHP para iniciantes',
                'description' => 'Descrição preenchida pelo administrador.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.learning.courses.index'));

        $this->assertDatabaseHas('courses', [
            'title' => 'PHP para iniciantes',
            'provider' => 'YouTube',
            'thumbnail_path' => 'https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            'duration_hours' => 0,
        ]);
        $this->assertDatabaseHas('learning_materials', [
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'type' => 'video',
        ]);
        Http::assertNothingSent();
    }

    public function test_importacao_de_playlist_sem_chave_de_api_e_recusada(): void
    {
        config(['services.youtube.key' => null]);

        Http::preventStrayRequests();

        $this->actingAs($this->adminUser())
            ->post(route('admin.learning.courses.store'), [
                'url' => 'https://www.youtube.com/playlist?list=PL1234567890',
                'title' => 'Playlist',
            ])
            ->assertSessionHasErrors([
                'url' => 'Para importar uma playlist é necessário configurar a chave YOUTUBE_API_KEY.',
            ]);

        $this->assertDatabaseCount('courses', 0);
        Http::assertNothingSent();
    }

    public function test_falha_da_api_nao_cria_curso(): void
    {
        config(['services.youtube.key' => 'test-key']);

        Http::preventStrayRequests();
        Http::fake([
            'www.googleapis.com/youtube/v3/*' => Http::response([], 500),
        ]);

        $this->actingAs($this->adminUser())
            ->post(route('admin.learning.courses.store'), [
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'title' => 'Curso',
            ])
            ->assertSessionHasErrors([
                'url' => 'Não foi possível consultar o YouTube. Tente novamente mais tarde.',
            ]);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_material_de_video_youtube_mostra_player_incorporado(): void
    {
        $user = $this->candidateUser();
        $this->candidateFor($user);

        $course = Course::create([
            'title' => 'Curso com vídeo',
            'slug' => 'curso-com-video',
            'description' => 'Curso.',
            'is_published' => true,
        ]);
        $material = LearningMaterial::create([
            'course_id' => $course->id,
            'title' => 'Aula 1',
            'type' => 'video',
            'url' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);

        $this->actingAs($user)
            ->get(route('learning.materials.show', $material))
            ->assertOk()
            ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('Ver no YouTube');
    }

    public function test_material_de_video_fora_do_youtube_nao_cria_iframe(): void
    {
        $user = $this->candidateUser();
        $this->candidateFor($user);

        $course = Course::create([
            'title' => 'Curso externo',
            'slug' => 'curso-externo',
            'description' => 'Curso.',
            'is_published' => true,
        ]);
        $material = LearningMaterial::create([
            'course_id' => $course->id,
            'title' => 'Vídeo externo',
            'type' => 'video',
            'url' => 'https://example.com/video.mp4',
        ]);

        $this->actingAs($user)
            ->get(route('learning.materials.show', $material))
            ->assertOk()
            ->assertDontSee('youtube-nocookie.com')
            ->assertSee('Abrir recurso externo');
    }

    public function test_cursos_mostram_apenas_miniaturas_validas_do_youtube(): void
    {
        $user = $this->candidateUser();
        $this->candidateFor($user);

        Course::create([
            'title' => 'Curso com miniatura',
            'slug' => 'curso-com-miniatura',
            'description' => 'Curso.',
            'thumbnail_path' => 'https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            'is_published' => true,
        ]);
        Course::create([
            'title' => 'Curso com miniatura externa',
            'slug' => 'curso-com-miniatura-externa',
            'description' => 'Curso.',
            'thumbnail_path' => 'https://evil.example/rastreador.png',
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->get(route('learning.index'))
            ->assertOk()
            ->assertSee('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', false)
            ->assertDontSee('evil.example');
    }

    public function test_admin_pode_acessar_a_gestao_e_o_formulario_de_importacao(): void
    {
        $this->actingAs($this->adminUser())
            ->get(route('admin.learning.courses.index'))
            ->assertOk()
            ->assertSee('Cursos do YouTube');

        $this->actingAs($this->adminUser())
            ->get(route('admin.learning.courses.create'))
            ->assertOk()
            ->assertSee('Importar curso do YouTube');
    }

    public function test_admin_pode_retirar_e_voltar_a_publicar_curso(): void
    {
        $course = Course::create([
            'title' => 'Curso publicado',
            'slug' => 'curso-publicado',
            'description' => 'Curso.',
            'provider' => 'YouTube',
            'is_published' => true,
        ]);

        $this->actingAs($this->adminUser())
            ->patch(route('admin.learning.courses.toggle', $course))
            ->assertRedirect();

        $this->assertFalse($course->fresh()->is_published);

        $this->actingAs($this->adminUser())
            ->patch(route('admin.learning.courses.toggle', $course))
            ->assertRedirect();

        $this->assertTrue($course->fresh()->is_published);
    }
}
