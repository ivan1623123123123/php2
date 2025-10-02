<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;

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

// Главная страница (с фильтрами)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Каталог товаров (с фильтрами)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Корзина
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Оформление заказа
Route::middleware('auth')->group(function () {
    Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
});

// Профиль
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Панель администратора
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'categories' => \App\Models\Category::all()
        ]);
    })->name('admin.dashboard');

    // CRUD для товаров
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

    // CRUD для категорий
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // CRUD для брендов
    Route::resource('brands', \App\Http\Controllers\Admin\BrandController::class);

    // CRUD для заказов
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);

    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
});

require __DIR__.'/auth.php';