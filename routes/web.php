<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Public Routes (Bisa diakses siapa saja)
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
| 2. User Routes (Hanya untuk yang sudah Login)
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
| 3. Admin Routes (Hanya untuk Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('admin.profile');

    // Manajemen Produk
    Route::get('/catalog', [AdminController::class, 'index'])->name('admin.catalog');
    Route::post('/product', [AdminController::class, 'store'])->name('admin.store');
    Route::put('/product/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/product/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});

/*
|--------------------------------------------------------------------------
| 4. External Callbacks & Auth
|--------------------------------------------------------------------------
*/
Route::post('/midtrans-callback', [PaymentController::class, 'callback']);

require __DIR__ . '/auth.php';
