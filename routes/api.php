<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Controller API
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\DonatApiController;
use App\Http\Controllers\Api\TransactionController as ApiTransactionController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerServiceController;

Route::post('customer-service', [CustomerServiceController::class, 'store']);

// ===============================
// MIDTRANS API
// ===============================

Route::post('/midtrans/notification', [ApiTransactionController::class, 'notification']);

// ===============================
// DATA API
// ===============================
Route::get('/categories', [CategoryApiController::class, 'index']);
Route::get('/donats', [DonatApiController::class, 'index']);
Route::get('/donats/{id}', [DonatApiController::class, 'show']);


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/transactions', [ApiTransactionController::class, 'store']);
    Route::get('/transactions', [ApiTransactionController::class, 'index']);
    Route::get('/transactions/{id}', [ApiTransactionController::class, 'show']);

});

Route::post('/register-user', [CustomerController::class, 'registerUser']);

Route::post('/update-profile', [CustomerController::class, 'updateProfile']);
Route::middleware('auth:sanctum')->post('/update-profile', [CustomerController::class, 'updateProfile']);

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/transactions/{id}/received', [TransactionController::class, 'markAsReceived']);
    Route::put('/transactions/{id}/cancelled', [TransactionController::class, 'markAsCancelled']);
});

