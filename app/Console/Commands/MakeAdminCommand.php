<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('codevagas:admin {email : E-mail do utilizador} {--revoke : Remove os privilégios administrativos}')]
#[Description('Concede ou remove privilégios administrativos de um utilizador existente.')]
class MakeAdminCommand extends Command
{
    public function handle(ActivityLogger $logger): int
    {
        $email = (string) $this->argument('email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Não existe nenhum utilizador com o e-mail {$email}.");

            return self::FAILURE;
        }

        $previous = ['is_admin' => (bool) $user->is_admin];
        $user->is_admin = ! $this->option('revoke');
        $user->save();

        $logger->log('user.admin_changed', $user, $previous, ['is_admin' => (bool) $user->is_admin]);

        $this->info($user->is_admin
            ? "{$user->email} agora é administrador."
            : "Privilégios administrativos removidos de {$user->email}.");

        return self::SUCCESS;
    }
}
