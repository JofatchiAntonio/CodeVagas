<?php

namespace App\Http\Requests\Company;

use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;

class CloseJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        $job = $this->route('job');

        return $job instanceof Job
            && $this->user()?->role === 'company'
            && $this->user()->can('manage-job', $job);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
