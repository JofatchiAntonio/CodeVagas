<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'candidate_id',
        'job_stage_id',
        'match_percentage',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'match_percentage' => 'decimal:2',
        ];
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function stage()
    {
        return $this->belongsTo(JobStage::class, 'job_stage_id');
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class)->orderBy('scheduled_at');
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('id');
    }

    public function calls(): HasMany
    {
        return $this->hasMany(Call::class)->latest();
    }

    /**
     * A outra pessoa envolvida nesta candidatura, se o utilizador fizer parte dela.
     */
    public function recipientFor(User $user): ?User
    {
        if ($user->company?->id === $this->job?->company_id) {
            return $this->candidate?->user;
        }

        if ($user->candidate?->id === $this->candidate_id) {
            return $this->job?->company?->user;
        }

        return null;
    }
}
