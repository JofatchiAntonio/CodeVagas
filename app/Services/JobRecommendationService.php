<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Job;
use Illuminate\Support\Collection;

class JobRecommendationService
{
    /**
     * Sugestões explicáveis de vagas. A pontuação apenas descreve a
     * sobreposição entre critérios da vaga e o perfil do candidato; nunca
     * aprova, rejeita ou ordena pessoas para contratação.
     *
     * @return Collection<int, array{job: Job, match: array<string, mixed>}>
     */
    public function forCandidate(Candidate $candidate, int $limit = 10): Collection
    {
        return Job::visibleToCandidates()
            ->with('company', 'skills')
            ->get()
            ->map(fn (Job $job): array => [
                'job' => $job,
                'match' => $job->explainMatch($candidate),
            ])
            ->filter(fn (array $item): bool => $item['match']['criteria_count'] > 0)
            ->sortByDesc(fn (array $item): float => (float) $item['match']['score'])
            ->take($limit)
            ->values();
    }
}
