<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Murid\DashboardController as MuridDashboard;
use App\Http\Controllers\Murid\PaymentController as MuridPaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Auth Routes (dari Breeze)
require __DIR__.'/auth.php';

// Public Routes
Route::get('/', function () {
    return redirect('/login');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    
    // Student Management
    Route::resource('students', StudentController::class);
    
    // Payment Management
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
    Route::get('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('admin.payments.verify');
    Route::get('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payments.reject');
    Route::post('/payments/manual', [AdminPaymentController::class, 'storeManual'])->name('admin.payments.manual');
});

// Murid Routes
Route::prefix('murid')->middleware(['auth', 'role:murid'])->group(function () {
    Route::get('/dashboard', [MuridDashboard::class, 'index'])->name('murid.dashboard');
    
    // Payments
    Route::get('/payments', [MuridPaymentController::class, 'index'])->name('murid.payments.index');
    Route::get('/payments/create', [MuridPaymentController::class, 'create'])->name('murid.payments.create');
    Route::post('/payments', [MuridPaymentController::class, 'store'])->name('murid.payments.store');
});

// Profile Routes (shared)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});