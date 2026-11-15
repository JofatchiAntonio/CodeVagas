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
        'resume_path',
        'resume_text',
    ];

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
}
