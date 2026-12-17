<?php

use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\ReaderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {

    // /user = catálogo de lectura
    Route::get('/', [CatalogController::class, 'index'])->name('catalog');

    // Libros del catálogo global autorizados para la institución
    Route::get('ebooks/{ebook}', [ReaderController::class, 'showEbook'])->whereUuid('ebook')->name('ebooks.show');
    Route::get('ebooks/{ebook}/file', [ReaderController::class, 'ebookFile'])->whereUuid('ebook')->name('ebooks.file');
    Route::get('ebooks/{ebook}/download', [ReaderController::class, 'ebookDownload'])->whereUuid('ebook')->name('ebooks.download');

    // Documentos del repositorio de la institución
    Route::get('documents/{repository}', [ReaderController::class, 'showDocument'])->whereUuid('repository')->name('documents.show');
    Route::get('documents/{repository}/file', [ReaderController::class, 'documentFile'])->whereUuid('repository')->name('documents.file');
    Route::get('documents/{repository}/download', [ReaderController::class, 'documentDownload'])->whereUuid('repository')->name('documents.download');

    // Perfil
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('profile.password');
});
