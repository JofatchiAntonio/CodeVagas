<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Course;
use App\Models\Job;
use App\Models\Skill;
use Illuminate\Support\Collection;

class SkillRecommendationService
{
    /**
     * Competências mais pedidas pelas vagas visíveis que ainda não estão
     * no perfil do candidato, com cursos relacionados quando existam.
     *
     * @return Collection<int, array{name: string, demand: int, courses: Collection<int, Course>}>
     */
    public function forCandidate(Candidate $candidate, int $limit = 6): Collection
    {
        $candidate->loadMissing('skills');

        $known = $candidate->skills
            ->pluck('name')
            ->map(fn (string $name): string => mb_strtolower(trim($name), 'UTF-8'))
            ->filter()
            ->all();

        $demand = [];

        Job::visibleToCandidates()->with('skills')->each(function (Job $job) use (&$demand, $known): void {
            $terms = collect($job->matchTerms())
                ->merge($job->skills->pluck('name'))
                ->map(fn ($term): string => mb_strtolower(trim((string) $term), 'UTF-8'))
                ->filter()
                ->unique();

            foreach ($terms as $key) {
                if (in_array($key, $known, true)) {
                    continue;
                }

                $demand[$key] = ($demand[$key] ?? 0) + 1;
            }
        });

        return collect($demand)
            ->sortDesc()
            ->take($limit)
            ->map(fn (int $count, string $key): array => [
                'name' => $key,
                'demand' => $count,
                'courses' => Course::query()
                    ->where('is_published', true)
                    ->where(fn ($query) => $query
                        ->where('title', 'like', '%'.$key.'%')
                        ->orWhere('description', 'like', '%'.$key.'%'))
                    ->limit(2)
                    ->get(),
            ])
            ->values();
    }

    /**
     * @return Collection<int, Skill>
     */
    public function popularSkills(int $limit = 12): Collection
    {
        return Skill::query()
            ->withCount('jobs')
            ->orderByDesc('jobs_count')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }
}
