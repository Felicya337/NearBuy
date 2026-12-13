
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerHomeController;
use App\Http\Controllers\BuyerOrderController;
use App\Http\Controllers\BuyerProductController;
use App\Http\Controllers\BuyerStoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Partner\ProfileController;
use App\Http\Controllers\Partner\RestockController;
use App\Http\Controllers\PartnerDashboardController;
use App\Http\Controllers\PartnerOrderController;
use App\Http\Controllers\PartnerProductController;
use App\Http\Controllers\Buyer\RestockRequestController;
use App\Http\Controllers\VerifyEmailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Registrasi
    Route::get('/daftar', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/daftar', [AuthController::class, 'register'])
        ->middleware('throttle:10,1');


    // Login
    Route::get('/masuk', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/masuk', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');


    // Verifikasi email
    Route::get('/verifikasi-email', [VerifyEmailController::class, 'show'])
        ->name('verification.notice');

    Route::post('/verifikasi-email', [VerifyEmailController::class, 'verify'])
        ->name('verification.verify')
        ->middleware('throttle:10,1');

    Route::post('/verifikasi-email/kirim-ulang', [VerifyEmailController::class, 'resend'])
        ->name('verification.resend')
        ->middleware('throttle:3,1');


    // Lupa kata sandi
    Route::get('/lupa-kata-sandi', [PasswordResetController::class, 'showForgot'])
        ->name('password.request');

    Route::post('/lupa-kata-sandi', [PasswordResetController::class, 'sendCode'])
        ->name('password.email')
        ->middleware('throttle:5,1');


    // Reset kata sandi
    Route::get('/reset-kata-sandi', [PasswordResetController::class, 'showReset'])
        ->name('password.reset.form');

    Route::post('/reset-kata-sandi', [PasswordResetController::class, 'reset'])
        ->name('password.update')
        ->middleware('throttle:5,1');

    Route::post('/reset-kata-sandi/kirim-ulang', [PasswordResetController::class, 'resend'])
        ->name('password.resend')
        ->middleware('throttle:3,1');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard pengarah berdasarkan role pengguna
    Route::get('/dashboard', function (Request $request) {
        return redirect()->route(
            $request->user()->dashboardRoute()
        );
    })->name('dashboard');


    // Logout
    Route::post('/keluar', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | Chat API
    |--------------------------------------------------------------------------
    */

    Route::prefix('chat')->name('chat.')->group(function () {

        Route::get('/ringkasan', [ChatController::class, 'conversations'])
            ->name('list');

        Route::get('/{conversation}/pesan', [ChatController::class, 'messages'])
            ->whereNumber('conversation')
            ->name('messages');

        Route::post('/{conversation}/pesan', [ChatController::class, 'send'])
            ->whereNumber('conversation')
            ->middleware('throttle:60,1')
            ->name('send');
    });


    /*
    |--------------------------------------------------------------------------
    | Buyer Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:buyer')
        ->prefix('pembeli')
        ->name('buyer.')
        ->group(function () {

            // Beranda pembeli
            Route::get('/', [BuyerHomeController::class, 'index'])
                ->name('dashboard');


            // Chat
            Route::get('/chat', [ChatController::class, 'index'])
                ->name('chat');

            Route::get('/chat/mulai/{partner}', [ChatController::class, 'start'])
                ->whereNumber('partner')
                ->name('chat.start');


            // Detail produk
            Route::get('/produk/{product}', [BuyerProductController::class, 'show'])
                ->whereNumber('product')
                ->name('products.show');


            // Keranjang belanja
            Route::get('/keranjang', [CartController::class, 'index'])
                ->name('cart');

            Route::post('/keranjang', [CartController::class, 'store'])
                ->name('cart.store');

            Route::patch('/keranjang/{item}', [CartController::class, 'update'])
                ->whereNumber('item')
                ->name('cart.update');

            Route::delete('/keranjang/{item}', [CartController::class, 'destroy'])
                ->whereNumber('item')
                ->name('cart.destroy');


            // Pesanan pembeli
            Route::get('/pesanan', [BuyerOrderController::class, 'index'])
                ->name('orders');

            Route::post('/pesanan', [BuyerOrderController::class, 'store'])
                ->name('orders.store');

            Route::post('/pesanan/{order}/batal', [BuyerOrderController::class, 'cancel'])
                ->whereNumber('order')
                ->name('orders.cancel');


            // Halaman toko
            Route::get('/toko/{store}', [BuyerStoreController::class, 'show'])
                ->whereNumber('store')
                ->name('stores.show');


            /*
            |--------------------------------------------------------------------------
            | Restock & Notifikasi Pembeli
            |--------------------------------------------------------------------------
            */

            Route::post('/produk/{product}/restock', [RestockRequestController::class, 'store'])
                ->whereNumber('product')
                ->name('restock.store');

            Route::get('/notifikasi', [RestockRequestController::class, 'notifications'])
                ->name('notifications');


            // TODO: Riwayat transaksi
            // TODO: Profil pembeli
        });


    /*
    |--------------------------------------------------------------------------
    | Partner Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:partner')
        ->prefix('mitra')
        ->name('partner.')
        ->group(function () {

            // Dashboard mitra
            Route::get('/', [PartnerDashboardController::class, 'index'])
                ->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | Dashboard Export & Profil Mitra
            |--------------------------------------------------------------------------
            */

            // Export dashboard (PDF / Excel)
            Route::get('/dashboard/export/{format}', [PartnerDashboardController::class, 'export'])
                ->whereIn('format', ['pdf', 'excel'])
                ->name('dashboard.export');


            // Profil mitra
            Route::get('/profil', [ProfileController::class, 'edit'])
                ->name('profile');

            Route::put('/profil', [ProfileController::class, 'update'])
                ->name('profile.update');


            /*
            |--------------------------------------------------------------------------
            | Partner Product Management
            |--------------------------------------------------------------------------
            */

            // Daftar produk
            Route::get('/produk', [PartnerProductController::class, 'index'])
                ->name('products');

            // Form tambah produk
            Route::get('/produk/tambah', [PartnerProductController::class, 'create'])
                ->name('products.create');

            // Pembaruan stok massal
            Route::put('/produk/stok-massal', [PartnerProductController::class, 'bulkUpdate'])
                ->name('products.bulk');

            // Simpan produk baru
            Route::post('/produk', [PartnerProductController::class, 'store'])
                ->name('products.store');

            // Form edit produk
            Route::get('/produk/{id}/edit', [PartnerProductController::class, 'edit'])
                ->whereNumber('id')
                ->name('products.edit');

            // Perbarui produk
            Route::put('/produk/{id}', [PartnerProductController::class, 'update'])
                ->whereNumber('id')
                ->name('products.update');

            // Hapus produk
            Route::delete('/produk/{id}', [PartnerProductController::class, 'destroy'])
                ->whereNumber('id')
                ->name('products.destroy');


            /*
            |--------------------------------------------------------------------------
            | Notifikasi Restock
            |--------------------------------------------------------------------------
            */

            Route::get('/restock', [RestockController::class, 'index'])
                ->name('restock');

            Route::post('/restock/kirim-semua', [RestockController::class, 'sendAll'])
                ->name('restock.send_all');

            Route::post('/restock/{id}/kirim', [RestockController::class, 'send'])
                ->whereNumber('id')
                ->name('restock.send');


            /*
            |--------------------------------------------------------------------------
            | Chat & Pesanan
            |--------------------------------------------------------------------------
            */

            // Halaman chat mitra
            Route::get('/chat', [ChatController::class, 'index'])
                ->name('chat');

            // Pengelolaan pesanan masuk
            Route::get('/pesanan', [PartnerOrderController::class, 'index'])
                ->name('orders');

            Route::patch('/pesanan/{order}', [PartnerOrderController::class, 'update'])
                ->whereNumber('order')
                ->name('orders.update');
        });
});
