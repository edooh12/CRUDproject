<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\AuthController;

// Home / Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Booking Routes (exclude create/store - personnel only manage customer bookings)
Route::resource('bookings', BookingController::class)->except(['create', 'store'])->middleware('auth');
Route::post('/bookings/{booking}/accept', [BookingController::class, 'accept'])->name('bookings.accept')->middleware('auth');
Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject')->middleware('auth');

// Optional: Home redirect after login
Route::get('/home', function () {
    return redirect()->route('bookings.index');
})->middleware('auth')->name('home');
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Customer Public Booking
Route::get('/book', function () { return view('customer.book'); })->name('customer.book');
Route::post('/book', [App\Http\Controllers\CustomerBookingController::class, 'store'])->name('customer.book.store');

// Staff Authentication
Route::get('/staff/login', [AuthController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [AuthController::class, 'login']);
Route::post('/staff/logout', [AuthController::class, 'logout'])->name('staff.logout');

// Staff Register (optional, or seed manually)
Route::get('/staff/register', [AuthController::class, 'showRegister'])->name('staff.register');
Route::post('/staff/register', [AuthController::class, 'register']);