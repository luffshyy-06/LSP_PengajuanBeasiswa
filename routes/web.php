<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Controllers\SubmissionFileController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DashboardPromotionController;
use App\Http\Controllers\Admin\ApplicantVerificationController;
use App\Http\Controllers\Admin\ScholarshipController as AdminScholarshipController;
use App\Http\Controllers\Admin\ScholarshipApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;

// Applicant Controllers
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\Applicant\AccountStatusController;
use App\Http\Controllers\Applicant\ScholarshipController as ApplicantScholarshipController;
use App\Http\Controllers\Applicant\ScholarshipApplicationController as ApplicantApplicationController;
use App\Http\Controllers\Applicant\PaymentController as ApplicantPaymentController;
use App\Http\Controllers\Applicant\AnnouncementController as ApplicantAnnouncementController;
use App\Http\Controllers\Applicant\ProfileController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/beasiswa', [PublicPortalController::class, 'scholarships'])->name('scholarships.index');
Route::get('/beasiswa/{scholarship}', [PublicPortalController::class, 'scholarship'])->name('scholarships.show');
Route::get('/pengumuman', [PublicPortalController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{announcement}', [PublicPortalController::class, 'announcement'])->name('announcements.show');

Route::get('/media/beasiswa/{scholarship}/{filename}', [PublicPortalController::class, 'scholarshipImage'])
    ->where('filename', '[a-zA-Z0-9]+\.(?:jpe?g|png|webp)')
    ->name('media.scholarships');
Route::get('/media/pengumuman/{announcement}/{filename}', [PublicPortalController::class, 'announcementImage'])
    ->where('filename', '[a-zA-Z0-9]+\.(?:jpe?g|png|webp)')
    ->name('media.announcements');
Route::get('/media/video-promosi/{filename}', [PublicPortalController::class, 'promotionVideo'])
    ->where('filename', '[a-zA-Z0-9]+\.(?:mp4|webm)')
    ->name('media.promotion');


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/dashboard/promosi', [DashboardPromotionController::class, 'edit'])
            ->name('dashboard.promotion.edit');
        Route::put('/dashboard/promosi', [DashboardPromotionController::class, 'update'])
            ->name('dashboard.promotion.update');
        Route::delete('/dashboard/promosi', [DashboardPromotionController::class, 'destroy'])
            ->name('dashboard.promotion.destroy');

        // Verifikasi akun Applicant
        Route::get('/applicants', [ApplicantVerificationController::class, 'index'])
            ->name('applicants.index');

        Route::get('/applicants/{applicant}', [ApplicantVerificationController::class, 'show'])
            ->name('applicants.show');

        Route::patch('/applicants/{applicant}/verify', [ApplicantVerificationController::class, 'verify'])
            ->name('applicants.verify');

        // Pengelolaan beasiswa
        Route::resource('scholarships', AdminScholarshipController::class);

        // Verifikasi pengajuan beasiswa
        Route::get('/applications', [AdminApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/applications/{application}', [AdminApplicationController::class, 'show'])
            ->name('applications.show');

        Route::get('/applications/{application}/document', [SubmissionFileController::class, 'document'])
            ->name('applications.document');

        Route::patch('/applications/{application}/verify', [AdminApplicationController::class, 'verify'])
            ->name('applications.verify');

        // Verifikasi pembayaran
        Route::get('/payments', [AdminPaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])
            ->name('payments.show');

        Route::get('/payments/{payment}/proof', [SubmissionFileController::class, 'proof'])
            ->name('payments.proof');

        Route::patch('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])
            ->name('payments.verify');

        // Rekening bank
        Route::resource('bank-accounts', BankAccountController::class)
            ->except(['show']);

        // Pengumuman
        Route::resource('announcements', AdminAnnouncementController::class);

    });


/*
|--------------------------------------------------------------------------
| Applicant Account Status
|--------------------------------------------------------------------------
| Pending dan rejected tetap boleh melihat halaman status akun.
*/

Route::middleware(['auth', 'role:applicant'])
    ->prefix('applicant')
    ->name('applicant.')
    ->group(function () {

        Route::get('/account-status', [AccountStatusController::class, 'index'])
            ->name('account-status');

    });


/*
|--------------------------------------------------------------------------
| Applicant Routes
|--------------------------------------------------------------------------
| Fitur utama hanya bisa diakses jika akun sudah approved.
*/

Route::middleware(['auth', 'role:applicant', 'applicant.approved'])
    ->prefix('applicant')
    ->name('applicant.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])
            ->name('dashboard');

        // Daftar beasiswa
        Route::get('/scholarships', [ApplicantScholarshipController::class, 'index'])
            ->name('scholarships.index');

        Route::get('/scholarships/{scholarship}', [ApplicantScholarshipController::class, 'show'])
            ->name('scholarships.show');

        // Pengajuan beasiswa
        Route::get('/applications', [ApplicantApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/applications/create/{scholarship}', [ApplicantApplicationController::class, 'create'])
            ->name('applications.create');

        Route::post('/applications/{scholarship}', [ApplicantApplicationController::class, 'store'])
            ->name('applications.store');

        Route::get('/applications/{application}', [ApplicantApplicationController::class, 'show'])
            ->name('applications.show');

        Route::get('/applications/{application}/document', [SubmissionFileController::class, 'document'])
            ->name('applications.document');

        // Pembayaran
        Route::get('/payments', [ApplicantPaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/create/{application}', [ApplicantPaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('/payments/{application}', [ApplicantPaymentController::class, 'store'])
            ->name('payments.store');

        Route::get('/payments/{payment}', [ApplicantPaymentController::class, 'show'])
            ->name('payments.show');

        Route::get('/payments/{payment}/proof', [SubmissionFileController::class, 'proof'])
            ->name('payments.proof');

        // Pengumuman
        Route::get('/announcements', [ApplicantAnnouncementController::class, 'index'])
            ->name('announcements.index');

        Route::get('/announcements/{announcement}', [ApplicantAnnouncementController::class, 'show'])
            ->name('announcements.show');

        // Profil
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

    });
