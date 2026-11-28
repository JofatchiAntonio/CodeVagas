<x-app-layout>
    <x-slot name="header">
        <a class="cv-link text-sm" href="{{ route('company.jobs.interviews.index', [$job, $application]) }}">&larr; Entrevistas</a>
        <p class="cv-eyebrow mt-3">Agenda de recrutamento</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Gerir entrevista</h1>
        <p class="mt-2 break-words text-sm text-ink-muted">
            {{ $application->candidate->user->name }} · {{ $job->title }}
        </p>
    </x-slot>

    <div class="cv-container pt-10">
        <div class="mx-auto max-w-3xl space-y-6">
            @if (session('success'))
                <div role="status" class="cv-badge cv-badge-success px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('company.jobs.interviews.update', [$job, $application, $interview]) }}" class="cv-card space-y-6 p-6 sm:p-8">
                @csrf
                @method('PATCH')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="min-w-0">
                        <x-input-label for="scheduled_at" :value="__('Data e hora')" />
                        <input id="scheduled_at" name="scheduled_at" type="datetime-local" required
                               value="{{ old('scheduled_at', $interview->scheduled_at?->format('Y-m-d\TH:i')) }}" class="cv-input">
                        <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
                    </div>
                    <div class="min-w-0">
                        <x-input-label for="duration_minutes" :value="__('Duração (minutos)')" />
                        <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="15" max="480"
                                      :value="old('duration_minutes', $interview->duration_minutes)" required />
                        <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
                    </div>
                    <div class="min-w-0">
                        <x-input-label for="meeting_url" :value="__('Link da reunião')" />
                        <x-text-input id="meeting_url" name="meeting_url" type="url" :value="old('meeting_url', $interview->meeting_url)" />
                        <x-input-error :messages="$errors->get('meeting_url')" class="mt-2" />
                    </div>
                    <div class="min-w-0">
                        <x-input-label for="location" :value="__('Local')" />
                        <x-text-input id="location" name="location" type="text" :value="old('location', $interview->location)" />
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="status" :value="__('Estado')" />
                    <select id="status" name="status" required class="cv-input">
                        @foreach (['scheduled' => 'Agendada', 'completed' => 'Concluída', 'cancelled' => 'Cancelada'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $interview->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notas internas')" />
                    <textarea id="notes" name="notes" rows="4" class="cv-input">{{ old('notes', $interview->notes) }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex flex-wrap items-center gap-4 border-t border-line/10 pt-5">
                    <x-primary-button>{{ __('Guardar') }}</x-primary-button>
                    <a href="{{ route('company.jobs.interviews.index', [$job, $application]) }}" class="cv-link text-sm">{{ __('Cancelar') }}</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
