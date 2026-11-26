<?php

use App\Models\Call;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

// Canal privado usado para avisar um utilizador de uma chamada recebida.
Broadcast::channel('user.{id}', function (User $user, int $id): bool {
    return $user->id === $id;
});

// Canal partilhado pela sala de chamada. Também serve de canal de presença,
// por isso o retorno deve conter os dados do participante.
Broadcast::channel('call.{call}', function (User $user, Call $call): array|false {
    return $call->isParticipant($user)
        ? ['id' => $user->id, 'name' => $user->name]
        : false;
});
