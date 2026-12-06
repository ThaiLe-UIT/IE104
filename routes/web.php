<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Candidate;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Recruiter;
use Illuminate\Support\Facades\Route;

// Khách (FR05, trang công ty, FR16 liên hệ)
Route::get('/', HomeController::class)->name('home');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobPost}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');

// Đăng ký / đăng nhập / quên mật khẩu (FR01, FR02)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');

    // Thông báo (FR13)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{id}', [NotificationController::class, 'read'])->name('notifications.read');
});

// Ứng viên (FR03, FR04, FR08, FR15)
Route::middleware(['auth', 'role:candidate'])->prefix('candidate')->name('candidate.')->group(function () {
    Route::get('/profile', [Candidate\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Candidate\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/cv/edit', [Candidate\CvController::class, 'edit'])->name('cv.edit');
    Route::put('/cv', [Candidate\CvController::class, 'update'])->name('cv.update');
    Route::get('/cv', [Candidate\CvController::class, 'show'])->name('cv.show');
    Route::get('/applications', [Candidate\ApplicationController::class, 'index'])->name('applications.index');
    Route::post('/jobs/{jobPost}/apply', [Candidate\ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/saved-jobs', [Candidate\SavedJobController::class, 'index'])->name('saved-jobs.index');
    Route::post('/jobs/{jobPost}/save', [Candidate\SavedJobController::class, 'toggle'])->name('saved-jobs.toggle');
});

// Nhà tuyển dụng (FR06, FR07, FR09, FR14)
Route::middleware(['auth', 'role:recruiter'])->prefix('recruiter')->name('recruiter.')->group(function () {
    Route::get('/', Recruiter\DashboardController::class)->name('dashboard');
    Route::get('/company', [Recruiter\CompanyController::class, 'edit'])->name('company.edit');
    Route::put('/company', [Recruiter\CompanyController::class, 'update'])->name('company.update');
    Route::resource('jobs', Recruiter\JobPostController::class)->except(['show', 'destroy']);
    Route::patch('/jobs/{job}/close', [Recruiter\JobPostController::class, 'close'])->name('jobs.close');
    Route::get('/applicants', [Recruiter\ApplicantController::class, 'index'])->name('applicants.index');
    Route::get('/applicants/{application}', [Recruiter\ApplicantController::class, 'show'])->name('applicants.show');
    Route::patch('/applicants/{application}/status', [Recruiter\ApplicantController::class, 'updateStatus'])->name('applicants.status');
});
