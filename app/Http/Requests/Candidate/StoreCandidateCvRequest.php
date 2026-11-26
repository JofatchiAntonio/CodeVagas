<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateCvRequest extends FormRequest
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
            'resume' => [
                'required',
                'file',
                'mimes:pdf,docx',
                'extensions:pdf,docx',
                'max:2048',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'resume.mimes' => 'O currículo deve ser um ficheiro PDF ou DOCX.',
            'resume.max' => 'O currículo não pode exceder 2 MB.',
        ];
    }
}
