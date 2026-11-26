<?php

namespace App\Http\Requests\Company;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Url;

class StoreInterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        $application = $this->route('application');
        $job = $this->route('job');

        return $application instanceof Application
            && $job instanceof Job
            && $application->job_id === $job->id
            && $this->user()?->role === 'company'
            && $this->user()->company?->id === $job->company_id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'scheduled_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'location' => ['nullable', 'string', 'max:255'],
            'meeting_url' => ['nullable', (new Url)->protocols(['http', 'https']), 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', Rule::in(['scheduled', 'completed', 'cancelled'])],
        ];
    }
}
