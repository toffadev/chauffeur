<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AvailabilityController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\SettingsController;

use App\Http\Controllers\Client\ReservationController as ClientReservationController;
use App\Http\Controllers\Client\HomeController;

// ----------------------------------------------------------------
// CLIENT (à développer plus tard)
// ----------------------------------------------------------------
// ─── Routes client ────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/reservation', [ClientReservationController::class, 'index'])
    ->name('reservation.index');

// Étape 2 : formulaire de réservation (page séparée)
Route::get('/reservation/{availability}/booking', [ClientReservationController::class, 'booking'])
    ->name('reservation.booking');

Route::post('/reservation', [ClientReservationController::class, 'store'])
    ->name('reservation.store');

// Calcul dynamique du montant (AJAX, pour tarif distance)
Route::post('/reservation/calcul-montant', [ReservationController::class, 'calculMontant'])
    ->name('reservation.calcul_montant');

// Retour Stripe
Route::get('/reservation/success', [ClientReservationController::class, 'success'])
    ->name('reservation.success');

Route::get('/reservation/cancel', [ClientReservationController::class, 'cancel'])
    ->name('reservation.cancel');

Route::get('/reservation/confirmation/{reservation}', [ClientReservationController::class, 'confirmation'])
    ->name('reservation.confirmation');

// Reçu PDF
Route::get('/reservation/confirmation/{reservation}/pdf', [ClientReservationController::class, 'downloadPdf'])
    ->name('reservation.pdf');

Route::post('/webhook/stripe', [ClientReservationController::class, 'handleStripeWebhook'])
    ->name('webhook.stripe');

Route::post('/api/calcul-itineraire', [ClientReservationController::class, 'calculItineraire'])
    ->name('api.itineraire');

Route::get('/api/slots', [ClientReservationController::class, 'slots'])
    ->name('api.slots');

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// ----------------------------------------------------------------
// ADMIN – Authentification (accessible sans être connecté)
// ----------------------------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ----------------------------------------------------------------
    // ADMIN – Pages protégées
    // ----------------------------------------------------------------
    Route::middleware(['auth', 'admin'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Avant ta ligne Route::resource('availabilities', ...)
        Route::get('availabilities/calendar-feed', [AvailabilityController::class, 'calendarFeed'])
            ->name('availabilities.calendar-feed');

        Route::resource('availabilities', AvailabilityController::class)
            ->except(['show']);

        Route::get('reservations',               [ReservationController::class, 'index'])->name('reservations.index');
        Route::get('reservations/{id}',          [ReservationController::class, 'show'])->name('reservations.show');
        Route::patch('reservations/{id}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');

        Route::get('driver/edit',   [DriverController::class, 'edit'])->name('driver.edit');
        Route::put('driver/update', [DriverController::class, 'update'])->name('driver.update');

        Route::get('settings', [SettingsController::class, 'index'])->name('settings');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
