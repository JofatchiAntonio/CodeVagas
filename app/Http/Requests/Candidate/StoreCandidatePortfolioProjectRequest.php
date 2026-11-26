<?php

namespace App\Http\Requests\Candidate;

use App\Models\CandidatePortfolioProject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Url;

class StoreCandidatePortfolioProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $project = $this->route('project');

        if (! $project instanceof CandidatePortfolioProject) {
            return true;
        }

        return $this->user()?->candidate?->id === $project->candidate_id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'url' => ['nullable', (new Url)->protocols(['http', 'https']), 'max:255'],
            'repository_url' => ['nullable', (new Url)->protocols(['http', 'https']), 'max:255'],
            'technologies' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
        ];
    }
}
