<?php

use App\Http\Controllers\Manager\Auth\NewPasswordController;
use App\Http\Controllers\Manager\Auth\PasswordResetLinkController;
use App\Http\Controllers\Manager\Auth\SessionController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\ProfileController;
use App\Http\Controllers\Manager\TeamController;
use App\Http\Middleware\EnsureManagerIsEnabled;
use Illuminate\Support\Facades\Route;

Route::prefix('manager')->name('manager.')->group(function () {

    // Sin sesión de gestor
    Route::middleware('guest:manager')->group(function () {
        Route::get('login', [SessionController::class, 'create'])->name('login');
        Route::post('login', [SessionController::class, 'store']);

        Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('password.email');

        Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.update');
    });

    // Con sesión de gestor (y cuenta habilitada)
    Route::middleware(['auth:manager', EnsureManagerIsEnabled::class])->group(function () {
        Route::post('logout', [SessionController::class, 'destroy'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');

        // Equipo de la plataforma
        Route::get('team', [TeamController::class, 'index'])->name('team.index');
        Route::get('team/create', [TeamController::class, 'create'])->name('team.create');
        Route::post('team', [TeamController::class, 'store'])->name('team.store');
        Route::get('team/{manager}/edit', [TeamController::class, 'edit'])->whereUuid('manager')->name('team.edit');
        Route::put('team/{manager}', [TeamController::class, 'update'])->whereUuid('manager')->name('team.update');
        Route::post('team/{manager}/enable', [TeamController::class, 'enable'])->whereUuid('manager')->name('team.enable');
        Route::post('team/{manager}/disable', [TeamController::class, 'disable'])->whereUuid('manager')->name('team.disable');
        Route::post('team/{manager}/password-reset', [TeamController::class, 'sendPasswordReset'])
            ->middleware('throttle:6,1')
            ->whereUuid('manager')
            ->name('team.password-reset');

        // Perfil propio
        Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [ProfileController::class, 'updatePassword'])
            ->middleware('throttle:6,1')
            ->name('profile.password');

        // La segunda entrega agrega aquí: instituciones, administradores, cupos y autorización de libros.
    });
});
