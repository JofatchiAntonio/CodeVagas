<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Support\YouTube;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleCourseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Cursos curtos de demonstração para popular a aba de formação.
     *
     * @return array<string, array{title: string, description: string, level: string, duration_hours: int, video_id: string}>
     */
    private function courses(): array
    {
        return [
            'demo-javascript-do-zero' => [
                'title' => 'JavaScript do zero',
                'description' => 'Aprenda JavaScript desde as bases, com exemplos práticos passo a passo.',
                'level' => 'beginner',
                'duration_hours' => 8,
                'video_id' => 'PkZNo7MFNFg',
            ],
            'demo-python-para-iniciantes' => [
                'title' => 'Python para iniciantes',
                'description' => 'Comece a programar em Python com conceitos simples e exercícios.',
                'level' => 'beginner',
                'duration_hours' => 6,
                'video_id' => 'rfscVS0vtbw',
            ],
            'demo-html-para-iniciantes' => [
                'title' => 'HTML para iniciantes',
                'description' => 'Construa as suas primeiras páginas web com HTML semântico.',
                'level' => 'beginner',
                'duration_hours' => 3,
                'video_id' => 'qz0aGYrrlhU',
            ],
            'demo-css-do-zero' => [
                'title' => 'CSS do zero',
                'description' => 'Estilize páginas web com layouts, cores e responsividade.',
                'level' => 'beginner',
                'duration_hours' => 5,
                'video_id' => '1Rs2ND1ryYc',
            ],
            'demo-react-na-pratica' => [
                'title' => 'React na prática',
                'description' => 'Crie interfaces com componentes, estado e boas práticas.',
                'level' => 'intermediate',
                'duration_hours' => 4,
                'video_id' => 'sBws8MSXN7A',
            ],
            'demo-bases-de-dados-e-sql' => [
                'title' => 'Bases de dados e SQL',
                'description' => 'Aprenda a consultar bases de dados relacionais com SQL.',
                'level' => 'beginner',
                'duration_hours' => 6,
                'video_id' => 'HXV3zeQKqGY',
            ],
            'demo-git-e-github' => [
                'title' => 'Git e GitHub',
                'description' => 'Versionamento de código: commits, branches e colaboração.',
                'level' => 'beginner',
                'duration_hours' => 2,
                'video_id' => '8JJ101D3knE',
            ],
            'demo-introducao-a-programacao' => [
                'title' => 'Introdução à programação',
                'description' => 'Conceitos fundamentais da programação e da ciência da computação.',
                'level' => 'beginner',
                'duration_hours' => 4,
                'video_id' => 'zOjov-2OZ0E',
            ],
            'demo-java-para-iniciantes' => [
                'title' => 'Java para iniciantes',
                'description' => 'Aprenda Java do zero com classes, métodos e aplicações simples.',
                'level' => 'beginner',
                'duration_hours' => 8,
                'video_id' => 'eIrMbAQSU34',
            ],
            'demo-excel-para-analise' => [
                'title' => 'Excel para análise de dados',
                'description' => 'Use fórmulas, tabelas e gráficos para analisar dados.',
                'level' => 'beginner',
                'duration_hours' => 5,
                'video_id' => 'Vl0H-qTclOg',
            ],
        ];
    }

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach ($this->courses() as $slug => $data) {
                $course = Course::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'title' => $data['title'],
                        'description' => $data['description'],
                        'provider' => 'YouTube',
                        'level' => $data['level'],
                        'duration_hours' => $data['duration_hours'],
                        'is_published' => true,
                    ],
                );

                LearningMaterial::firstOrCreate(
                    [
                        'course_id' => $course->id,
                        'url' => YouTube::watchUrl($data['video_id']),
                    ],
                    [
                        'title' => $data['title'],
                        'type' => 'video',
                        'description' => 'Vídeo disponível no canal do YouTube.',
                        'sort_order' => 1,
                    ],
                );

                $course->update([
                    'thumbnail_path' => YouTube::thumbnailUrl($data['video_id']),
                ]);
            }
        });
    }
}
