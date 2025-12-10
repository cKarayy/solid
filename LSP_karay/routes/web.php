<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalonMahasiswaAuthController;
use App\Http\Controllers\StudentApplicationController;
use App\Http\Controllers\AdminApplicationController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AnnouncementController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [CalonMahasiswaAuthController::class, 'showRegisterForm']);
Route::post('/register', [CalonMahasiswaAuthController::class, 'register'])->name('register');

Route::get('/login', [CalonMahasiswaAuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [CalonMahasiswaAuthController::class, 'login'])->name('login');

Route::post('/logout', [CalonMahasiswaAuthController::class, 'logout'])->name('logout');

Route::get('/status', [CalonMahasiswaAuthController::class, 'showStatusCheckForm'])
    ->name('status.form');

Route::post('/status', [CalonMahasiswaAuthController::class, 'checkStatus'])
    ->name('status.check');


// mhs
Route::middleware(['auth', 'role:student', 'prevent-back-history'])->group(function () {
    Route::get('/dashboard', function () {
        return view('mhs.dashboard');
    })->name('mhs.dashboard');

    Route::get('/new-registration', [StudentApplicationController::class, 'create'])
        ->name('applications.create');

    Route::post('/new-registration', [StudentApplicationController::class, 'store'])
        ->name('applications.store');

    Route::get('/registration-status', [StudentApplicationController::class, 'showStatus'])
    ->name('student.registration.status');

    Route::get('/payment', [PaymentController::class, 'showForm'])->name('payment.form');
    Route::post('/payment', [PaymentController::class, 'submit'])->name('payment.submit');

    Route::get('announcements',[AnnouncementController::class, 'index'])->name('student.announcements.index');

});


// adm
Route::middleware(['auth', 'role:admin', 'prevent-back-history'])->group(function () {

    Route::get('/admin/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/admin/akun-pending', [AdminAuthController::class, 'pendingAccounts'])
        ->name('admin.pending');

    Route::post('/admin/akun/verify/{id}', [AdminAuthController::class, 'verifyAccount'])
        ->name('admin.verify');

    Route::post('/admin/akun/reject/{id}', [AdminAuthController::class, 'rejectAccount'])
        ->name('admin.reject');

    Route::get('/admin/student-applications', 
        [AdminApplicationController::class, 'index']
    )->name('admin.applications');

    Route::post('/admin/student-applications/{id}/approve',
        [AdminApplicationController::class, 'approve']
    )->name('admin.applications.approve');

    Route::post('/admin/student-applications/{id}/reject',
        [AdminApplicationController::class, 'reject']
    )->name('admin.applications.reject');

    Route::get('/admin/payments', [AdminPaymentController::class, 'index'])->name('admin.payments');
    Route::post('/admin/payments/{id}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/admin/payments/{id}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payments.reject');

    Route::get('/admin/announcements',        [AdminAnnouncementController::class, 'index'])->name('admin.announcements.index');
    Route::post('/admin/announcements',       [AdminAnnouncementController::class, 'store'])->name('admin.announcements.store');
    Route::get('/admin/announcements/{id}/edit', [AdminAnnouncementController::class, 'edit'])->name('admin.announcements.edit');
    Route::put('/admin/announcements/{id}',  [AdminAnnouncementController::class, 'update'])->name('admin.announcements.update');
    Route::delete('/admin/announcements/{id}/delete', [AdminAnnouncementController::class, 'destroy'])->name('admin.announcements.destroy');

});
