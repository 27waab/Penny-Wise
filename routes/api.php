<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::bind('transaction', function ($value) {
    return request()->user()
        ->transaction()
        ->findOrFail($value);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    // Transactions
    Route::apiResource('transactions', TransactionsController::class);
});