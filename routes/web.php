<?php

use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\Store\AccountController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// ─── Pages ────────────────────────────────────────────────────────────────────
Route::get('/', [WebController::class, 'home'])->name('home');
Route::get('/about', [WebController::class, 'about'])->name('about');
Route::get('/philosophy', [WebController::class, 'philosophy'])->name('philosophy');
Route::get('/ritual', [WebController::class, 'ritual'])->name('ritual');
Route::get('/terms', [WebController::class, 'terms'])->name('terms');
Route::get('/privacy', [WebController::class, 'privacy'])->name('privacy');
Route::get('/contact', [WebController::class, 'contact'])->name('contact');
Route::post('/contact', [WebController::class, 'contactPost'])->name('contact.post')->middleware('throttle:6,1');

// ─── Shop ─────────────────────────────────────────────────────────────────────
Route::get('/products', [WebController::class, 'products'])->name('products');
Route::get('/product', [WebController::class, 'product'])->name('product');
Route::get('/cart', [WebController::class, 'cart'])->name('cart');
Route::post('/cart/quote', [CheckoutController::class, 'quote'])->name('cart.quote')->middleware('throttle:60,1');

// Uploaded images (stored in the database)
Route::get('/media/{id}', function (int $id) {
    $media = DB::table('media')->find($id);
    abort_unless($media, 404);

    return response(base64_decode($media->data), 200, [
        'Content-Type' => $media->mime,
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->whereNumber('id')->name('media');

// ─── Sign in / sign up ────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AccountController::class, 'showLogin'])->name('login');
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/register', [AccountController::class, 'showRegister'])->name('register');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:8,1');
    Route::get('/forgot-password', [AccountController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AccountController::class, 'sendCode'])->name('password.email')->middleware('throttle:3,10');
    Route::get('/reset-password', [AccountController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AccountController::class, 'reset'])->name('password.update')->middleware('throttle:8,10');
});

Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/auth/facebook', [SocialAuthController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [SocialAuthController::class, 'handleFacebookCallback'])->name('auth.facebook.callback');

// ─── Signed-in customers ──────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    Route::get('/profile', [AccountController::class, 'account'])->name('account');
    Route::put('/profile', [AccountController::class, 'update'])->name('account.update');
    Route::put('/profile/password', [AccountController::class, 'password'])->name('account.password');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('throttle:10,1');
    Route::get('/orders/{order}', [CheckoutController::class, 'order'])->name('orders.show');
    Route::post('/orders/{order}/verify', [CheckoutController::class, 'verify'])->name('orders.verify');
    Route::post('/orders/{order}/cancel', [CheckoutController::class, 'cancel'])->name('orders.cancel');
    Route::post('/products/{product}/reviews', [CheckoutController::class, 'review'])->name('reviews.store')->middleware('throttle:6,1');
});

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/login', '/login')->name('login');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [WebController::class, 'adminDashboard'])->name('dashboard');
        Route::redirect('/dashboard', '/admin');
        Route::get('/products', [WebController::class, 'adminProducts'])->name('products');
        Route::get('/orders', [WebController::class, 'adminOrders'])->name('orders');
        Route::get('/users', [WebController::class, 'adminUsers'])->name('users');
        Route::get('/reviews', [WebController::class, 'adminReviews'])->name('reviews');
        Route::get('/categories', [WebController::class, 'adminCategories'])->name('categories');
        Route::get('/coupons', [WebController::class, 'adminCoupons'])->name('coupons');
        Route::get('/banners', [WebController::class, 'adminBanners'])->name('banners');
        Route::get('/subscriptions', [WebController::class, 'adminSubscriptions'])->name('subscriptions');
        Route::get('/emails', [WebController::class, 'adminEmails'])->name('emails');
        Route::get('/register', [WebController::class, 'adminRegister'])->name('register');
        Route::get('/login-history', [WebController::class, 'adminLoginHistory'])->name('login-history');
    });
});
