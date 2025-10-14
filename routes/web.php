<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OpinionController;
use App\Http\Controllers\AuthController;

// ===================
// AUTH
// ===================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// ===================
// HALAMAN UTAMA
// ===================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===================
// BUKU
// ===================
// Publik bisa melihat daftar buku
Route::get('/books', [BookController::class, 'index'])->name('books.index');

// Admin bisa CRUD buku
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

// ===================
// LAPORAN PENELITIAN
// ===================
// Publik bisa melihat laporan
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// Admin bisa CRUD laporan
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
});

// ===================
// OPINI
// ===================
// Publik bisa melihat daftar opini
Route::get('/opinions', [OpinionController::class, 'index'])->name('opinions.index');

// Route ini HARUS diletakkan sebelum {opinion}
Route::middleware('auth')->group(function () {
    Route::get('/opinions/create', [OpinionController::class, 'create'])->name('opinions.create');
    Route::post('/opinions', [OpinionController::class, 'store'])->name('opinions.store');
    Route::get('/opinions/{opinion}/edit', [OpinionController::class, 'edit'])->name('opinions.edit');
    Route::put('/opinions/{opinion}', [OpinionController::class, 'update'])->name('opinions.update');
});

// Publik bisa melihat detail opini
Route::get('/opinions/{opinion}', [OpinionController::class, 'show'])->name('opinions.show');

// Admin bisa menghapus opini
Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::delete('/opinions/{opinion}', [OpinionController::class, 'destroy'])->name('opinions.destroy');
});

// ===================
// JURNAL (Link eksternal)
// ===================
Route::view('/journals', 'journals')->name('journals');

// ===================
// TEST HALAMAN ADMIN SAJA
// ===================
Route::get('/admin-only', function () {
    return 'Anda adalah admin.';
})->middleware(['auth', \App\Http\Middleware\IsAdmin::class]);
