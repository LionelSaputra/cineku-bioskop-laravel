<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public: Home (Now Playing) & Detail Film
Route::get('/', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

// Auth (Sesi 12): 0. Register, 1. Login + Logout, 2. Forgot, 3. Verification, 4. Confirmation, 5. Reset
Auth::routes(['verify' => true]);

// Default redirect setelah login/register diarahkan ke My Ticket
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Protected (Middleware auth - Sesi 11 & 12): Buy Ticket, Complete, My Ticket, Cancel
Route::middleware('auth')->group(function () {
    Route::post('/movies/{movie}/buy', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}/complete', [TicketController::class, 'complete'])->name('tickets.complete');
    Route::get('/my-tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
});
