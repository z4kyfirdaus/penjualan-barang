<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerOrderController;

// =================== Default route ===================
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (auth()->user()->role === 'user') {
            return redirect()->route('users.dashboard');
        }
    }
    return redirect()->route('login');
});

// =================== Register ===================
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

// =================== Login & Logout ===================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// =================== Dashboard & Routes ===================
Route::middleware(['auth'])->group(function () {

    // Default dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =================== Admin routes ===================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // User management
        Route::resource('user', UserController::class);

        // Member management
        Route::resource('member', MemberController::class);

        // Barang management
        Route::resource('barang', BarangController::class);
        Route::get('/barang/cetakpdf', [BarangController::class, 'cetakpdf'])->name('barang.cetakpdf');

        // Orders (pesanan) hanya admin
        Route::resource('orders', OrderController::class)->only(['index','show','destroy']);
        Route::post('orders/{order}/confirm', [OrderController::class, 'confirmPayment'])->name('orders.confirm');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    });

    // =================== User routes ===================
    Route::middleware('role:user')->prefix('users')->name('users.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});


Route::middleware('role:user')->prefix('users')->name('users.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Order (user/customer)
    Route::resource('orders', CustomerOrderController::class)->only(['index','create','store','show']);
    Route::post('orders/{order}/upload-design', [CustomerOrderController::class, 'uploadDesign'])->name('orders.upload_design');
    Route::post('orders/{order}/upload-payment', [CustomerOrderController::class, 'uploadPaymentProof'])->name('orders.upload_payment');
});
