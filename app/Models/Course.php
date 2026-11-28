<?php

namespace App\Models;

use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'provider',
        'level',
        'duration_hours',
        'thumbnail_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function materials()
    {
        return $this->hasMany(LearningMaterial::class)->orderBy('sort_order');
    }

    public function quizzes()
    {
        return $this->hasMany(KnowledgeQuiz::class);
    }

    public function firstVideoMaterial(): ?LearningMaterial
    {
        return $this->materials->first(
            fn (LearningMaterial $material): bool => $material->youtubeVideoId() !== null,
        );
    }

    public function learningPaths()
    {
        return $this->belongsToMany(LearningPath::class, 'learning_path_courses')
            ->withPivot('order_column');
    }

    public function youtubeThumbnailUrl(): ?string
    {
        return YouTube::thumbnailUrl(YouTube::thumbnailVideoId($this->thumbnail_path));
    }
}
