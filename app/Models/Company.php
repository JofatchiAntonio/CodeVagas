<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'description',
        'website',
        'logo_path',
        'sector',
        'company_size',
        'headquarters',
        'tagline',
        'founded_year',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'founded_year' => 'integer',
            'verified_at' => 'datetime',
            'verification_documents' => 'array',
        ];
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function ensureSlug(): void
    {
        if ($this->slug) {
            return;
        }

        $base = Str::slug($this->company_name ?: 'empresa') ?: 'empresa';
        $slug = $base;
        $suffix = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        $this->slug = $slug;
    }
}
