@if (Auth::check())
    @php
        $cvUser = Auth::user();
        $cvNavLinks = [];

        $cvNavAdd = function (string $label, string $route, string|array $pattern) use (&$cvNavLinks): void {
            if (! Route::has($route)) {
                return;
            }

            $cvNavLinks[] = [
                'label' => $label,
                'href' => route($route),
                'active' => request()->routeIs($pattern),
            ];
        };

        if ($cvUser->role === 'company') {
            $cvNavAdd('Painel', 'company.dashboard', 'company.dashboard');
            $cvNavAdd('Minhas vagas', 'company.jobs.index', 'company.jobs.*');
            $cvNavAdd('Candidatos', 'company.candidates.index', 'company.candidates.*');
            $cvNavAdd('Entrevistas', 'company.interviews.all', 'company.interviews.*');
            $cvNavAdd('Mensagens', 'company.messages.index', 'company.messages.*');
            $cvNavAdd('Dados da empresa', 'company.profile.edit', 'company.profile.*');
        } else {
            $cvNavAdd('Explorar vagas', 'candidate.jobs.index', 'candidate.jobs.index');
            $cvNavAdd('Minhas candidaturas', 'candidate.applications.my', 'candidate.applications.my');
            $cvNavAdd('Formação', 'learning.index', 'learning.*');
            $cvNavAdd('Mensagens', 'candidate.messages.index', 'candidate.messages.*');
            $cvNavAdd('Notificações', 'candidate.notifications.index', 'candidate.notifications.*');
            $cvNavAdd('Vagas favoritas', 'candidate.favorites.index', 'candidate.favorites.*');
            $cvNavAdd('Recomendações', 'candidate.recommendations.index', 'candidate.recommendations.*');
            $cvNavAdd('Perfil profissional', 'candidate.profile.edit', 'candidate.profile.*');
            $cvNavAdd('Criar o meu CV', 'candidate.cv.show', 'candidate.cv.*');
        }

        $cvNavAdd('Conta e segurança', 'profile.edit', 'profile.*');

        if ($cvUser->is_admin) {
            $cvNavAdd('Administração', 'admin.index', 'admin.*');
        }
    @endphp

    <x-cv-navbar
        :links="$cvNavLinks"
        logo-href="{{ route('dashboard') }}"
        :cta-href="route('dashboard')"
        cta-label="Minha conta"
        :show-logout="true"
        :user="$cvUser"
    />
@endif
