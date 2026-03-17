<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrdersController;
use Illuminate\Session\Middleware\StartSession;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::prefix('products')->group(function () {
    Route::get('/', [ProductsController::class, 'customer_index']);  // filter, sort
    Route::get('/{categorySlug}/{productSlug}', [ProductsController::class, 'customer_show']);
});

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoriesController::class, 'customer_index']);         // /categories
    Route::get('/id/{id}', [CategoriesController::class, 'customer_showById']);  // /categories/{id}
    Route::get('/{slug}', [CategoriesController::class, 'customer_showBySlug']); // /categories/{slug}
});

// Route::prefix('cart')->group(function () {
//     Route::get('/', [CartController::class, 'index']);
//     Route::post('/add', [CartController::class, 'add']);
//     Route::patch('/update', [CartController::class, 'update']);
//     Route::delete('/remove/{productId}', [CartController::class, 'remove']);
//     Route::delete('/clear', [CartController::class, 'clear']);
// });



// Route::middleware([StartSession::class])->prefix('cart')->group(function () {
//      Route::get('/', [CartController::class, 'index']);
//     Route::post('/add', [CartController::class, 'add']);
//     Route::patch('/update', [CartController::class, 'update']);
//     Route::delete('/remove/{productId}', [CartController::class, 'remove']);
//     Route::delete('/clear', [CartController::class, 'clear']);
// });

