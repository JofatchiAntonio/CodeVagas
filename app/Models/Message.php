<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'application_id',
        'sender_id',
        'body',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mensagens ainda não lidas pelo utilizador indicado.
     */
    public function scopeUnreadFor(Builder $query, int $userId): Builder
    {
        return $query->whereNull('read_at')->where('sender_id', '!=', $userId);
    }
}
