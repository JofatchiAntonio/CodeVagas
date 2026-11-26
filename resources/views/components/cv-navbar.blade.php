@props([
    'links' => [],
    'logoHref' => '/',
    'ctaHref' => '#',
    'ctaLabel' => 'Começar',
    'showLogout' => false,
    'user' => null,
])

@php($cvNavDense = count($links) > 8)

<div
    x-data="{ open: false }"
    x-init="$watch('open', value => document.body.classList.toggle('cv-menu-open', value))"
    @keydown.escape.window="open = false"
    {{ $attributes->merge(['class' => 'cv-lb-root']) }}
>
    <header aria-label="Navegação principal" class="cv-lb-header">
        <a href="{{ $logoHref }}" class="cv-lb-logo inline-flex items-center gap-2" aria-label="{{ config('app.name', 'CodeVagas') }} - início">
            <x-application-logo class="h-9 w-9 shrink-0 text-accent" />
            <span class="font-sans text-[22px] font-extrabold leading-none tracking-[-0.04em] text-ink">
                Code<span class="text-accent-strong">Vagas</span>
            </span>
        </a>

        <button
            @click="open = !open"
            class="cv-lb-trigger"
            :class="open ? 'is-open' : ''"
            :aria-expanded="open ? 'true' : 'false'"
            :aria-label="open ? 'Fechar menu' : 'Abrir menu'"
        >
            <span class="cv-lb-trigger__label" :class="open ? 'is-hidden' : ''">Menu</span>
            <span class="cv-lb-trigger__label" :class="open ? '' : 'is-hidden'">Fechar</span>
            <span class="cv-lb-trigger__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                    <path d="M4 8h16M4 16h16" />
                </svg>
            </span>
        </button>

        <a href="{{ $ctaHref }}" class="cv-lb-cta">
            <span>{{ $ctaLabel }}</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
        </a>
    </header>

    <section class="cv-lb-menu" :class="open ? 'is-open' : ''" :aria-hidden="open ? 'false' : 'true'">
        <div class="cv-lb-menu__panel" aria-hidden="true">
            <span class="cv-lb-menu__panel-art"></span>
        </div>

        <div class="cv-lb-menu__grid @if ($cvNavDense) cv-lb-menu__grid--dense @endif">
            <div class="cv-lb-menu__col">
                <p class="cv-lb-menu__kicker">O que você procura?</p>
                <ul>
                    @foreach ($links as $index => $link)
                        <li style="--i: {{ $index }}">
                            <a
                                href="{{ $link['href'] }}"
                                @click="open = false"
                                class="@if ($link['active'] ?? false) is-active @endif"
                                @if ($link['active'] ?? false) aria-current="page" @endif
                            >
                                <span class="cv-lb-menu__index">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="cv-lb-menu__route">{{ $link['label'] }}</span>
                            </a>
                        </li>
                    @endforeach

                    @if ($showLogout && Route::has('logout'))
                        <li style="--i: {{ count($links) }}">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="cv-lb-menu__logout" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <span class="cv-lb-menu__index">{{ str_pad((string) (count($links) + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="cv-lb-menu__route">Sair da conta</span>
                                </a>
                            </form>
                        </li>
                    @endif
                </ul>

                @if ($user)
                    <p class="cv-lb-menu__user">
                        <span class="font-semibold text-ink">{{ $user->name }}</span>
                        <span>{{ $user->email }}</span>
                    </p>
                @endif
            </div>
        </div>
    </section>
</div>
