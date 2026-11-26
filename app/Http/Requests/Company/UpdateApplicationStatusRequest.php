<?php

namespace App\Http\Requests\Company;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('job');
        $application = $this->route('application');

        return $job instanceof Job
            && $application instanceof Application
            && $this->user()?->role === 'company'
            && $this->user()->can('manage-job', $job)
            && $application->job_id === $job->id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.in' => 'O estado selecionado é inválido.',
        ];
    }
}
