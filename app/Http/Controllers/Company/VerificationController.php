<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\StoreVerificationRequest;
use App\Models\User;
use App\Services\InAppNotifier;
use Illuminate\Http\RedirectResponse;

class VerificationController extends Controller
{
    public function store(StoreVerificationRequest $request, InAppNotifier $notifier): RedirectResponse
    {
        $company = auth()->user()->company;
        $documents = [];

        foreach ($request->file('documents', []) as $file) {
            $documents[] = $file->store('documents', 'verification');
        }

        $company->forceFill([
            'verification_status' => 'pending',
            'verification_notes' => $request->validated('notes'),
            'verification_documents' => $documents,
        ])->save();

        foreach (User::where('is_admin', true)->get() as $admin) {
            $notifier->notify(
                $admin,
                'company_verification_requested',
                'Pedido de verificação de empresa',
                'A empresa "'.$company->company_name.'" pediu verificação.',
                ['company_id' => $company->id],
            );
        }

        return back()->with('success', 'Pedido de verificação enviado para análise.');
    }
}
