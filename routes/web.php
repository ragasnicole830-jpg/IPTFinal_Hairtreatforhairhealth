<?php

use App\Http\Controllers\{
    DashboardController, AppointmentController, ServiceController,
    ProductController, CustomerController, ReportController
};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Auth routes replaced with explicit definitions
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Appointments
    Route::resource('appointments', AppointmentController::class);
    Route::get('/available-slots', [AppointmentController::class, 'availableSlots'])->name('available-slots');
    
    // Services (Admin only)
    Route::resource('services', ServiceController::class)->middleware('role:admin,staff');
    
    // Products (Admin only)
    Route::resource('products', ProductController::class)->middleware('role:admin');
    
    // Customers (Admin & Staff)
    Route::resource('customers', CustomerController::class)->middleware('role:admin,staff');
    
    // Reports (Admin & Staff)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::post('/appointments', [ReportController::class, 'generateAppointmentReport'])->name('appointments');
        Route::get('/service-performance', [ReportController::class, 'servicePerformance'])->name('service-performance');
        Route::get('/customer-loyalty', [ReportController::class, 'customerLoyalty'])->name('customer-loyalty');
    })->middleware('role:admin,staff');
});
