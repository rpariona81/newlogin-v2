<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RequestController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CatalogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', DashboardController::class)->name('dashboard');

    // Solicitudes de nuevos usuarios
    Route::get('requests', [RequestController::class, 'index'])->name('requests.index');
    Route::post('requests/{user}/approve', [RequestController::class, 'approve'])->whereUuid('user')->name('requests.approve');
    Route::post('requests/{user}/reject', [RequestController::class, 'reject'])->whereUuid('user')->name('requests.reject');

    // Usuarios aprobados
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class, 'edit'])->whereUuid('user')->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->whereUuid('user')->name('users.update');
    Route::post('users/{user}/enable', [UserController::class, 'enable'])->whereUuid('user')->name('users.enable');
    Route::post('users/{user}/disable', [UserController::class, 'disable'])->whereUuid('user')->name('users.disable');
    Route::post('users/{user}/password-reset', [UserController::class, 'sendPasswordReset'])->whereUuid('user')->name('users.password-reset');

    // ----- Catálogo (pegar DENTRO del grupo admin de routes/admin.php) -----
    Route::get('catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('catalog/{ebook}', [CatalogController::class, 'show'])->whereUuid('ebook')->name('catalog.show');
    Route::get('catalog/{ebook}/edit', [CatalogController::class, 'edit'])->whereUuid('ebook')->name('catalog.edit');
    Route::put('catalog/{ebook}', [CatalogController::class, 'update'])->whereUuid('ebook')->name('catalog.update');
});
