<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/Contact', function () {
    return view('Contact');
});

Route::get('/About', function () {
    return view('About');
});

Route::get('/dashboard', function () {
    $bookings = \App\Models\Booking::where('user_id', Auth::id())
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact('bookings'));
})->middleware(['auth', 'verified'])->name('dashboard');


// ========================================
// BOOKING
// ========================================

Route::get('/booking', [BookingController::class, 'create'])
    ->name('booking.create');

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::get('/bookings', [BookingController::class, 'index'])
    ->name('booking.index');


// ========================================
// AUTH-ONLY ROUTES
// ========================================

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Activity
    Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');

});
/*
|--------------------------------------------------------------------------
| KONTAK
|--------------------------------------------------------------------------
*/

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

require __DIR__.'/auth.php';