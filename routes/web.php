<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PinjemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminRuanganController;
use App\Http\Controllers\Admin\AdminPeminjamanController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\Admin\AdminRekberController;
use App\Http\Controllers\RekberController;
use App\Http\Controllers\Admin\AdminCicilanController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::middleware('guest')->group(function () {
    // Login Routes
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    
    // Register Routes
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);

    // Password Reset Routes
    // Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    // Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    //Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    // Route::post('reset-password', [ResetPasswordController::class, 'reset'])  ->name('password.update');
    Route::get('/password/reset', function () {return view('auth.passwords.email');})->name('password.request');
});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('ruangan', AdminRuanganController::class);
    Route::resource('peminjaman', AdminPeminjamanController::class)->except(['show', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('rekber', AdminRekberController::class)->only(['index']);
    Route::post('/rekber/{id}/verify-payment', [AdminRekberController::class, 'verifyPayment'])->name('rekber.verifyPayment');
    Route::post('/rekber/{id}/send-notification', [AdminRekberController::class, 'sendNotification'])->name('rekber.sendNotification');
    Route::get('laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::post('laporan/export', [AdminLaporanController::class, 'export'])->name('laporan.export');
    Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{id}/approve', [AdminPeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::post('/peminjaman/{id}/reject', [AdminPeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-excel', [AdminLaporanController::class, 'exportExcel'])->name('laporan.excel');
    Route::get('/laporan/export-pdf', [AdminLaporanController::class, 'exportPDF'])->name('laporan.pdf');
    Route::post('/peminjaman/{id}/send-message', [AdminPeminjamanController::class, 'sendMessage'])->name('peminjaman.sendMessage');
    Route::post('/peminjaman/{id}/cancel', [AdminPeminjamanController::class, 'cancel'])->name('peminjaman.cancel');
    Route::get('/helpdesk', function() {return view('admin.helpdesk');})->name('helpdesk');
    Route::get('/cicilan', [AdminCicilanController::class, 'index'])->name('cicilan.index');
    Route::post('/cicilan/{id}/approve', [AdminCicilanController::class, 'approve'])->name('cicilan.approve');
    Route::post('/cicilan/{id}/reject', [AdminCicilanController::class, 'reject'])->name('cicilan.reject');
    Route::post('/notifikasi/{notifId}/reply', [AdminDashboardController::class, 'replyToNotification'])->name('notifikasi.reply');
    Route::get('/notifikasi', [AdminDashboardController::class, 'notifikasiIndex'])->name('notifikasi.index');
});
Route::middleware(['auth'])->group(function () {
    // Basic routes
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/update-foto', [ProfileController::class, 'updateFoto'])->name('profile.updateFoto');
    Route::get('/helpdesk', function () { return view('helpdesk.helpdesk'); })->name('helpdesk');
    Route::get('/helpdesk/tutor1', function () { return view('helpdesk.tutor1'); })->name('helpdesk.tutor1');
    Route::get('/helpdesk/tutor2', function () { return view('helpdesk.tutor2'); })->name('helpdesk.tutor2');
    Route::get('/helpdesk/tutor3', function () { return view('helpdesk.tutor3'); })->name('helpdesk.tutor3');
    // Ruangan routes
    Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
    Route::get('/ruangan/check', [RuanganController::class, 'check'])->name('ruangan.check');
    Route::get('/ruangan/{kode_ruangan}', [RuanganController::class, 'show'])->name('ruangan.show');
    Route::get('/ruangan/schedule/{roomId}', [RuanganController::class, 'getRoomSchedule'])->name('ruangan.schedule');    
    Route::get('/ruangan/schedule-gedung/{gedung}', [RuanganController::class, 'getGedungSchedule']);
    // Peminjaman routes
    Route::get('/pinjem/buat-pinjem', [PinjemController::class, 'create'])->name('pinjem.create');
    Route::post('/pinjem', [PinjemController::class, 'store'])->name('pinjem.store');
    Route::get('/pinjem/status-pinjem', [PinjemController::class, 'status'])->name('pinjem.status');
    Route::delete('/pinjem/{id}', [PinjemController::class, 'destroy'])->name('pinjem.destroy');
    Route::post('/pinjem/cicilan/{id}/upload-bukti', [PinjemController::class, 'uploadBuktiPembayaran'])->name('pinjem.uploadBuktiPembayaran');
    Route::get('/pinjem/calendar', [PinjemController::class, 'getCalendar'])->name('pinjem.calendar'); 
    Route::put('/pinjem/{id}', [PinjemController::class, 'update'])->name('pinjem.update');
    Route::get('/pinjem/schedule/{roomId}', [PinjemController::class, 'getRoomSchedule'])->name('pinjem.schedule');
    Route::post('/profile/notifikasi/{id}/reply', [ProfileController::class, 'replyToNotification'])->name('notifikasi.reply');
    Route::delete('/notifikasi/{id}', [ProfileController::class, 'destroy'])->name('notifikasi.destroy');
    Route::get('/pinjem/{id}/bukti', [\App\Http\Controllers\PinjemController::class, 'buktiPDF'])->name('pinjem.bukti');
    //rekber routes
    Route::resource('rekber', RekberController::class)->except(['edit', 'update', 'destroy']); 
    Route::post('/rekber/{id}/buyer-confirm-payment', [RekberController::class, 'buyerConfirmPayment'])->name('rekber.buyerConfirmPayment');
    Route::post('/rekber/{id}/seller-confirm-delivery', [RekberController::class, 'sellerConfirmDelivery'])->name('rekber.sellerConfirmDelivery');
    Route::post('/rekber/{id}/notify-admin', [RekberController::class, 'notifyAdmin'])->name('rekber.notifyAdmin');
});
