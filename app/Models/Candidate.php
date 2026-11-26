<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'headline',
        'bio',
        'phone',
        'location',
        'portfolio_url',
        'github_url',
        'linkedin_url',
        'desired_role',
        'expected_salary',
        'available_for_internship',
        'resume_path',
        'resume_text',
    ];

    protected function casts(): array
    {
        return [
            'expected_salary' => 'decimal:2',
            'available_for_internship' => 'boolean',
            'cv_uploaded_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relação N para N com Skills (Habilidades do Candidato)
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'candidate_skills');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function educations()
    {
        return $this->hasMany(CandidateEducation::class)->orderByDesc('end_date');
    }

    public function experiences()
    {
        return $this->hasMany(CandidateExperience::class)->orderByDesc('end_date');
    }

    public function portfolioProjects()
    {
        return $this->hasMany(CandidatePortfolioProject::class)->orderByDesc('is_featured');
    }

    public function favoriteJobs()
    {
        return $this->belongsToMany(Job::class, 'favorite_jobs')->withTimestamps();
    }

    public function hasResume(): bool
    {
        return filled($this->resume_path);
    }
}
