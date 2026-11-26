<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KnowledgeQuiz extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'passing_score',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class, 'quiz_id')->orderBy('sort_order');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class, 'quiz_id');
    }
}
