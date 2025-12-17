<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Orders
Route::prefix('orders')->group(function () {
    Route::get('/', [App\Http\Controllers\OrderController::class, 'index']);
    Route::post('/', [App\Http\Controllers\OrderController::class, 'store']);
    Route::get('/{id}', [App\Http\Controllers\OrderController::class, 'show']);
    Route::patch('/{id}/status', [App\Http\Controllers\OrderController::class, 'updateStatus']);
});

// Payments
Route::prefix('payments')->group(function () {
    Route::get('/', [App\Http\Controllers\PaymentController::class, 'index']);
    Route::post('/', [App\Http\Controllers\PaymentController::class, 'store']);
    Route::get('/{id}', [App\Http\Controllers\PaymentController::class, 'show']);
    Route::patch('/{id}/refund', [App\Http\Controllers\PaymentController::class, 'refund']);
});

// Receipts
Route::prefix('receipts')->group(function () {
    Route::get('/payment/{paymentId}', [App\Http\Controllers\ReceiptController::class, 'generateByPayment']);
    Route::get('/order/{orderId}', [App\Http\Controllers\ReceiptController::class, 'generateByOrder']);
    Route::get('/print/{paymentId}', [App\Http\Controllers\ReceiptController::class, 'printReceipt']);
});
