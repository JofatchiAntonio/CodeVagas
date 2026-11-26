<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'user_id',
        'score',
        'passed',
        'answers',
    ];

    protected function casts(): array
    {
        return [
            'passed' => 'boolean',
            'answers' => 'array',
        ];
    }

    public function quiz()
    {
        return $this->belongsTo(KnowledgeQuiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
