<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'index'])->name('index');
Route::post('/', [UserController::class, 'prosesData'])->name('prosesData');


//AUTHCHECK DIGUNAKAN UNTUK CHECK PERSETUJUAN ROLE DI BAGIAN bootstrap/app.php
Route::middleware(['auth', 'AuthCheck:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    // Route::get('book', [BookController::class, 'index'])->name('book.index');
});

Route::middleware(['auth', 'AuthCheck:kasir'])->group(function () {
    Route::get('/kasir/dashboard', function () {
        return view('kasir.dashboard');
    })->name('kasir.dashboard');
    // Route::get('book', [BookController::class, 'index'])->name('book.index');
});

Route::middleware(['auth', 'AuthCheck:owner'])->group(function () {
    Route::get('/owner/dashboard', function () {
        return view('owner.dashboard');
    })->name('owner.dashboard');
    // Route::get('book', [BookController::class, 'index'])->name('book.index');
});

Route::post('/logout', [UserController::class, 'logout'])->name('logout');
