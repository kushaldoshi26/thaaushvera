<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WebController;

// ─── Public Frontend ──────────────────────────────────────────────────────────
Route::get('/', [WebController::class, 'home'])->name('home');
Route::get('/about', [WebController::class, 'about'])->name('about');
Route::get('/contact', [WebController::class, 'contact'])->name('contact');
Route::post('/contact', [WebController::class, 'contactPost'])
    ->name('contact.post')
    ->middleware('throttle:6,1');  // Max 6 submissions per minute

Route::get('/up', [WebController::class, 'up'])->name('up');

Route::get('/philosophy', [WebController::class, 'philosophy'])->name('philosophy');
Route::get('/ritual', [WebController::class, 'ritual'])->name('ritual');

// Products
Route::get('/products', [WebController::class, 'products'])->name('products');
Route::get('/product', [WebController::class, 'product'])->name('product');

// Cart & Checkout
Route::get('/cart', [WebController::class, 'cart'])->name('cart');
Route::get('/checkout', [WebController::class, 'cart'])->name('checkout'); // Checkout uses same cart view
Route::get('/payment', [WebController::class, 'payment'])->name('payment');

// Legal
Route::get('/terms', [WebController::class, 'terms'])->name('terms');
Route::view('/collection/ashvattha-classic', 'frontend.brand.ashvattha')->name('ashvattha');
Route::get('/sitemap.xml', [WebController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', function () {
    $rules = app()->isProduction() && !config('app.storefront_noindex')
        ? "Disallow: /admin\nDisallow: /api\nDisallow: /checkout\nDisallow: /payment\nSitemap: " . route('sitemap')
        : 'Disallow: /';

    return response("User-agent: *\n{$rules}\n")->header('Content-Type', 'text/plain; charset=UTF-8');
});
foreach (['privacy' => '/privacy', 'shipping' => '/shipping', 'returns' => '/returns',
    'faq' => '/faq', 'safety' => '/product-safety'] as $page => $url) {
    Route::get($url, [WebController::class, 'brandPage'])->defaults('page', $page)->name($page);
}

// Profile & Auth Redirects
Route::get('/profile', [WebController::class, 'profile'])->name('profile');
Route::get('/login', function() {
    return redirect(url('/profile?intent=login'));
})->name('login');
Route::get('/register', function() {
    return redirect(url('/profile?intent=register'));
})->name('register');

Route::post('/logout', [WebController::class, 'logout'])->name('logout');

// Social Auth
Route::get('/auth/google', [\App\Http\Controllers\SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [\App\Http\Controllers\SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/auth/facebook', [\App\Http\Controllers\SocialAuthController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [\App\Http\Controllers\SocialAuthController::class, 'handleFacebookCallback'])->name('auth.facebook.callback');

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    // Login (public)
    Route::get('/login', function() {
        return redirect(url('/profile?intent=admin-login'));
    })->name('login');
    Route::post('/login', [\App\Http\Controllers\AdminController::class, 'login'])
        ->name('login.post')
        ->middleware('throttle:5,15');

    // Protected admin pages (require web session auth + admin role)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [\App\Http\Controllers\WebController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/products', [\App\Http\Controllers\WebController::class, 'adminProducts'])->name('products');
        Route::get('/orders', [\App\Http\Controllers\WebController::class, 'adminOrders'])->name('orders');
        Route::get('/users', [\App\Http\Controllers\WebController::class, 'adminUsers'])->name('users');
        Route::get('/reviews', [\App\Http\Controllers\WebController::class, 'adminReviews'])->name('reviews');
        Route::get('/categories', [\App\Http\Controllers\WebController::class, 'adminCategories'])->name('categories');
        Route::get('/coupons', [\App\Http\Controllers\WebController::class, 'adminCoupons'])->name('coupons');
        Route::get('/subscriptions', [\App\Http\Controllers\WebController::class, 'adminSubscriptions'])->name('subscriptions');
        Route::get('/emails', [\App\Http\Controllers\WebController::class, 'adminEmails'])->name('emails');
        Route::get('/register', [\App\Http\Controllers\WebController::class, 'adminRegister'])->name('register');
        Route::get('/login-history', [\App\Http\Controllers\WebController::class, 'adminLoginHistory'])->name('login-history');
        Route::post('/logout', [\App\Http\Controllers\WebController::class, 'adminLogout'])->name('logout');
    });
});
