<?php

namespace App\Http\Requests\Candidate;

use App\Models\CandidateExperience;
use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $experience = $this->route('experience');

        if (! $experience instanceof CandidateExperience) {
            return true;
        }

        return $this->user()?->candidate?->id === $experience->candidate_id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
