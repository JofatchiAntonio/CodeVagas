<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Application;
use App\Models\Message;
use App\Services\InAppNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function __construct(private InAppNotifier $notifier) {}

    public function index(): View
    {
        $user = auth()->user();

        $query = Application::query()->with([
            'candidate.user',
            'job.company',
            'messages',
        ]);

        if ($user->role === 'company') {
            $query->whereHas('job', fn ($jobs) => $jobs->where('company_id', $user->company?->id));
        } else {
            $query->where('candidate_id', $user->candidate?->id);
        }

        $applications = $query->latest()->get();

        $unread = Message::query()
            ->whereIn('application_id', $applications->pluck('id'))
            ->unreadFor($user->id)
            ->count();

        return view('messages.index', compact('applications', 'unread'));
    }

    public function show(Application $application): View
    {
        Gate::authorize('view-application', $application);

        $application->load(['candidate.user', 'job.company', 'messages.sender']);

        Message::where('application_id', $application->id)
            ->unreadFor(auth()->id())
            ->update(['read_at' => now()]);

        $application->load('messages.sender');

        return view('messages.show', compact('application'));
    }

    public function store(StoreMessageRequest $request, Application $application): RedirectResponse
    {
        $application->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $request->validated('body'),
        ]);

        $recipient = $application->recipientFor(auth()->user());

        if ($recipient) {
            $this->notifier->notify(
                $recipient,
                'message_received',
                'Nova mensagem sobre a sua candidatura',
                'Recebeu uma mensagem sobre a candidatura à vaga "'.$application->job->title.'".',
                [
                    'application_id' => $application->id,
                    'job_id' => $application->job_id,
                ],
            );
        }

        return redirect()->route($this->routeName('show'), $application)
            ->with('success', 'Mensagem enviada.');
    }

    private function routeName(string $action): string
    {
        return auth()->user()->role === 'company'
            ? 'company.messages.'.$action
            : 'candidate.messages.'.$action;
    }
}
