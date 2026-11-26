<?php

namespace App\Http\Requests\Candidate;

use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('job');

        if (! $job instanceof Job) {
            return false;
        }

        return $job->status === 'open'
            && $job->moderation_status === 'approved'
            && $job->company?->isVerified() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'resume' => [
                'nullable',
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
