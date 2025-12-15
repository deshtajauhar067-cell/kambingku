<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SellerProductController;
use App\Http\Controllers\SellerOrderController;

// HOME
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Redirect role after login
Route::get('/redirect-role', function () {
    $user = auth()->user();
    if (!$user) return redirect()->route('home');

    if ($user->role === 'admin') return redirect()->route('admin.dashboard');
    if ($user->role === 'seller') return redirect()->route('seller.dashboard');
    return redirect()->route('buyer.dashboard');
})->middleware('auth');

// PUBLIC PRODUCTS
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// PUBLIC PAGES
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');

// CONTACT SEND
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// Universal Dashboard Redirect (FIX REGISTER ERROR)
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) return redirect()->route('home');
    if ($user->role === 'admin') return redirect()->route('admin.dashboard');
    if ($user->role === 'seller') return redirect()->route('seller.dashboard');

    return redirect()->route('buyer.dashboard');
})->middleware('auth')->name('dashboard');


// =========================
// BUYER
// =========================
Route::middleware(['auth', 'role:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'buyer'])->name('dashboard');

        // Checkout form
        Route::get('/checkout/{product}', [TransactionController::class, 'checkoutForm'])
            ->name('checkout.form');

        // Proses checkout
        Route::post('/checkout/{product}', [TransactionController::class, 'checkoutProcess'])
            ->name('checkout.process');

        // Riwayat order
        Route::get('/orders', [TransactionController::class, 'index'])
            ->name('orders');
    });


// =========================
// ADMIN
// =========================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('products', ProductController::class);
        Route::get('/contact', [ContactController::class, 'adminIndex'])->name('contact');
    });


// =========================
// SELLER
// =========================
Route::middleware(['auth', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

           Route::get('/invoice/{order}/download',
            [InvoiceController::class, 'download']
        )->name('invoice.download');
        
        Route::get('/dashboard', [DashboardController::class, 'seller'])->name('dashboard');

        // LIST ORDER
        Route::get('/orders', [SellerOrderController::class, 'index'])
            ->name('orders.index');

        // DETAIL ORDER
        Route::get('/orders/{order}', [SellerOrderController::class, 'show'])
            ->name('orders.show');

        // UPDATE STATUS
        Route::put('/orders/{order}', [SellerOrderController::class, 'update'])
            ->name('orders.update');

        // AJAX NOTIFIKASI
        Route::get('/notifications/orders', [SellerOrderController::class, 'notifications'])
            ->name('notifications.orders');

        Route::resource('products', SellerProductController::class)->except(['show']);
    });



// PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
