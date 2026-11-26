<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobReport;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $pendingCompanies = Company::where('verification_status', 'pending')
            ->with('user')
            ->latest()
            ->get()
            ->map(function (Company $company): Company {
                $documents = $company->verification_documents ?: [];
                $urls = [];

                foreach (array_keys($documents) as $index) {
                    $urls[$index] = URL::temporarySignedRoute(
                        'admin.companies.document',
                        now()->addMinutes(config('trust.cv_ttl_minutes', 10)),
                        ['company' => $company->id, 'index' => $index],
                    );
                }

                $company->setAttribute('document_urls', $urls);

                return $company;
            });

        return view('admin.index', [
            'pendingCompanies' => $pendingCompanies,
            'pendingJobs' => Job::pendingModeration()
                ->with('company')
                ->latest()
                ->get(),
            'pendingReports' => JobReport::where('status', 'pending')
                ->with('job')
                ->latest()
                ->get(),
            'auditLogs' => AuditLog::with('user')->latest()->limit(20)->get(),
        ]);
    }
}
