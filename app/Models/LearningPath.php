<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningPath extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'learning_path_courses')
            ->withPivot('order_column')
            ->orderBy('order_column');
    }
}
