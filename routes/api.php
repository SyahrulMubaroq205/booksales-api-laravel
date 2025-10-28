<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIC
|--------------------------------------------------------------------------
*/

// Cek user (hanya untuk debug, bisa dihapus)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// AUTH ROUTES
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

// ROUTES PUBLIC (tidak butuh login)
Route::apiResource('books', BookController::class)->only(['index', 'show']);
Route::apiResource('authors', AuthorController::class)->only(['index', 'show']);
Route::apiResource('genres', GenreController::class)->only(['index', 'show']);
Route::apiResource('transactions', TransactionController::class)->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| ROUTES CUSTOMER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:api', 'role:customer'])->group(function () {
    // Customer hanya bisa buat transaksi
    Route::apiResource('transactions', TransactionController::class)
        ->only(['store', 'index', 'update']);
});

/*
|--------------------------------------------------------------------------
| ROUTES ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    // CRUD Books
    Route::apiResource('books', BookController::class)
        ->only(['store', 'update', 'destroy']);

    // CRUD Authors
    Route::apiResource('authors', AuthorController::class)
        ->only(['store', 'update', 'destroy']);

    // CRUD Genres
    Route::apiResource('genres', GenreController::class)
        ->only(['store', 'update', 'destroy']);

    // Update & Hapus transaksi (admin bisa kelola transaksi)
    Route::apiResource('transactions', TransactionController::class)
        ->only(['update', 'destroy']);
});
