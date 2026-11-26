<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Services\ActivityLogger;
use App\Services\InAppNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerificationController extends Controller
{
    public function approve(
        Request $request,
        Company $company,
        ActivityLogger $logger,
        InAppNotifier $notifier,
    ): RedirectResponse {
        if (! empty($company->verification_documents)) {
            $request->validate(
                ['documents_reviewed' => ['accepted']],
                ['documents_reviewed.accepted' => 'Confirme que analisou os documentos antes de aprovar.'],
            );
        }

        $before = [
            'verification_status' => $company->verification_status,
            'verified_at' => $company->verified_at?->toIso8601String(),
        ];

        $company->forceFill([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verification_notes' => null,
        ]);
        $company->ensureSlug();
        $company->save();

        if ($company->user) {
            $notifier->notify(
                $company->user,
                'company_verified',
                'Empresa verificada',
                'A empresa "'.$company->company_name.'" foi verificada e já pode publicar vagas visíveis a candidatos.',
                ['company_id' => $company->id],
            );
        }

        $logger->log('company.verified', $company, $before, [
            'verification_status' => 'verified',
            'verified_at' => $company->verified_at?->toIso8601String(),
            'documents_reviewed' => array_keys($company->verification_documents ?: []),
        ]);

        return back()->with('success', 'Empresa verificada.');
    }

    public function document(
        Company $company,
        int $index,
        ActivityLogger $logger,
    ): StreamedResponse {
        $documents = $company->verification_documents ?: [];

        abort_unless(isset($documents[$index]) && is_string($documents[$index]), 404);

        $path = $documents[$index];
        abort_unless(Storage::disk('verification')->exists($path), 404);

        $logger->log('company.verification_document_viewed', $company, [], ['index' => $index]);

        return Storage::disk('verification')->download($path, 'documento-'.($index + 1).'.'.pathinfo($path, PATHINFO_EXTENSION), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function reject(
        Request $request,
        Company $company,
        ActivityLogger $logger,
        InAppNotifier $notifier,
    ): RedirectResponse {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $before = ['verification_status' => $company->verification_status];

        $company->forceFill([
            'verification_status' => 'rejected',
            'verification_notes' => $validated['notes'],
            'verified_at' => null,
        ])->save();

        if ($company->user) {
            $notifier->notify(
                $company->user,
                'company_verification_rejected',
                'Pedido de verificação não aprovado',
                'Motivo: '.$validated['notes'],
                ['company_id' => $company->id],
            );
        }

        $logger->log('company.verification_rejected', $company, $before, [
            'verification_status' => 'rejected',
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'Pedido de verificação rejeitado.');
    }
}
