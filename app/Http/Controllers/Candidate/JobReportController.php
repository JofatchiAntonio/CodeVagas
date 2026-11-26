<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreJobReportRequest;
use App\Models\Job;
use App\Models\User;
use App\Services\InAppNotifier;
use Illuminate\Http\RedirectResponse;

class JobReportController extends Controller
{
    public function store(
        StoreJobReportRequest $request,
        Job $job,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $visibleJob = Job::visibleToCandidates()->findOrFail($job->id);

        $report = $visibleJob->reports()->create([
            'reporter_id' => auth()->id(),
            'reason' => $request->validated('reason'),
            'details' => $request->validated('details'),
            'status' => 'pending',
        ]);

        foreach (User::where('is_admin', true)->get() as $admin) {
            $notifier->notify(
                $admin,
                'job_reported',
                'Nova denúncia de vaga',
                'A vaga "'.$visibleJob->title.'" foi denunciada.',
                ['report_id' => $report->id, 'job_id' => $visibleJob->id],
            );
        }

        return back()->with('success', 'Denúncia enviada. Obrigado por ajudar a manter a plataforma segura.');
    }
}
