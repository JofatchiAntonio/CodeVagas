<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidatePortfolioProject extends Model
{
    protected $fillable = [
        'candidate_id',
        'title',
        'description',
        'url',
        'repository_url',
        'technologies',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
