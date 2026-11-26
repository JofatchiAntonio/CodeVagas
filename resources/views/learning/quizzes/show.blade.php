<x-app-layout>
    <x-slot name="header">
        <a class="text-sm font-semibold text-accent hover:underline" href="{{ route('learning.courses.show', $quiz->course) }}">&larr; {{ $quiz->course->title }}</a>
        <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">{{ $quiz->title }}</h2>
    </x-slot>

    @php
        $result = session('quizResult');
        $lastAnswers = $result ? null : $previousAttempt?->answers;
    @endphp

    <div class="cv-container pt-10 space-y-6">
        @if($quiz->description)
            <p class="text-sm leading-7 text-ink-muted">{{ $quiz->description }}</p>
        @endif
        <p class="text-xs text-ink-muted">Nota mínima para aprovação: {{ $quiz->passing_score }}%</p>

        @if($result)
            <div role="status" class="cv-card p-5">
                <p class="font-semibold {{ $result['passed'] ? 'text-green-700' : 'text-red-700' }}">
                    {{ $result['passed'] ? 'Aprovado' : 'Não aprovado' }} · {{ $result['score'] }}%
                </p>
                <p class="mt-1 text-sm text-ink-muted">{{ $result['correct'] }} de {{ $result['total'] }} respostas corretas.</p>
            </div>
        @elseif($previousAttempt)
            <div class="cv-card p-5 text-sm text-ink-muted">
                Última tentativa: <strong>{{ $previousAttempt->score }}%</strong> ·
                {{ $previousAttempt->passed ? 'Aprovado' : 'Não aprovado' }}
            </div>
        @endif

        @if($quiz->questions->isEmpty())
            <div class="cv-card border-dashed p-8 text-center text-sm text-ink-muted">Este questionário ainda não tem perguntas.</div>
        @else
            <form method="POST" action="{{ route('learning.quizzes.submit', $quiz) }}" class="space-y-5">
                @csrf
                @foreach($quiz->questions as $index => $question)
                    @php
                        $selected = $lastAnswers[$question->id] ?? null;
                        $wasCorrect = $result && is_numeric($selected) && (int) $selected === $question->correct_option_index;
                    @endphp
                    <fieldset class="cv-card p-6">
                        <legend class="font-semibold text-ink">{{ $index + 1 }}. {{ $question->question }}</legend>
                        <div class="mt-4 space-y-2">
                            @foreach(($question->options ?? []) as $optionIndex => $option)
                                <label class="flex items-start gap-3 rounded-md border border-line p-3 text-sm">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $optionIndex }}"
                                           @checked((string) $selected === (string) $optionIndex)>
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                        @if($result)
                            <p class="mt-3 text-xs {{ $wasCorrect ? 'text-green-700' : 'text-red-700' }}">
                                {{ $wasCorrect ? 'Resposta correta.' : 'Resposta incorreta.' }}
                                @if($question->explanation) {{ $question->explanation }} @endif
                            </p>
                        @endif
                    </fieldset>
                @endforeach

                <x-primary-button>Submeter respostas</x-primary-button>
            </form>
        @endif
    </div>
</x-app-layout>
