<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LearningCourseController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\CallController;
use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\CandidateProfileController;
use App\Http\Controllers\Candidate\CvController;
use App\Http\Controllers\Candidate\EducationController;
use App\Http\Controllers\Candidate\ExperienceController;
use App\Http\Controllers\Candidate\FavoriteJobController;
use App\Http\Controllers\Candidate\JobReportController;
use App\Http\Controllers\Candidate\PortfolioProjectController;
use App\Http\Controllers\Candidate\RecommendationController;
use App\Http\Controllers\Company\CandidateSearchController;
use App\Http\Controllers\Company\CompanyController;
use App\Http\Controllers\Company\DashboardController;
use App\Http\Controllers\Company\InterviewController;
use App\Http\Controllers\Company\JobController as CompanyJobController;
use App\Http\Controllers\Company\VerificationController;
use App\Http\Controllers\Learning\LearningController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProtectedFileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/companies/{company:slug}', [CompanyController::class, 'publicPage'])->name('companies.show');

// Rotas comuns autenticadas do Breeze
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard genérica de redirecionamento por perfil
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'company') {
            return redirect()->route('company.dashboard');
        }

        return redirect()->route('candidate.jobs.index');
    })->name('dashboard');

    // --- ROTAS DE ADMINISTRAÇÃO ---
    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::patch('/companies/{company}/approve', [AdminVerificationController::class, 'approve'])->name('companies.approve');
        Route::patch('/companies/{company}/reject', [AdminVerificationController::class, 'reject'])->name('companies.reject');
        Route::get('/companies/{company}/documents/{index}', [AdminVerificationController::class, 'document'])
            ->name('companies.document')
            ->middleware('signed');
        Route::patch('/jobs/{job}/approve', [ModerationController::class, 'approveJob'])->name('jobs.approve');
        Route::patch('/jobs/{job}/reject', [ModerationController::class, 'rejectJob'])->name('jobs.reject');
        Route::patch('/reports/{report}/resolve', [ModerationController::class, 'resolveReport'])->name('reports.resolve');

        Route::get('/learning/courses', [LearningCourseController::class, 'index'])->name('learning.courses.index');
        Route::get('/learning/courses/create', [LearningCourseController::class, 'create'])->name('learning.courses.create');
        Route::post('/learning/courses', [LearningCourseController::class, 'store'])->name('learning.courses.store')->middleware('throttle:learning-import');
        Route::patch('/learning/courses/{course}/toggle', [LearningCourseController::class, 'toggle'])->name('learning.courses.toggle');
        Route::delete('/learning/courses/{course}', [LearningCourseController::class, 'destroy'])->name('learning.courses.destroy');
    });

    // --- ROTAS DA EMPRESA ---
    Route::middleware('can:company')->prefix('company')->name('company.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('jobs', CompanyJobController::class);
        Route::patch('/jobs/{job}/close', [CompanyJobController::class, 'close'])->name('jobs.close');
        Route::patch('/jobs/{job}/applications/{application}', [CompanyJobController::class, 'updateApplicationStatus'])
            ->name('jobs.applications.update');

        Route::get('jobs/{job}/applications/{application}/interviews', [InterviewController::class, 'index'])
            ->name('jobs.interviews.index');
        Route::get('jobs/{job}/applications/{application}/interviews/create', [InterviewController::class, 'create'])
            ->name('jobs.interviews.create');
        Route::post('jobs/{job}/applications/{application}/interviews', [InterviewController::class, 'store'])
            ->name('jobs.interviews.store');
        Route::get('jobs/{job}/applications/{application}/interviews/{interview}/edit', [InterviewController::class, 'edit'])
            ->name('jobs.interviews.edit');
        Route::patch('jobs/{job}/applications/{application}/interviews/{interview}', [InterviewController::class, 'update'])
            ->name('jobs.interviews.update');
        Route::delete('jobs/{job}/applications/{application}/interviews/{interview}', [InterviewController::class, 'destroy'])
            ->name('jobs.interviews.destroy');

        Route::get('candidates', [CandidateSearchController::class, 'index'])->name('candidates.index')->middleware('throttle:search');
        Route::get('candidates/{candidate}', [CandidateProfileController::class, 'show'])->name('candidates.show');
        Route::get('interviews', [InterviewController::class, 'all'])->name('interviews.all');

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{application}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{application}', [MessageController::class, 'store'])->name('messages.store')->middleware('throttle:messages');

        Route::get('profile', [CompanyController::class, 'edit'])->name('profile.edit');
        Route::patch('profile', [CompanyController::class, 'update'])->name('profile.update');
        Route::post('verification', [VerificationController::class, 'store'])->name('verification.store')->middleware('throttle:verification');
    });

    // --- ROTAS DO CANDIDATO ---
    Route::middleware('can:candidate')->prefix('candidate')->name('candidate.')->group(function () {
        Route::get('/jobs', [CandidateApplicationController::class, 'index'])->name('jobs.index')->middleware('throttle:search');
        Route::post('/jobs/{job}/apply', [CandidateApplicationController::class, 'store'])->name('jobs.apply')->middleware('throttle:uploads');
        Route::get('/my-applications', [CandidateApplicationController::class, 'myApplications'])->name('applications.my');
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{application}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{application}', [MessageController::class, 'store'])->name('messages.store')->middleware('throttle:messages');

        Route::get('/notifications', [CandidateApplicationController::class, 'notifications'])->name('notifications.index');
        Route::patch('/notifications/read-all', [CandidateApplicationController::class, 'markAllNotificationsAsRead'])->name('notifications.read-all');
        Route::patch('/notifications/{notification}/read', [CandidateApplicationController::class, 'markNotificationAsRead'])->name('notifications.read');

        Route::get('/favorites', [FavoriteJobController::class, 'index'])->name('favorites.index');
        Route::post('/jobs/{job}/favorite', [FavoriteJobController::class, 'store'])->name('favorites.store');
        Route::delete('/jobs/{job}/favorite', [FavoriteJobController::class, 'destroy'])->name('favorites.destroy');

        Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
        Route::post('/jobs/{job}/report', [JobReportController::class, 'store'])->name('jobs.report')->middleware('throttle:reports');

        Route::get('/cv', [CvController::class, 'show'])->name('cv.show');
        Route::get('/cv/print', [CvController::class, 'print'])->name('cv.print');

        Route::get('/profile', [CandidateProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [CandidateProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/cv', [CandidateProfileController::class, 'storeCv'])->name('profile.cv.store')->middleware('throttle:uploads');
        Route::delete('/profile/cv', [CandidateProfileController::class, 'destroyCv'])->name('profile.cv.destroy');

        Route::resource('educations', EducationController::class)->only(['store', 'update', 'destroy'])->names('educations');
        Route::resource('experiences', ExperienceController::class)->only(['store', 'update', 'destroy'])->names('experiences');
        Route::resource('portfolio', PortfolioProjectController::class)->only(['store', 'update', 'destroy'])
            ->parameters(['portfolio' => 'project'])
            ->names('portfolio');
    });

    // --- CHAMADAS DE VOZ E VÍDEO (WebRTC + WebSocket) ---
    Route::post('/calls', [CallController::class, 'store'])->name('calls.store')->middleware('throttle:calls');
    Route::get('/calls/{call}', [CallController::class, 'show'])->name('calls.show');
    Route::post('/calls/{call}/accept', [CallController::class, 'accept'])->name('calls.accept');
    Route::post('/calls/{call}/reject', [CallController::class, 'reject'])->name('calls.reject');
    Route::post('/calls/{call}/end', [CallController::class, 'end'])->name('calls.end');

    // --- FORMAÇÃO E CRESCIMENTO ---
    Route::prefix('learning')->name('learning.')->group(function () {
        Route::get('/', [LearningController::class, 'index'])->name('index');
        Route::get('/courses/{course}', [LearningController::class, 'courseShow'])->name('courses.show');
        Route::get('/paths/{learningPath}', [LearningController::class, 'pathShow'])->name('paths.show');
        Route::get('/materials/{material}', [LearningController::class, 'materialShow'])->name('materials.show');
        Route::get('/quizzes/{quiz}', [LearningController::class, 'quizShow'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}', [LearningController::class, 'quizSubmit'])->name('quizzes.submit')->middleware('throttle:quiz-submit');
        Route::get('/recommendations', [LearningController::class, 'recommendations'])->name('recommendations');
        Route::get('/internships', [LearningController::class, 'internships'])->name('internships');
    });

    // --- FICHEIROS PRIVADOS ---
    Route::get('/private/cv/own', [ProtectedFileController::class, 'ownCv'])->name('private.cv.own')->middleware(['can:candidate', 'throttle:cv-download']);
    Route::get('/private/cv/{application}', [ProtectedFileController::class, 'cv'])->name('private.cv')
        ->middleware(['throttle:cv-download', 'signed']);
    Route::get('/private/materials/{material}', [ProtectedFileController::class, 'material'])->name('private.materials')
        ->middleware(['throttle:cv-download', 'signed']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
