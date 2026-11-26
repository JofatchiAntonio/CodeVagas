<?php

namespace App\Http\Requests\Company;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user?->role === 'company'
            && $user->company !== null
            && $user->can('verified-company');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:20000'],
            'requirements' => ['required', 'string', 'max:20000'],
            'keywords' => ['nullable', 'string', 'max:2000'],
            'work_mode' => ['required', Rule::in(['remote', 'on_site', 'hybrid'])],
            'location' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'array', 'max:20'],
            'skills.*' => ['integer', Rule::exists('skills', 'id'), 'distinct'],
            'salary_min' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'max:999999999999', 'gte:salary_min'],
            'salary_currency' => ['nullable', 'string', 'size:3'],
            'experience_level' => ['nullable', Rule::in(['internship', 'junior', 'mid', 'senior', 'lead'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'skills.*.exists' => 'Uma das competências selecionadas não existe.',
            'salary_max.gte' => 'O salário máximo deve ser maior ou igual ao salário mínimo.',
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['salary_min', 'salary_max'])) {
                    return;
                }

                if ($this->filled('salary_min') && ! $this->filled('salary_max')) {
                    $validator->errors()->add('salary_max', 'Indique também o salário máximo.');
                }

                if (! $this->filled('salary_min') && $this->filled('salary_max')) {
                    $validator->errors()->add('salary_min', 'Indique também o salário mínimo.');
                }
            },
        ];
    }
}
