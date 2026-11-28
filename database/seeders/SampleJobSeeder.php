<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleJobSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Vagas curtas de demonstração para popular a plataforma local.
     *
     * @return array<int, array<string, mixed>>
     */
    private function jobs(): array
    {
        return [
            [
                'title' => 'Desenvolvedor Frontend React',
                'description' => 'Construir interfaces web com React, Tailwind e consumo de APIs REST.',
                'requirements' => 'React, JavaScript, HTML/CSS e noções de Git.',
                'keywords' => 'React, JavaScript, Tailwind, API REST',
                'work_mode' => 'remote',
                'location' => 'Remoto',
                'salary_min' => 450000,
                'salary_max' => 700000,
                'salary_currency' => 'AOA',
                'experience_level' => 'junior',
            ],
            [
                'title' => 'Desenvolvedor Backend PHP/Laravel',
                'description' => 'Manter e criar endpoints em Laravel, com foco em testes e performance.',
                'requirements' => 'PHP, Laravel, Eloquent, MySQL ou SQLite.',
                'keywords' => 'PHP, Laravel, Eloquent, testes',
                'work_mode' => 'hybrid',
                'location' => 'Luanda',
                'salary_min' => 600000,
                'salary_max' => 900000,
                'salary_currency' => 'AOA',
                'experience_level' => 'mid',
            ],
            [
                'title' => 'Estagiário de Ciência de Dados',
                'description' => 'Apoiar a limpeza de dados e a criação de relatórios simples.',
                'requirements' => 'Python, pandas, noções de SQL e vontade de aprender.',
                'keywords' => 'Python, pandas, SQL, relatórios',
                'work_mode' => 'remote',
                'location' => 'Remoto',
                'salary_min' => 150000,
                'salary_max' => 250000,
                'salary_currency' => 'AOA',
                'experience_level' => 'internship',
            ],
            [
                'title' => 'Designer UX/UI',
                'description' => 'Desenhar fluxos e ecrãs de produtos digitais com foco em usabilidade.',
                'requirements' => 'Figma, wireframes, design system e prototipagem.',
                'keywords' => 'Figma, UX, UI, prototipagem',
                'work_mode' => 'remote',
                'location' => 'Remoto',
                'salary_min' => 500000,
                'salary_max' => 800000,
                'salary_currency' => 'AOA',
                'experience_level' => 'mid',
            ],
            [
                'title' => 'Analista de Dados',
                'description' => 'Transformar dados em indicadores claros para apoiar decisões da equipa.',
                'requirements' => 'SQL, Excel, Power BI e comunicação clara.',
                'keywords' => 'SQL, Power BI, Excel, indicadores',
                'work_mode' => 'hybrid',
                'location' => 'Luanda',
                'salary_min' => 550000,
                'salary_max' => 850000,
                'salary_currency' => 'AOA',
                'experience_level' => 'junior',
            ],
            [
                'title' => 'Engenheiro DevOps',
                'description' => 'Automatizar implementações e acompanhar a disponibilidade dos serviços.',
                'requirements' => 'Docker, CI/CD, Linux e noções de monitorização.',
                'keywords' => 'Docker, CI/CD, Linux, monitorização',
                'work_mode' => 'remote',
                'location' => 'Remoto',
                'salary_min' => 900000,
                'salary_max' => 1400000,
                'salary_currency' => 'AOA',
                'experience_level' => 'senior',
            ],
            [
                'title' => 'Gestor de Produto Digital',
                'description' => 'Definir prioridades, acompanhar entregas e alinhar produto com objetivos de negócio.',
                'requirements' => 'Gestão de produto, scrum, análise de requisitos e métricas.',
                'keywords' => 'produto, scrum, requisitos, métricas',
                'work_mode' => 'hybrid',
                'location' => 'Luanda',
                'salary_min' => 750000,
                'salary_max' => 1100000,
                'salary_currency' => 'AOA',
                'experience_level' => 'mid',
            ],
            [
                'title' => 'Técnico de Suporte TI',
                'description' => 'Resolver pedidos de suporte e manter os postos de trabalho operacionais.',
                'requirements' => 'Windows, redes, Microsoft 365 e atendimento ao cliente.',
                'keywords' => 'suporte, Windows, redes, Microsoft 365',
                'work_mode' => 'on_site',
                'location' => 'Luanda',
                'salary_min' => 350000,
                'salary_max' => 550000,
                'salary_currency' => 'AOA',
                'experience_level' => 'junior',
            ],
            [
                'title' => 'Especialista em Marketing Digital',
                'description' => 'Criar campanhas simples e acompanhar resultados em canais digitais.',
                'requirements' => 'SEO, redes sociais, Google Analytics e redação.',
                'keywords' => 'SEO, redes sociais, Analytics, campanhas',
                'work_mode' => 'remote',
                'location' => 'Remoto',
                'salary_min' => 450000,
                'salary_max' => 700000,
                'salary_currency' => 'AOA',
                'experience_level' => 'mid',
            ],
            [
                'title' => 'Administrador de Bases de Dados',
                'description' => 'Gerir bases de dados, cópias de segurança e consultas de performance.',
                'requirements' => 'PostgreSQL ou MySQL, backup, índices e SQL avançado.',
                'keywords' => 'PostgreSQL, MySQL, backup, SQL',
                'work_mode' => 'remote',
                'location' => 'Remoto',
                'salary_min' => 950000,
                'salary_max' => 1500000,
                'salary_currency' => 'AOA',
                'experience_level' => 'senior',
            ],
        ];
    }

    public function run(): void
    {
        $company = Company::where('company_name', 'CIVRA')->firstOrFail();
        $moderatorId = User::where('email', 'ajofatchi@gmail.com')->value('id');

        DB::transaction(function () use ($company, $moderatorId): void {
            foreach ($this->jobs() as $job) {
                Job::firstOrCreate(
                    ['company_id' => $company->id, 'title' => $job['title']],
                    array_merge($job, [
                        'status' => 'open',
                        'moderation_status' => 'approved',
                        'moderation_notes' => 'Vaga de demonstração aprovada.',
                        'moderated_at' => now(),
                        'moderated_by' => $moderatorId,
                    ]),
                );
            }
        });
    }
}
