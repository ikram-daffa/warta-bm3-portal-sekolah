<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditorialAgendaController;
use App\Http\Controllers\EditorialCategoryController;
use App\Http\Controllers\EditorialPostController;
use App\Http\Controllers\EditorialReviewController;
use App\Http\Controllers\EditorialUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/agenda', [AgendaController::class, 'index'])->name('agendas.index');
Route::get('/agenda/{agenda}', [AgendaController::class, 'show'])->name('agendas.show');
Route::get('/agenda/{agenda}/kalender.ics', [AgendaController::class, 'downloadIcs'])->name('agendas.ics');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::post('/berita/{post}/komentar', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/komentar/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('/tersimpan', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/berita/{post}/simpan', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');

    Route::post('/agenda/{agenda}/kehadiran', [AgendaController::class, 'rsvp'])->name('agendas.rsvp');

    Route::prefix('redaksi')->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard.index');

        Route::get('/artikel/tulis', [EditorialPostController::class, 'create'])->name('editorial.posts.create');
        Route::post('/artikel', [EditorialPostController::class, 'store'])->name('editorial.posts.store');
        Route::get('/artikel/{post}/sunting', [EditorialPostController::class, 'edit'])->name('editorial.posts.edit');
        Route::put('/artikel/{post}', [EditorialPostController::class, 'update'])->name('editorial.posts.update');
        Route::delete('/artikel/{post}', [EditorialPostController::class, 'destroy'])->name('editorial.posts.destroy');
        Route::post('/artikel/{post}/kurasi', EditorialReviewController::class)->name('editorial.posts.review');

        Route::get('/agenda/buat', [EditorialAgendaController::class, 'create'])->name('editorial.agendas.create');
        Route::post('/agenda', [EditorialAgendaController::class, 'store'])->name('editorial.agendas.store');
        Route::get('/agenda/{agenda}/sunting', [EditorialAgendaController::class, 'edit'])->name('editorial.agendas.edit');
        Route::put('/agenda/{agenda}', [EditorialAgendaController::class, 'update'])->name('editorial.agendas.update');
        Route::post('/agenda/{agenda}/setujui', [EditorialAgendaController::class, 'approve'])->name('editorial.agendas.approve');
        Route::delete('/agenda/{agenda}', [EditorialAgendaController::class, 'destroy'])->name('editorial.agendas.destroy');

        Route::post('/rubrik', [EditorialCategoryController::class, 'store'])->name('editorial.categories.store');
        Route::put('/rubrik/{category}', [EditorialCategoryController::class, 'update'])->name('editorial.categories.update');
        Route::delete('/rubrik/{category}', [EditorialCategoryController::class, 'destroy'])->name('editorial.categories.destroy');

        Route::get('/pengguna', [EditorialUserController::class, 'index'])->name('editorial.users.index');
        Route::post('/pengguna', [EditorialUserController::class, 'store'])->name('editorial.users.store');
        Route::put('/pengguna/{user}/peran', [EditorialUserController::class, 'updateRole'])->name('editorial.users.role');
        Route::delete('/pengguna/{user}', [EditorialUserController::class, 'destroy'])->name('editorial.users.destroy');
    });
});
