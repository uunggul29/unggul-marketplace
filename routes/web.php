<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CategoryController; // Perbaikan namespace
use App\Http\Controllers\Admin\UserController;     // Perbaikan namespace
use App\Http\Controllers\PaymentController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/catalog', [AdminController::class, 'index'])->name('catalog');
Route::get('/catalog/{id}', function ($id) {
    $product = Product::findOrFail($id);
    return view('catalog-detail', compact('product'));
})->name('catalog.show');

Route::get('/about', function () {
    return view('about');
})->name('about');


/*
|--------------------------------------------------------------------------
| 2. User Routes (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile.index');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [PaymentController::class, 'indexCart'])->name('cart.index');
    Route::post('/cart/add/{id}', [PaymentController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [PaymentController::class, 'removeFromCart'])->name('cart.remove');

    Route::post('/checkout', [PaymentController::class, 'checkout'])->name('checkout.process');
    Route::get('/pembayaran-sukses', [PaymentController::class, 'success'])->name('payment.success');
});


/*
|--------------------------------------------------------------------------
| 3. Admin Routes (Admin Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('profile');

    // Manajemen Produk (Menggunakan AdminController)
    Route::get('/catalog', [AdminController::class, 'index'])->name('catalog');
    Route::post('/product', [AdminController::class, 'store'])->name('store');
    Route::put('/product/{id}', [AdminController::class, 'update'])->name('update');
    Route::delete('/product/{id}', [AdminController::class, 'destroy'])->name('destroy');

    // Manajemen Pengguna (Menggunakan UserController)
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Manajemen Kategori (Menggunakan CategoryController)
    Route::get('/categories', [CategoryController::class, 'index'])->name('category');
    Route::post('/categories', [CategoryController::class, 'store'])->name('category.store');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
});


/*
|--------------------------------------------------------------------------
| 4. External Callbacks & Auth
|--------------------------------------------------------------------------
*/
Route::post('/midtrans-callback', [PaymentController::class, 'callback']);

require __DIR__ . '/auth.php';
