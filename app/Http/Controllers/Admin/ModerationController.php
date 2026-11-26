<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobReport;
use App\Services\ActivityLogger;
use App\Services\InAppNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function approveJob(
        Job $job,
        ActivityLogger $logger,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $before = ['moderation_status' => $job->moderation_status];

        $job->forceFill([
            'moderation_status' => 'approved',
            'moderation_notes' => null,
            'moderated_at' => now(),
            'moderated_by' => auth()->id(),
        ])->save();

        if ($job->company?->user) {
            $notifier->notify(
                $job->company->user,
                'job_approved',
                'Vaga aprovada',
                'A vaga "'.$job->title.'" foi aprovada e já está visível.',
                ['job_id' => $job->id],
            );
        }

        $logger->log('job.moderated_approved', $job, $before, ['moderation_status' => 'approved']);

        return back()->with('success', 'Vaga aprovada.');
    }

    public function rejectJob(
        Request $request,
        Job $job,
        ActivityLogger $logger,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $before = ['moderation_status' => $job->moderation_status];

        $job->forceFill([
            'moderation_status' => 'rejected',
            'moderation_notes' => $validated['notes'],
            'moderated_at' => now(),
            'moderated_by' => auth()->id(),
        ])->save();

        if ($job->company?->user) {
            $notifier->notify(
                $job->company->user,
                'job_rejected',
                'Vaga não aprovada',
                'Motivo: '.$validated['notes'],
                ['job_id' => $job->id],
            );
        }

        $logger->log('job.moderated_rejected', $job, $before, [
            'moderation_status' => 'rejected',
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'Vaga rejeitada.');
    }

    public function resolveReport(
        Request $request,
        JobReport $report,
        ActivityLogger $logger,
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', 'in:reviewed,dismissed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $before = [
            'status' => $report->status,
            'resolution_notes' => $report->resolution_notes,
        ];

        $report->update([
            'status' => $validated['status'],
            'resolution_notes' => $validated['notes'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $logger->log('job_report.resolved', $report, $before, [
            'status' => $report->status,
            'resolution_notes' => $report->resolution_notes,
        ]);

        return back()->with('success', 'Denúncia atualizada.');
    }
}
