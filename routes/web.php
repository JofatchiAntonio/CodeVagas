<?php

use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Company\JobController as CompanyJobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rotas comuns autenticadas do Breeze
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard genérica de redirecionamento por perfil
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'company') {
            return redirect()->route('company.jobs.index');
        }

        return redirect()->route('candidate.jobs.index');
    })->name('dashboard');

    // --- ROTAS DA EMPRESA ---
    Route::middleware('can:company')->prefix('company')->name('company.')->group(function () {
        Route::resource('jobs', CompanyJobController::class);
    });

    // --- ROTAS DO CANDIDATO ---
    Route::middleware('can:candidate')->prefix('candidate')->name('candidate.')->group(function () {
        Route::get('/jobs', [CandidateApplicationController::class, 'index'])->name('jobs.index');
        Route::post('/jobs/{job}/apply', [CandidateApplicationController::class, 'store'])->name('jobs.apply');
        Route::get('/my-applications', [CandidateApplicationController::class, 'myApplications'])->name('applications.my');
    });

});

require __DIR__.'/auth.php';
