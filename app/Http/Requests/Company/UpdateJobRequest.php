<?php

namespace App\Http\Requests\Company;

use App\Models\Job;
use Illuminate\Validation\Rule;

class UpdateJobRequest extends StoreJobRequest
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
        return array_merge(parent::rules(), [
            'status' => ['required', Rule::in(['open', 'closed'])],
        ]);
    }
}
