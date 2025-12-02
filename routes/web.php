<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\User\UserHomeController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsUser;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\User\GameUserController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController as UserOrderController; // untuk riwayat
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\User\HistoryController;
use App\Http\Controllers\User\GameStoreController;


// Landing page publik
Route::get('/', function () {
    return view('welcome');
});

// Routes Auth (login, register, logout) disediakan oleh Breeze
require __DIR__.'/auth.php';

// Group khusus USER (role = 'user')
Route::middleware(['auth', IsUser::class])->group(function () {
    // Halaman dashboard / home user (misalnya)
    Route::get('/home', [App\Http\Controllers\User\UserHomeController::class, 'index'])
         ->name('home');
Route::get('/user/home', [UserHomeController::class, 'index'])->name('user.home');
         Route::get('/user/home/category/{id}', [UserHomeController::class, 'byCategory'])
     ->name('user.home.byCategory');

    // Daftar semua game
    Route::get('/games', [GameUserController::class, 'index'])
         ->name('user.games.index');

     Route::prefix('user/game_store')->name('user.game_store.')->middleware('auth')->group(function () {
    Route::get('/', [GameStoreController::class, 'index'])->name('index');
});

    // Detail satu game
    Route::get('/games/{game}', [GameUserController::class, 'show'])
         ->name('user.games.show');

    // Route untuk membeli game (POST)
    Route::post('/games/{game}/buy', [OrderController::class, 'store'])
         ->name('orders.store');

    // Daftar game yang sudah dibeli (My Games)
    Route::get('/my-games', [OrderController::class, 'index'])
         ->name('orders.index');


     Route::prefix('user/game_store')->name('user.game_store.')->group(function () {
    Route::get('/', [GameStoreController::class, 'index'])->name('index');
    Route::get('/create', [GameStoreController::class, 'create'])->name('create');
    Route::post('/', [GameStoreController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [GameStoreController::class, 'edit'])->name('edit');
    Route::put('/{id}', [GameStoreController::class, 'update'])->name('update');
    Route::delete('/{id}', [GameStoreController::class, 'destroy'])->name('destroy');
});

  // Menampilkan halaman Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Menambahkan game ke Cart
    Route::post('/cart/add/{game}', [CartController::class, 'add'])->name('cart.add');

    // Hapus item di cart
    Route::delete('/cart/remove/{order}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/history', [HistoryController::class, 'index'])->name('history.index');


    // Checkout / Konfirmasi Pembayaran (form)
    Route::get('/cart/checkout', [CartController::class, 'showCheckoutForm'])->name('cart.checkout.form');

    // Proses checkout (submit)
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Riwayat pesanan (History)
    Route::get('/orders/history', [UserOrderController::class, 'history'])->name('orders.history');

    Route::get('/orders/{order}/pdf', [OrderController::class, 'downloadPdf'])->name('orders.pdf');

    // Halaman untuk mainkan game (setelah lengkap)
    Route::get('/my-games/{game}/play', [GameUserController::class, 'play'])
         ->name('user.games.play');
});

// Group khusus ADMIN (role = 'admin'), prefix /admin
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
   Route::get('/home', [App\Http\Controllers\Admin\AdminHomeController::class, 'index'])->name('admin.home');
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('games', App\Http\Controllers\Admin\GameController::class);

       // Daftar semua transaksi yang perlu di-konfirmasi
    Route::get('/transactions', [AdminOrderController::class, 'index'])->name('admin.transactions.index');

    // Konfirmasi pembayaran
    Route::post('/transactions/{order}/confirm', [AdminOrderController::class, 'confirm'])->name('admin.transactions.confirm');
});
