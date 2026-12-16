<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerTicketController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Guest Routes (Public)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

Route::get('/ticket/shared/{transaction}', [TicketController::class, 'show'])
    ->name('ticket.shared')
    ->middleware('signed');

Route::get('/my-tickets', [TicketController::class, 'myTickets'])
    ->name('ticket.mine');

Route::get('/e-ticket', [CustomerTicketController::class, 'show'])
    ->name('ticket.customer');

// Authenticated Receptionist Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('events.index');
    })->name('dashboard');

    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/verify', [ScannerController::class, 'verify'])->name('scanner.verify');

    Route::get('/events/trash', [EventController::class, 'trash'])->name('events.trash');
    Route::put('/events/{id}/restore', [EventController::class, 'restore'])->name('events.restore');
    Route::delete('/events/{id}/force-delete', [EventController::class, 'forceDelete'])->name('events.force-delete');

    Route::resource('events', EventController::class);

    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{transaction}', [BookingController::class, 'invoice'])->name('bookings.invoice');
    Route::post('/bookings/{transaction}/pay-success', [BookingController::class, 'paymentSuccess'])->name('bookings.pay-success');

    Route::delete('/tickets/{ticket}', [TicketController::class, 'cancel'])->name('tickets.cancel');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';