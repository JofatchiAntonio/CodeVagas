<nav x-data="{ open: false }" class="sticky top-0 z-30 border-b border-line bg-paper/90 backdrop-blur">
    <div class="cv-container">
        <div class="flex h-[72px] items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-3">
                    <x-application-logo class="h-9 w-9 text-accent" />
                    <span class="font-display text-xl font-semibold tracking-tight text-ink">{{ config('app.name', 'CodeVagas') }}</span>
                </a>
                <div class="hidden items-center gap-7 sm:flex">
                    @if (Auth::user()->role === 'company')
                        <x-nav-link :href="route('company.jobs.index')" :active="request()->routeIs('company.jobs.index')">
                            Minhas vagas
                        </x-nav-link>
                        <x-nav-link :href="route('company.jobs.create')" :active="request()->routeIs('company.jobs.create')">
                            Publicar vaga
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('candidate.jobs.index')" :active="request()->routeIs('candidate.jobs.index')">
                            Explorar vagas
                        </x-nav-link>
                        <x-nav-link :href="route('candidate.applications.my')" :active="request()->routeIs('candidate.applications.my')">
                            Minhas candidaturas
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-4 sm:flex">
                <span class="hidden text-sm text-ink-muted md:block">Olá, <span class="font-semibold text-ink">{{ Auth::user()->name }}</span></span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex h-10 w-10 items-center justify-center rounded-md border border-line bg-surface font-display text-base font-semibold text-ink transition hover:border-ink/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent" aria-label="Abrir menu da conta">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        @if (Route::has('profile.edit'))
                            <x-dropdown-link :href="route('profile.edit')">Meu perfil</x-dropdown-link>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Sair da conta
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md border border-line p-2 text-ink transition hover:border-ink/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent sm:hidden" aria-label="Abrir menu">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-cloak x-show="open" x-transition class="border-t border-line bg-paper px-5 pb-4 pt-3 sm:hidden">
        <div class="space-y-1">
            @if (Auth::user()->role === 'company')
                <x-responsive-nav-link :href="route('company.jobs.index')" :active="request()->routeIs('company.jobs.index')">Minhas vagas</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('company.jobs.create')" :active="request()->routeIs('company.jobs.create')">Publicar vaga</x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('candidate.jobs.index')" :active="request()->routeIs('candidate.jobs.index')">Explorar vagas</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('candidate.applications.my')" :active="request()->routeIs('candidate.applications.my')">Minhas candidaturas</x-responsive-nav-link>
            @endif
            @if (Route::has('profile.edit'))
                <x-responsive-nav-link :href="route('profile.edit')">Meu perfil</x-responsive-nav-link>
            @endif
        </div>
        <div class="mt-3 border-t border-line pt-3">
            <p class="px-3 text-sm font-semibold text-ink">{{ Auth::user()->name }}</p>
            <p class="px-3 text-sm text-ink-muted">{{ Auth::user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                    Sair da conta
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
