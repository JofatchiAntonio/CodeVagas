<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteJob extends Model
{
    protected $fillable = [
        'candidate_id',
        'job_id',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
