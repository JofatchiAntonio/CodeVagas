<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Url;

class UpdateCandidateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'candidate' && $this->user()->candidate !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:255'],
            'portfolio_url' => ['nullable', (new Url)->protocols(['http', 'https']), 'max:255'],
            'github_url' => ['nullable', (new Url)->protocols(['http', 'https']), 'max:255'],
            'linkedin_url' => ['nullable', (new Url)->protocols(['http', 'https']), 'max:255'],
            'desired_role' => ['nullable', 'string', 'max:255'],
            'expected_salary' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'available_for_internship' => ['sometimes', 'boolean'],
            'skills' => ['nullable', 'array', 'max:20'],
            'skills.*' => ['integer', Rule::exists('skills', 'id'), 'distinct'],
        ];
    }
}
