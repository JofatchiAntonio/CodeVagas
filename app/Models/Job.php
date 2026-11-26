<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $table = 'jobs_listings';

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'requirements',
        'keywords',
        'work_mode',
        'location',
        'status',
        'salary_min',
        'salary_max',
        'salary_currency',
        'experience_level',
        'moderation_status',
        'moderation_notes',
    ];

    protected function casts(): array
    {
        return [
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'moderated_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // Relação N para N com Skills (Requisitos/Tags da Vaga)
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_skills');
    }

    public function stages()
    {
        return $this->hasMany(JobStage::class)->orderBy('order_column');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }

    public function reports()
    {
        return $this->hasMany(JobReport::class);
    }

    public function moderator()
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    #[Scope]
    protected function visibleToCandidates(Builder $query): Builder
    {
        return $query
            ->where('status', 'open')
            ->where('moderation_status', 'approved')
            ->whereHas('company', fn (Builder $companyQuery): Builder => $companyQuery
                ->where('verification_status', 'verified'));
    }

    #[Scope]
    protected function pendingModeration(Builder $query): Builder
    {
        return $query->where('moderation_status', 'pending');
    }

    /**
     * Calcula a compatibilidade entre o currículo do candidato e as
     * palavras-chave (e competências) definidas pela empresa na vaga.
     */
    public function calculateMatchPercentage(Candidate $candidate): float
    {
        return $this->explainMatch($candidate)['score'];
    }

    /**
     * Devolve uma explicação transparente da compatibilidade. Nunca toma
     * decisões sobre contratação: apenas descreve critérios relacionados
     * com a vaga e o que foi encontrado no perfil do candidato.
     *
     * @return array{score: float, criteria_count: int, matched: array<int, string>, missing: array<int, string>, message: string}
     */
    public function explainMatch(Candidate $candidate): array
    {
        $candidate->loadMissing('skills');
        $this->loadMissing('skills');
        $terms = $this->matchTerms();

        if ($terms === []) {
            return [
                'score' => 0.0,
                'criteria_count' => 0,
                'matched' => [],
                'missing' => [],
                'message' => 'Sem critérios definidos para esta vaga.',
            ];
        }

        // Apenas competências declaradas são usadas: texto livre do CV pode
        // conter atributos protegidos (ver config/trust.php).
        $candidateSkills = $candidate->skills
            ->map(fn (Skill $skill): string => $this->normalize($skill->name))
            ->filter()
            ->values()
            ->all();

        $matched = [];
        $missing = [];

        foreach ($terms as $term) {
            $needle = $this->normalize($term);
            $found = $needle !== '' && in_array($needle, $candidateSkills, true);

            if ($found) {
                $matched[] = $term;
            } else {
                $missing[] = $term;
            }
        }

        return [
            'score' => round((count($matched) / count($terms)) * 100, 2),
            'criteria_count' => count($terms),
            'matched' => $matched,
            'missing' => $missing,
            'message' => count($matched).' de '.count($terms).' critérios da vaga encontrados no perfil.',
        ];
    }

    /**
     * Termos de comparação da vaga: palavras-chave + nomes das competências.
     *
     * @return array<int, string>
     */
    public function matchTerms(): array
    {
        $terms = $this->keywordList();

        foreach ($this->skills as $skill) {
            $terms[] = $skill->name;
        }

        return $this->uniqueTerms($terms);
    }

    /**
     * Palavras-chave livres enviadas pela empresa (separadas por vírgula,
     * ponto e vírgula ou linha nova).
     *
     * @return array<int, string>
     */
    public function keywordList(): array
    {
        $raw = preg_split('/[,;\n\r]+/', (string) $this->keywords) ?: [];

        return $this->uniqueTerms($raw);
    }

    /**
     * @param  array<int, string>  $terms
     * @return array<int, string>
     */
    private function uniqueTerms(array $terms): array
    {
        $unique = [];
        $seen = [];

        foreach ($terms as $term) {
            $term = trim((string) $term);

            if ($term === '') {
                continue;
            }

            $key = $this->normalize($term);

            if ($key === '' || isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $unique[] = $term;
        }

        return $unique;
    }

    /**
     * Normaliza o texto para comparação: minúsculas, sem acentos e com
     * espaços colapsados.
     */
    private function normalize(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');

        $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);

        if ($transliterated !== false) {
            $text = $transliterated;
        }

        $text = preg_replace('/\s+/', ' ', $text) ?? $text;

        return trim($text);
    }
}
