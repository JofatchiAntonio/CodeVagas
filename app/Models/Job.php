<?php

namespace App\Models;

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
    ];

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

    // Calcula a compatibilidade entre o currículo do candidato e as
    // palavras-chave (e competências) definidas pela empresa na vaga.
    public function calculateMatchPercentage(Candidate $candidate): float
    {
        $terms = $this->matchTerms();

        // Sem termos de referência, a vaga é considerada 100% compatível.
        if (empty($terms)) {
            return 100.00;
        }

        $resumeText = $this->normalize((string) $candidate->resume_text);

        // Se ainda não foi possível extrair o texto do currículo,
        // recorre às competências assinaladas no perfil do candidato.
        if ($resumeText === '') {
            return $this->matchByCandidateSkills($candidate, $terms);
        }

        $matched = 0;

        foreach ($terms as $term) {
            $needle = $this->normalize($term);

            if ($needle !== '' && str_contains($resumeText, $needle)) {
                $matched++;
            }
        }

        return round(($matched / count($terms)) * 100, 2);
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
     * @param  array<int, string>  $terms
     */
    private function matchByCandidateSkills(Candidate $candidate, array $terms): float
    {
        $normalizedTerms = array_map(fn (string $term): string => $this->normalize($term), $terms);

        $matched = 0;

        foreach ($candidate->skills as $skill) {
            $normalizedSkill = $this->normalize($skill->name);

            if ($normalizedSkill !== '' && in_array($normalizedSkill, $normalizedTerms, true)) {
                $matched++;
            }
        }

        return round(($matched / count($terms)) * 100, 2);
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
