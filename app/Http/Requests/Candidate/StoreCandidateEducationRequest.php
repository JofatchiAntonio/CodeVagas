<?php

namespace App\Http\Requests\Candidate;

use App\Models\CandidateEducation;
use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateEducationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $education = $this->route('education');

        if (! $education instanceof CandidateEducation) {
            return true;
        }

        return $this->user()?->candidate?->id === $education->candidate_id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'institution' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:255'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
