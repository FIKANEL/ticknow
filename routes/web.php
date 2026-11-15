<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - SIM TICKNOW Cinema 21
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. PUBLIC ROUTES (FRONT-END)
// =========================================================================

Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/movies/{id}', [PublicController::class, 'movieDetail'])->name('public.movie.detail');
Route::get('/cinemas', [PublicController::class, 'cinemas'])->name('public.cinemas');

// =========================================================================
// 2. AUTHENTICATION
// =========================================================================

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// =========================================================================
// 3. CUSTOMER ROUTES (Authenticated)
// =========================================================================

Route::middleware('auth')->group(function () {
    Route::get('/select-seat/{showtime}', [PublicController::class, 'selectSeat'])->name('public.select_seat');
    Route::post('/booking', [PublicController::class, 'processBooking'])->name('public.booking.process');
    Route::get('/ticket/{booking}', [PublicController::class, 'showTicket'])->name('public.ticket');
    Route::get('/ticket/{booking}/download', [PublicController::class, 'downloadTicket'])->name('public.ticket.download');
    Route::get('/history', [PublicController::class, 'history'])->name('public.history');

    // m.food
    Route::get('/mfood', [PublicController::class, 'mFoodIndex'])->name('public.mfood.index');
    Route::post('/mfood/order', [PublicController::class, 'orderFood'])->name('public.mfood.order');
    Route::get('/mfood/receipt/{id}', [PublicController::class, 'mFoodReceipt'])->name('public.mfood.receipt');
    Route::get('/mfood/history', [PublicController::class, 'foodHistory'])->name('public.mfood.history');
});

// =========================================================================
// 4. ADMIN ROUTES
// =========================================================================

Route::middleware('auth')->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Movie Management
    Route::get('/movies', [AdminController::class, 'movies'])->name('admin.movies');
    Route::get('/movies/create', [AdminController::class, 'createMovie'])->name('admin.movies.create');
    Route::post('/movies', [AdminController::class, 'storeMovie'])->name('admin.movies.store');
    Route::get('/movies/{id}/edit', [AdminController::class, 'editMovie'])->name('admin.movies.edit');
    Route::put('/movies/{id}', [AdminController::class, 'updateMovie'])->name('admin.movies.update');
    Route::delete('/movies/{id}', [AdminController::class, 'deleteMovie'])->name('admin.movies.delete');

    // Showtime Management
    Route::get('/showtimes', [AdminController::class, 'showtimes'])->name('admin.showtimes');
    Route::get('/showtimes/create', [AdminController::class, 'createShowtime'])->name('admin.showtimes.create');
    Route::post('/showtimes', [AdminController::class, 'storeShowtime'])->name('admin.showtimes.store');
    Route::delete('/showtimes/{id}', [AdminController::class, 'deleteShowtime'])->name('admin.showtimes.delete');

    // Cinema Management
    Route::get('/cinemas', [AdminController::class, 'cinemasList'])->name('admin.cinemas');
    Route::post('/cinemas', [AdminController::class, 'storeCinema'])->name('admin.cinemas.store');
    Route::delete('/cinemas/{id}', [AdminController::class, 'deleteCinema'])->name('admin.cinemas.delete');

    // Booking Management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    Route::put('/bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.bookings.status');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');

    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

    // Foods (m.food)
    Route::get('/foods', [AdminController::class, 'foods'])->name('admin.foods');
    Route::get('/foods/create', [AdminController::class, 'createFood'])->name('admin.foods.create');
    Route::post('/foods', [AdminController::class, 'storeFood'])->name('admin.foods.store');
    Route::get('/foods/{food}/edit', [AdminController::class, 'editFood'])->name('admin.foods.edit');
    Route::put('/foods/{food}', [AdminController::class, 'updateFood'])->name('admin.foods.update');
    Route::delete('/foods/{food}', [AdminController::class, 'deleteFood'])->name('admin.foods.delete');

    // Promo Management
    Route::get('/promos', [AdminController::class, 'promos'])->name('admin.promos');
    Route::get('/promos/create', [AdminController::class, 'createPromo'])->name('admin.promos.create');
    Route::post('/promos', [AdminController::class, 'storePromo'])->name('admin.promos.store');
    Route::get('/promos/{id}/edit', [AdminController::class, 'editPromo'])->name('admin.promos.edit');
    Route::put('/promos/{id}', [AdminController::class, 'updatePromo'])->name('admin.promos.update');
    Route::delete('/promos/{id}', [AdminController::class, 'deletePromo'])->name('admin.promos.delete');
});
