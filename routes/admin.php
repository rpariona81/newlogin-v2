<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RequestController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\RepositoryController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ClientInfoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'prevent-back-history', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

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
    Route::get('catalog/{ebook}/file', [CatalogController::class, 'file'])->whereUuid('ebook')->name('catalog.file');
    Route::get('catalog/{ebook}/download', [CatalogController::class, 'download'])->whereUuid('ebook')->name('catalog.download');
    Route::get('catalog/{ebook}/edit', [CatalogController::class, 'edit'])->whereUuid('ebook')->name('catalog.edit');
    Route::put('catalog/{ebook}', [CatalogController::class, 'update'])->whereUuid('ebook')->name('catalog.update');

    // ----- Programas (pegar DENTRO del grupo admin de routes/admin.php) -----
    Route::get('programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('programs/create', [ProgramController::class, 'create'])->name('programs.create');
    Route::post('programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::get('programs/{program}/edit', [ProgramController::class, 'edit'])->whereUuid('program')->name('programs.edit');
    Route::put('programs/{program}', [ProgramController::class, 'update'])->whereUuid('program')->name('programs.update');
    Route::delete('programs/{program}', [ProgramController::class, 'destroy'])->whereUuid('program')->name('programs.destroy');

    // ----- Repositorios (pegar DENTRO del grupo admin de routes/admin.php) -----
    Route::get('repositories', [RepositoryController::class, 'index'])->name('repositories.index');
    Route::get('repositories/{repository}', [RepositoryController::class, 'show'])->whereUuid('repository')->name('repositories.show');
    Route::get('repositories/{repository}/edit', [RepositoryController::class, 'edit'])->whereUuid('repository')->name('repositories.edit');
    Route::put('repositories/{repository}', [RepositoryController::class, 'update'])->whereUuid('repository')->name('repositories.update');
    Route::get('repositories/{repository}/file', [RepositoryController::class, 'file'])->whereUuid('repository')->name('repositories.file');
    Route::get('repositories/{repository}/download', [RepositoryController::class, 'download'])->whereUuid('repository')->name('repositories.download');

    // ----- Perfil (pegar DENTRO del grupo admin de routes/admin.php) -----
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('profile.password');

    // ----- Información de la institución (pegar DENTRO del grupo admin de routes/admin.php) -----
    Route::get('institution', ClientInfoController::class)->name('institution');
});
