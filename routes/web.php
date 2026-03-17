<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomersController;   
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\OrderItemsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;

// Authentication routes
Route::get('/account', function () {
    
    return view('account.account'); 
})->name('account');

// Xử lý đăng nhập
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Xử lý đăng ký
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/', [ProductsController::class, 'home'])->name('home');

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Đăng xuất
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Lịch sử đơn hàng
    Route::get('/orders/history', [OrdersController::class, 'orderHistory'])
        ->name('orders.history');

    // Trang nhập thông tin khách hàng lần đầu
    Route::get('/customer-info', [CustomerController::class, 'showForm'])->name('customer.info');
    Route::post('/customer-info', [CustomerController::class, 'store'])->name('customer.info.store');

    // Trang hồ sơ khách hàng (đã có thông tin)
    Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
    Route::post('/profile', [CustomerController::class, 'update'])->name('profile.update');

    // Cài đặt tài khoản + đổi mật khẩu
    Route::get('/settings', [AuthController::class, 'showChangePasswordForm'])->name('settings');
    Route::post('/settings/change-password', [AuthController::class, 'changePassword'])->name('settings.change_password');
});


//Admin dashboard
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function ()  {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Categories list view
    Route::resource('categories', CategoriesController::class);

    // Products list view
    Route::resource('products', ProductsController::class);

    // Users list view
    Route::resource('users', UserController::class);

    // Customers list view
    Route::resource('customers', CustomersController::class);

    // Order Items routes
    Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrdersController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/edit', [OrdersController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{id}/update', [OrdersController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{id}', [OrdersController::class, 'destroy'])->name('orders.destroy');
    Route::delete('/orderitems/{id}', [OrderItemsController::class, 'destroy']) ->name('orderitems.destroy');

});

Route::get('/categories-view', function() {
    return view('categories');
})->name('categories.index');


// Product routes
Route::prefix('products')->group(function () {
    // Hot products API
    Route::get('/hot', [ProductsController::class, 'getHotProducts'])->name('products.hot');
    
    // View product detail and track views
    Route::get('/{slug}', [ProductsController::class, 'show'])->name('products.view');
    
    // Original product detail route
    Route::get('/{categorySlug}/{productSlug}', [ProductsController::class, 'customer_showProductDetail'])->name('product.show');
});

Route::get('/products-view', function () {
    return view('products_index');
})->name('products.index');


Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('/add', [CartController::class, 'add']);
    Route::post('/update', [CartController::class, 'update']);
    Route::delete('/remove/{productId}', [CartController::class, 'remove']);
    Route::delete('/clear', [CartController::class, 'clear']);
});

// Simple test page for cart API (test login/session + add)
Route::get('/cart-test', function () {
    return view('cart_test');
})->name('cart.test');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', function () {
        return view('checkout');
    })->name('checkout');

    Route::post('/orders/create-from-cart', [OrdersController::class, 'createFromCart'])->name('order.store');
});