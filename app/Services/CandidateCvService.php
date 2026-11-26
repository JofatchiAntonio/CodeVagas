<?php

namespace App\Services;

use App\Models\Candidate;
use Illuminate\Support\Str;

class CandidateCvService
{
    /**
     * Monta o documento a partir dos dados já existentes no perfil.
     * Nenhuma decisão é tomada: o candidato controla toda a informação.
     *
     * @return array<string, mixed>
     */
    public function document(Candidate $candidate): array
    {
        $candidate->loadMissing(['user', 'skills', 'educations', 'experiences', 'portfolioProjects']);

        return [
            'name' => $candidate->user?->name ?: 'Candidato',
            'email' => $candidate->user?->email,
            'headline' => $candidate->headline ?: $candidate->desired_role,
            'location' => $candidate->location,
            'phone' => $candidate->phone,
            'summary' => $candidate->bio,
            'links' => $this->links($candidate),
            'skills' => $candidate->skills->pluck('name')->sort()->values()->all(),
            'educations' => $candidate->educations->map(fn ($education): array => [
                'institution' => $education->institution,
                'title' => trim(($education->degree ?: '').' '.($education->field_of_study ?: '')),
                'period' => $this->period($education->start_date, $education->end_date, (bool) $education->is_current),
                'description' => $education->description,
            ])->all(),
            'experiences' => $candidate->experiences->map(fn ($experience): array => [
                'company' => $experience->company,
                'role' => $experience->role,
                'period' => $this->period($experience->start_date, $experience->end_date, (bool) $experience->is_current),
                'description' => $experience->description,
            ])->all(),
            'projects' => $candidate->portfolioProjects->map(fn ($project): array => [
                'title' => $project->title,
                'description' => $project->description,
                'technologies' => $project->technologies,
                'url' => $this->safeUrl($project->url),
                'repository_url' => $this->safeUrl($project->repository_url),
            ])->all(),
        ];
    }

    /**
     * Checklist usada para ajudar o candidato a completar o CV.
     *
     * @return array{percentage: int, items: array<int, array{label: string, complete: bool, anchor: string}>}
     */
    public function checklist(Candidate $candidate): array
    {
        $candidate->loadMissing(['skills', 'educations', 'experiences', 'portfolioProjects']);

        $items = [
            ['label' => 'Dados de contacto', 'complete' => filled($candidate->phone) || filled($candidate->location), 'anchor' => 'dados-principais'],
            ['label' => 'Título profissional', 'complete' => filled($candidate->headline) || filled($candidate->desired_role), 'anchor' => 'dados-principais'],
            ['label' => 'Sobre mim', 'complete' => filled($candidate->bio), 'anchor' => 'dados-principais'],
            ['label' => 'Competências técnicas', 'complete' => $candidate->skills->isNotEmpty(), 'anchor' => 'competencias'],
            ['label' => 'Formação académica', 'complete' => $candidate->educations->isNotEmpty(), 'anchor' => 'formacao'],
            ['label' => 'Experiência profissional', 'complete' => $candidate->experiences->isNotEmpty(), 'anchor' => 'experiencia'],
            ['label' => 'Portfólio', 'complete' => $candidate->portfolioProjects->isNotEmpty() || filled($candidate->portfolio_url), 'anchor' => 'portfolio'],
        ];

        $completed = count(array_filter($items, fn (array $item): bool => $item['complete']));

        return [
            'percentage' => (int) round(($completed / count($items)) * 100),
            'items' => $items,
        ];
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    private function links(Candidate $candidate): array
    {
        return collect([
            ['label' => 'Portfólio', 'url' => $candidate->portfolio_url],
            ['label' => 'GitHub', 'url' => $candidate->github_url],
            ['label' => 'LinkedIn', 'url' => $candidate->linkedin_url],
        ])
            ->map(fn (array $link): array => ['label' => $link['label'], 'url' => $this->safeUrl($link['url'])])
            ->filter(fn (array $link): bool => $link['url'] !== null)
            ->values()
            ->all();
    }

    private function safeUrl(mixed $url): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        return Str::startsWith($url, ['http://', 'https://']) ? $url : null;
    }

    private function period(mixed $start, mixed $end, bool $current): string
    {
        $from = $start?->format('m/Y');
        $to = $current ? 'Atual' : $end?->format('m/Y');

        if ($from && $to) {
            return $from.' — '.$to;
        }

        return (string) ($from ?: $to ?: '');
    }
}
