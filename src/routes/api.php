<?php

use App\Core\Infrastructure\Http\Controllers\Api\V1\IncomeController;
use App\Core\Infrastructure\Http\Controllers\Api\V1\OrderController;
use App\Core\Infrastructure\Http\Controllers\Api\V1\SaleController;
use App\Core\Infrastructure\Http\Controllers\Api\V1\StockController;
use App\Core\Infrastructure\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware([ApiKeyMiddleware::class])->group(function () {
    Route::get('/sales', [SaleController::class, 'index']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/stocks', [StockController::class, 'index']);
    Route::get('/incomes', [IncomeController::class, 'index']);
});
