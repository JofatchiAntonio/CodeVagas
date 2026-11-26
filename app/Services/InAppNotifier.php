<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class InAppNotifier
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function notify(
        User $user,
        string $type,
        string $title,
        string $body,
        array $data = [],
    ): Notification {
        return $user->appNotifications()->create([
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);
    }
}
