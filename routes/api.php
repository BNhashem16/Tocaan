<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

Route::prefix('v1')->group(function () {
    // Public authentication routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->name('api.v1.auth.register');
        Route::post('login', [AuthController::class, 'login'])->name('api.v1.auth.login');
    });

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth routes
        Route::prefix('auth')->group(function () {
            Route::post('logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');
            Route::get('me', [AuthController::class, 'me'])->name('api.v1.auth.me');
        });

        // Order routes
        Route::apiResource('orders', OrderController::class)->names([
            'index' => 'api.v1.orders.index',
            'store' => 'api.v1.orders.store',
            'show' => 'api.v1.orders.show',
            'update' => 'api.v1.orders.update',
            'destroy' => 'api.v1.orders.destroy',
        ]);

        // Payment routes
        Route::get('payments', [PaymentController::class, 'index'])->name('api.v1.payments.index');
        Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('api.v1.payments.show');
        Route::get('orders/{order}/payments', [PaymentController::class, 'orderPayments'])->name('api.v1.orders.payments.index');
        Route::post('orders/{order}/payments', [PaymentController::class, 'store'])->name('api.v1.orders.payments.store');
    });
});
