<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect('/admin');
        } else {
            return redirect('/peminjaman');
        }
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect('/admin');
    } else {
        return redirect('/peminjaman');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Peminjaman routes for users only
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/test-nav', function() {
        return view('test-nav');
    })->name('peminjaman.test');
    Route::get('/peminjaman/barang/{id}', [PeminjamanController::class, 'show'])->name('peminjaman.detail');
    Route::get('/peminjaman/show/{id}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::get('/peminjaman/cart', [PeminjamanController::class, 'cart'])->name('peminjaman.cart');
    Route::get('/peminjaman/cart/count', [PeminjamanController::class, 'cartCount'])->name('peminjaman.cart.count');
    Route::post('/peminjaman/cart/add', [PeminjamanController::class, 'addToCart'])->name('peminjaman.cart.add');
    Route::delete('/peminjaman/cart/{id}', [PeminjamanController::class, 'removeFromCart'])->name('peminjaman.cart.remove');
    Route::get('/peminjaman/checkout', [PeminjamanController::class, 'checkout'])->name('peminjaman.checkout');
    Route::post('/peminjaman/checkout', [PeminjamanController::class, 'processCheckout'])->name('peminjaman.checkout.process');
    Route::get('/peminjaman/success/{id}', [PeminjamanController::class, 'success'])->name('peminjaman.success');
    Route::get('/peminjaman/orders', [PeminjamanController::class, 'myOrders'])->name('peminjaman.orders');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Custom logout route to clear all sessions
Route::post('/custom-logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    
    return redirect('/');
})->middleware('auth')->name('custom.logout');

require __DIR__.'/auth.php';
