<?php
use App\Http\Controllers\Api\MenuItemController;
use Illuminate\Support\Facades\Route;

Route::prefix('menu-items')->group(function () {
    Route::get('/', [MenuItemController::class, 'index']);
    Route::post('/', [MenuItemController::class, 'store']);
    Route::get('/{menuItem}', [MenuItemController::class, 'show']);
    Route::put('/{menuItem}', [MenuItemController::class, 'update']);
    Route::patch('/{menuItem}', [MenuItemController::class, 'update']);
    Route::delete('/{menuItem}', [MenuItemController::class, 'destroy']);
    Route::get('/category/{category}', [MenuItemController::class, 'getByCategory']);
});