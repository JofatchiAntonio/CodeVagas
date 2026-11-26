<?php

namespace App\Http\Requests\Learning;

use App\Support\YouTube;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImportYoutubeCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('admin');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'url' => [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! YouTube::isSupportedUrl(is_string($value) ? $value : null)) {
                        $fail('Indique um link válido de vídeo ou playlist do YouTube.');
                    }
                },
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'level' => ['nullable', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
