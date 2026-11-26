<?php

namespace App\Models;

use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;

class LearningMaterial extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'type',
        'url',
        'path',
        'description',
        'sort_order',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function isDownloadable(): bool
    {
        return $this->path !== null;
    }

    public function youtubeVideoId(): ?string
    {
        return $this->type === 'video' ? YouTube::videoId($this->url) : null;
    }
}
