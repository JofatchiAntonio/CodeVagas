<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Gerir entrevista') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-6">
                    @if (session('success'))
                        <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
                    @endif

                    <p class="text-sm">
                        {{ $application->candidate->user->name }} · {{ $job->title }}
                    </p>

                    <form method="POST" action="{{ route('company.jobs.interviews.update', [$job, $application, $interview]) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="scheduled_at" :value="__('Data e hora')" />
                            <input id="scheduled_at" name="scheduled_at" type="datetime-local" required
                                   value="{{ old('scheduled_at', $interview->scheduled_at?->format('Y-m-d\TH:i')) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600">
                            <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="duration_minutes" :value="__('Duração (minutos)')" />
                            <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="15" max="480"
                                          class="mt-1 block w-full" :value="old('duration_minutes', $interview->duration_minutes)" required />
                            <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="meeting_url" :value="__('Link da reunião')" />
                            <x-text-input id="meeting_url" name="meeting_url" type="url" class="mt-1 block w-full" :value="old('meeting_url', $interview->meeting_url)" />
                            <x-input-error :messages="$errors->get('meeting_url')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="location" :value="__('Local')" />
                            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $interview->location)" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Estado')" />
                            <select id="status" name="status" required class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700">
                                @foreach(['scheduled' => 'Agendada', 'completed' => 'Concluída', 'cancelled' => 'Cancelada'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $interview->status) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Notas internas')" />
                            <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700">{{ old('notes', $interview->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Guardar') }}</x-primary-button>
                            <a href="{{ route('company.jobs.interviews.index', [$job, $application]) }}" class="underline text-sm">{{ __('Cancelar') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
