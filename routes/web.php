<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\CandidateRegisterController;
use App\Http\Controllers\Auth\CompanyRegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Candidate;
use App\Http\Controllers\Company;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/jobs', 'jobs')->name('jobs.index');                       // Find Jobs
    Route::get('/fresher-jobs', 'fresherJobs')->name('jobs.fresher');      // Fresher Jobs
    Route::get('/experienced-jobs', 'experiencedJobs')->name('jobs.experienced'); // Experienced Jobs
    Route::get('/jobs/{job}', 'showJob')->name('jobs.show');
    Route::get('/companies', 'companies')->name('companies.index');        // Search Companies
    Route::get('/companies/{company}', 'showCompany')->name('companies.show');
    Route::get('/companies/{company}/website', 'companyWebsite')->name('companies.website');
    Route::get('/about-us', 'about')->name('about');
    Route::get('/contact-us', 'contact')->name('contact');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
});

/*
|--------------------------------------------------------------------------
| Authentication (email + password)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/candidate/register', [CandidateRegisterController::class, 'show'])->name('candidate.register');
    Route::post('/candidate/register', [CandidateRegisterController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/company/register', [CompanyRegisterController::class, 'show'])->name('company.register');
    Route::post('/company/register', [CompanyRegisterController::class, 'store'])->middleware('throttle:10,1');

    foreach (['candidate', 'company', 'admin'] as $role) {
        Route::get("/{$role}/login", [LoginController::class, 'show'])->defaults('role', $role)->name("{$role}.login");
        Route::post("/{$role}/login", [LoginController::class, 'login'])->defaults('role', $role);
    }

    Route::get('/forgot-password', [PasswordController::class, 'forgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.send');
    Route::get('/account/password', [PasswordController::class, 'editForm'])->name('account.password');
    Route::put('/account/password', [PasswordController::class, 'update'])->name('account.password.update');

    // Private candidate documents (photograph, resume, certificates): owner, approved companies and admin only
    Route::get('/documents/{candidate}/{type}/{certificate?}', [DocumentController::class, 'show'])
        ->whereIn('type', ['photo', 'resume', 'certificate'])->name('documents.show');
});

/*
|--------------------------------------------------------------------------
| Candidate Portal (Module 1)
|--------------------------------------------------------------------------
*/
Route::prefix('candidate')->name('candidate.')->middleware(['auth', 'role:candidate', 'verified'])->group(function () {
    Route::get('/dashboard', [Candidate\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/biodata/edit', [Candidate\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/biodata', [Candidate\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/biodata/certificates', [Candidate\ProfileController::class, 'storeCertificate'])->name('certificates.store');
    Route::delete('/biodata/certificates/{certificate}', [Candidate\ProfileController::class, 'destroyCertificate'])->name('certificates.destroy');

    Route::get('/biodata', [Candidate\BiodataController::class, 'preview'])->name('biodata.preview');
    Route::get('/biodata/pdf', [Candidate\BiodataController::class, 'download'])->name('biodata.pdf');

    Route::post('/jobs/{job}/apply', [Candidate\ApplicationController::class, 'store'])->name('jobs.apply');
    Route::get('/applications', [Candidate\ApplicationController::class, 'index'])->name('applications');

    Route::get('/saved', [Candidate\SavedController::class, 'index'])->name('saved');
    Route::post('/saved/jobs/{job}', [Candidate\SavedController::class, 'toggleJob'])->name('saved.job');
    Route::post('/saved/companies/{company}', [Candidate\SavedController::class, 'toggleCompany'])->name('saved.company');
});

/*
|--------------------------------------------------------------------------
| Company Portal (Module 2)
|--------------------------------------------------------------------------
*/
Route::prefix('company')->name('company.')->middleware(['auth', 'role:company', 'verified'])->group(function () {
    Route::get('/dashboard', [Company\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [Company\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Company\ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('company.approved')->group(function () {
        Route::resource('jobs', Company\JobController::class)->except('show');
        Route::get('/jobs/{job}/applications', [Company\JobController::class, 'applications'])->name('jobs.applications');
        Route::patch('/applications/{application}', [Company\JobController::class, 'updateApplication'])->name('applications.update');

        Route::get('/candidates', [Company\CandidateController::class, 'index'])->name('candidates.index');
        Route::get('/candidates/{candidate}', [Company\CandidateController::class, 'show'])->name('candidates.show');
        Route::get('/candidates/{candidate}/pdf', [Company\CandidateController::class, 'pdf'])->name('candidates.pdf');

        Route::get('/shortlist', [Company\ShortlistController::class, 'index'])->name('shortlist.index');
        Route::post('/shortlist/{candidate}', [Company\ShortlistController::class, 'store'])->name('shortlist.store');
        Route::patch('/shortlist/{shortlist}', [Company\ShortlistController::class, 'update'])->name('shortlist.update');
        Route::delete('/shortlist/{shortlist}', [Company\ShortlistController::class, 'destroy'])->name('shortlist.destroy');
        Route::post('/shortlist/{shortlist}/contact', [Company\ShortlistController::class, 'contact'])->middleware('throttle:20,1')->name('shortlist.contact');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Portal (Module 3)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/candidates', [Admin\CandidateController::class, 'index'])->name('candidates.index');
    Route::get('/candidates/{candidate}', [Admin\CandidateController::class, 'show'])->name('candidates.show');
    Route::get('/candidates/{candidate}/pdf', [Admin\CandidateController::class, 'pdf'])->name('candidates.pdf');
    Route::patch('/candidates/{candidate}/toggle', [Admin\CandidateController::class, 'toggle'])->name('candidates.toggle');
    Route::delete('/candidates/{candidate}', [Admin\CandidateController::class, 'destroy'])->name('candidates.destroy');

    Route::get('/companies', [Admin\CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/{company}', [Admin\CompanyController::class, 'show'])->name('companies.show');
    Route::get('/companies/{company}/edit', [Admin\CompanyController::class, 'edit'])->name('companies.edit');
    Route::put('/companies/{company}', [Admin\CompanyController::class, 'update'])->name('companies.update');
    Route::patch('/companies/{company}/approve', [Admin\CompanyController::class, 'approve'])->name('companies.approve');
    Route::patch('/companies/{company}/reject', [Admin\CompanyController::class, 'reject'])->name('companies.reject');
    Route::patch('/companies/{company}/feature', [Admin\CompanyController::class, 'feature'])->name('companies.feature');
    Route::patch('/companies/{company}/toggle', [Admin\CompanyController::class, 'toggle'])->name('companies.toggle');
    Route::delete('/companies/{company}', [Admin\CompanyController::class, 'destroy'])->name('companies.destroy');

    Route::get('/jobs', [Admin\JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}/edit', [Admin\JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [Admin\JobController::class, 'update'])->name('jobs.update');
    Route::patch('/jobs/{job}/status', [Admin\JobController::class, 'toggleStatus'])->name('jobs.status');
    Route::delete('/jobs/{job}', [Admin\JobController::class, 'destroy'])->name('jobs.destroy');

    Route::get('/applications', [Admin\ApplicationController::class, 'index'])->name('applications.index');

    Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/masters/{type}', [Admin\MasterController::class, 'index'])->whereIn('type', ['qualifications', 'designations'])->name('masters.index');
    Route::post('/masters/{type}', [Admin\MasterController::class, 'store'])->whereIn('type', ['qualifications', 'designations'])->name('masters.store');
    Route::put('/masters/{type}/{id}', [Admin\MasterController::class, 'update'])->whereIn('type', ['qualifications', 'designations'])->name('masters.update');
    Route::delete('/masters/{type}/{id}', [Admin\MasterController::class, 'destroy'])->whereIn('type', ['qualifications', 'designations'])->name('masters.destroy');

    Route::resource('banners', Admin\BannerController::class)->except('show');
    Route::get('/pages', [Admin\ContentController::class, 'pages'])->name('pages.index');
    Route::get('/pages/{page}/edit', [Admin\ContentController::class, 'editPage'])->name('pages.edit');
    Route::put('/pages/{page}', [Admin\ContentController::class, 'updatePage'])->name('pages.update');
    Route::get('/settings', [Admin\ContentController::class, 'settings'])->name('settings');
    Route::put('/settings', [Admin\ContentController::class, 'updateSettings'])->name('settings.update');
});
