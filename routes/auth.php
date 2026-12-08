<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

// Raíz: según el rol envía a /admin o /user; si no hay sesión, al login.
Route::get('/', function () {
    $guard = auth()->user()?->guardName();

    return $guard ? redirect('/' . $guard) : redirect()->route('login');
})->name('home');

Route::middleware('guest', 'prevent-back-history')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth', 'prevent-back-history')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Paneles por rol (marcadores: reemplázalos por tus controladores reales)
|--------------------------------------------------------------------------
*/
/*Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => 'Panel de administración')->name('dashboard');
});*/

/*Route::middleware(['auth', 'prevent-back-history', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/', fn () => 'Panel de usuario')->name('dashboard');
});*/


