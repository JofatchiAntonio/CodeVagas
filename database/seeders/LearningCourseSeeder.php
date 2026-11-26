<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\LearningMaterial;
use App\Models\LearningPath;
use App\Support\YouTube;
use Illuminate\Database\Seeder;

class LearningCourseSeeder extends Seeder
{
    /**
     * Cursos públicos do YouTube para popular a aba de aprendizagem.
     *
     * @return array<string, array{title: string, description: string, level: string, videos: array<int, array{id: string, title: string}>}>
     */
    private function courses(): array
    {
        return [
            'javascript-do-zero' => [
                'title' => 'JavaScript do zero',
                'description' => 'Curso completo para aprender JavaScript desde as bases, com exemplos práticos.',
                'level' => 'beginner',
                'videos' => [
                    ['id' => 'PkZNo7MFNFg', 'title' => 'Learn JavaScript - Full Course for Beginners'],
                    ['id' => 'W6NZfCO5SIk', 'title' => 'JavaScript Course for Beginners'],
                ],
            ],
            'python-para-iniciantes' => [
                'title' => 'Python para iniciantes',
                'description' => 'Aprenda a linguagem Python passo a passo, dos conceitos básicos à prática.',
                'level' => 'beginner',
                'videos' => [
                    ['id' => 'rfscVS0vtbw', 'title' => 'Learn Python - Full Course for Beginners'],
                ],
            ],
            'react-primeiros-passos' => [
                'title' => 'React: primeiros passos',
                'description' => 'Construa interfaces com React: componentes, estado e boas práticas.',
                'level' => 'intermediate',
                'videos' => [
                    ['id' => 'sBws8MSXN7A', 'title' => 'React JS Crash Course'],
                    ['id' => 'bMknfKXIFA8', 'title' => "React Course - Beginner's Tutorial"],
                ],
            ],
            'bases-de-dados-e-sql' => [
                'title' => 'Bases de dados e SQL',
                'description' => 'Compreenda bases de dados relacionais e escreva consultas SQL com confiança.',
                'level' => 'beginner',
                'videos' => [
                    ['id' => 'HXV3zeQKqGY', 'title' => 'SQL Tutorial - Full Database Course for Beginners'],
                ],
            ],
            'git-e-github-na-pratica' => [
                'title' => 'Git e GitHub na prática',
                'description' => 'Versionamento de código: commits, branches, pull requests e colaboração.',
                'level' => 'beginner',
                'videos' => [
                    ['id' => '8JJ101D3knE', 'title' => 'Git Tutorial for Beginners'],
                ],
            ],
            'introducao-a-programacao' => [
                'title' => 'Introdução à programação',
                'description' => 'Conceitos fundamentais de programação e ciência da computação.',
                'level' => 'beginner',
                'videos' => [
                    ['id' => 'zOjov-2OZ0E', 'title' => 'Introduction to Programming and Computer Science'],
                ],
            ],
        ];
    }

    public function run(): void
    {
        foreach ($this->courses() as $slug => $data) {
            $course = Course::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'provider' => 'YouTube',
                    'level' => $data['level'],
                    'is_published' => true,
                ],
            );

            foreach (array_values($data['videos']) as $index => $video) {
                LearningMaterial::firstOrCreate(
                    [
                        'course_id' => $course->id,
                        'url' => YouTube::watchUrl($video['id']),
                    ],
                    [
                        'title' => $video['title'],
                        'type' => 'video',
                        'description' => 'Vídeo disponível no canal do YouTube.',
                        'sort_order' => $index + 1,
                    ],
                );
            }

            $course->update([
                'thumbnail_path' => YouTube::thumbnailUrl($data['videos'][0]['id']),
            ]);
        }

        $path = LearningPath::firstOrCreate(
            ['slug' => 'trilha-de-desenvolvimento-web'],
            [
                'title' => 'Trilha de desenvolvimento web',
                'description' => 'Do primeiro algoritmo às interfaces modernas, com vídeos do YouTube.',
            ],
        );

        $slugs = ['introducao-a-programacao', 'javascript-do-zero', 'react-primeiros-passos'];
        $idsBySlug = Course::whereIn('slug', $slugs)->pluck('id', 'slug');
        $orderedCourses = [];

        foreach ($slugs as $order => $slug) {
            $orderedCourses[$idsBySlug[$slug]] = ['order_column' => $order + 1];
        }

        $path->courses()->sync($orderedCourses);
    }
}
