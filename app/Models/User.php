<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'company' ou 'candidate'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'blocked_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    // Relacionamento com Empresa (se for company)
    public function company()
    {
        return $this->hasOne(Company::class);
    }

    // Relacionamento com Candidato (se for candidate)
    public function candidate()
    {
        return $this->hasOne(Candidate::class);
    }

    public function appNotifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    public function unreadAppNotifications()
    {
        return $this->hasMany(Notification::class)->whereNull('read_at')->latest();
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
