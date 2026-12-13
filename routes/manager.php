<?php

use App\Http\Controllers\Manager\Auth\NewPasswordController;
use App\Http\Controllers\Manager\Auth\PasswordResetLinkController;
use App\Http\Controllers\Manager\Auth\SessionController;
use App\Http\Controllers\Manager\CategoryController;
use App\Http\Controllers\Manager\ClientAdminController;
use App\Http\Controllers\Manager\ClientBookController;
use App\Http\Controllers\Manager\ClientController;
use App\Http\Controllers\Manager\ClientSlotController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\EbookController;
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

        /* ---------- Instituciones ---------- */
        Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('clients/create', [ClientController::class, 'create'])->name('clients.create');
        Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
        Route::get('clients/{client}', [ClientController::class, 'show'])->whereUuid('client')->name('clients.show');
        Route::get('clients/{client}/edit', [ClientController::class, 'edit'])->whereUuid('client')->name('clients.edit');
        Route::put('clients/{client}', [ClientController::class, 'update'])->whereUuid('client')->name('clients.update');
        Route::post('clients/{client}/enable', [ClientController::class, 'enable'])->whereUuid('client')->name('clients.enable');
        Route::post('clients/{client}/disable', [ClientController::class, 'disable'])->whereUuid('client')->name('clients.disable');

        // Administradores de una institución
        Route::get('clients/{client}/admins', [ClientAdminController::class, 'index'])->whereUuid('client')->name('clients.admins.index');
        Route::get('clients/{client}/admins/create', [ClientAdminController::class, 'create'])->whereUuid('client')->name('clients.admins.create');
        Route::post('clients/{client}/admins', [ClientAdminController::class, 'store'])->whereUuid('client')->name('clients.admins.store');
        Route::get('clients/{client}/admins/{admin}/edit', [ClientAdminController::class, 'edit'])->whereUuid(['client', 'admin'])->name('clients.admins.edit');
        Route::put('clients/{client}/admins/{admin}', [ClientAdminController::class, 'update'])->whereUuid(['client', 'admin'])->name('clients.admins.update');
        Route::post('clients/{client}/admins/{admin}/enable', [ClientAdminController::class, 'enable'])->whereUuid(['client', 'admin'])->name('clients.admins.enable');
        Route::post('clients/{client}/admins/{admin}/disable', [ClientAdminController::class, 'disable'])->whereUuid(['client', 'admin'])->name('clients.admins.disable');
        Route::post('clients/{client}/admins/{admin}/password-reset', [ClientAdminController::class, 'sendPasswordReset'])
            ->middleware('throttle:6,1')->whereUuid(['client', 'admin'])->name('clients.admins.password-reset');

        // Cupos de repositorio de una institución
        Route::get('clients/{client}/slots', [ClientSlotController::class, 'index'])->whereUuid('client')->name('clients.slots.index');
        Route::post('clients/{client}/slots', [ClientSlotController::class, 'store'])->whereUuid('client')->name('clients.slots.store');
        Route::delete('clients/{client}/slots', [ClientSlotController::class, 'destroyEmpty'])->whereUuid('client')->name('clients.slots.destroy-empty');
        Route::delete('clients/{client}/slots/{slot}', [ClientSlotController::class, 'destroy'])->whereUuid(['client', 'slot'])->name('clients.slots.destroy');

        // Libros autorizados para una institución
        Route::get('clients/{client}/books', [ClientBookController::class, 'index'])->whereUuid('client')->name('clients.books.index');
        Route::put('clients/{client}/books', [ClientBookController::class, 'update'])->whereUuid('client')->name('clients.books.update');

        /* ---------- Catálogo global de libros ---------- */
        Route::get('ebooks', [EbookController::class, 'index'])->name('ebooks.index');
        Route::get('ebooks/create', [EbookController::class, 'create'])->name('ebooks.create');
        Route::post('ebooks', [EbookController::class, 'store'])->name('ebooks.store');
        Route::get('ebooks/{ebook}/file', [EbookController::class, 'file'])->whereUuid('ebook')->name('ebooks.file');
        Route::get('ebooks/{ebook}/download', [EbookController::class, 'download'])->whereUuid('ebook')->name('ebooks.download');
        Route::get('ebooks/{ebook}/edit', [EbookController::class, 'edit'])->whereUuid('ebook')->name('ebooks.edit');
        Route::put('ebooks/{ebook}', [EbookController::class, 'update'])->whereUuid('ebook')->name('ebooks.update');
        Route::post('ebooks/{ebook}/toggle', [EbookController::class, 'toggle'])->whereUuid('ebook')->name('ebooks.toggle');

        // Categorías de libros
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->whereUuid('category')->name('categories.edit');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->whereUuid('category')->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->whereUuid('category')->name('categories.destroy');

        /* ---------- Equipo de la plataforma ---------- */
        Route::get('team', [TeamController::class, 'index'])->name('team.index');
        Route::get('team/create', [TeamController::class, 'create'])->name('team.create');
        Route::post('team', [TeamController::class, 'store'])->name('team.store');
        Route::get('team/{manager}/edit', [TeamController::class, 'edit'])->whereUuid('manager')->name('team.edit');
        Route::put('team/{manager}', [TeamController::class, 'update'])->whereUuid('manager')->name('team.update');
        Route::post('team/{manager}/enable', [TeamController::class, 'enable'])->whereUuid('manager')->name('team.enable');
        Route::post('team/{manager}/disable', [TeamController::class, 'disable'])->whereUuid('manager')->name('team.disable');
        Route::post('team/{manager}/password-reset', [TeamController::class, 'sendPasswordReset'])
            ->middleware('throttle:6,1')->whereUuid('manager')->name('team.password-reset');

        // Perfil propio
        Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [ProfileController::class, 'updatePassword'])
            ->middleware('throttle:6,1')->name('profile.password');
    });
});
