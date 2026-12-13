<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\{DashboardController, CustomerController, TreatmentController, TherapistController, BookingController as AdminBooking};
use App\Http\Controllers\User\{HomeController, BookingController as UserBooking, ProfileController};

Route::get('/', fn () => auth()->check()
    ? redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.home')
    : redirect()->route('login'));

// ---------- Guest ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin panel ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::delete('customers/{user}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::resource('treatments', TreatmentController::class)->except('show');
    Route::resource('therapists', TherapistController::class)->except('show');
    Route::resource('bookings', AdminBooking::class)->except('show');
    Route::patch('bookings/{booking}/status', [AdminBooking::class, 'status'])->name('bookings.status');
});

// ---------- User panel ----------
Route::prefix('user')->name('user.')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('treatments/{treatment}', [HomeController::class, 'show'])->name('treatments.show');
    Route::resource('bookings', UserBooking::class)->except('show');
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
});
