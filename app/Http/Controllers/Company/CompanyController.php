<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\UpdateCompanyProfileRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function edit(): View
    {
        $company = auth()->user()->company;

        abort_unless($company, 403);

        return view('company.profile.edit', compact('company'));
    }

    public function update(UpdateCompanyProfileRequest $request): RedirectResponse
    {
        $company = auth()->user()->company;
        $data = $request->safe()->except('logo');

        if ($request->hasFile('logo')) {
            $oldLogo = $company->logo_path;
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');

            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        $company->fill($data);
        $company->ensureSlug();
        $company->save();

        return redirect()->route('company.profile.edit')->with('success', 'Dados da organização atualizados.');
    }

    public function publicPage(Company $company): View
    {
        abort_unless($company->isVerified(), 404);

        $jobs = $company->jobs()
            ->visibleToCandidates()
            ->with('skills')
            ->latest()
            ->get();

        return view('company.public.show', compact('company', 'jobs'));
    }
}
