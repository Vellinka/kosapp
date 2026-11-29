<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Route;

// Halaman 1: Pilih Daerah & Daftar Properti Kos -> Halaman 2: Daftar Kamar per Kos
Route::get('/', [RoomController::class, 'catalog'])->name('home');
Route::get('/kos/{slug}', [RoomController::class, 'showByKost'])->name('kost.show');

// Otentikasi akun Google
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Route Lupa & Reset Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

// Auth Routes (Hanya untuk tamu yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Group Khusus ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ContractController::class, 'adminDashboard'])->name('dashboard');

    // Export Laporan Excel & PDF
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    Route::get('/reports/print', [ReportController::class, 'printPdf'])->name('reports.print');

    // Kelola Lokasi & Properti Kos
    Route::resource('kosts', KostController::class);

    // CRUD Kamar
    Route::resource('rooms', RoomController::class);

    // Kelola Kontrak (Approve / Tolak / Selesaikan)
    Route::patch('/contracts/{contract}/approve', [ContractController::class, 'approve'])->name('contracts.approve');
    Route::patch('/contracts/{contract}/end', [ContractController::class, 'endContract'])->name('contracts.end');

    // Kelola Tagihan & Verifikasi Bayar
    Route::post('/contracts/{contract}/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::patch('/invoices/{invoice}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
});

// Group Khusus PENGHUNI
Route::middleware(['auth', 'role:penghuni'])->prefix('penghuni')->name('penghuni.')->group(function () {
    Route::get('/dashboard', [ContractController::class, 'penghuniDashboard'])->name('dashboard');

    // Ajukan Sewa & Perpanjang
    Route::post('/contracts', [ContractController::class, 'store'])->name('contracts.store');
    Route::patch('/contracts/{contract}/extend', [ContractController::class, 'extend'])->name('contracts.extend');
    Route::patch('/contracts/{contract}/checkout', [ContractController::class, 'requestCheckout'])->name('contracts.checkout');

    // Bayar Tagihan (Upload Bukti)
    Route::post('/invoices/{invoice}/pay', [PaymentController::class, 'store'])->name('payments.store');
});