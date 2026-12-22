<?php

use App\Core\Http\Controllers\PortalAuthController;
use App\Modules\Client\Http\Controllers\AccountController;
use App\Modules\Client\Http\Controllers\CartController;
use App\Modules\Client\Http\Controllers\CatalogController;
use App\Modules\Client\Http\Controllers\CheckoutController;
use App\Modules\Client\Http\Controllers\ClientAuthController;
use App\Modules\Client\Http\Controllers\HomeController;
use App\Modules\Client\Http\Controllers\PageController;
use App\Modules\Client\Http\Controllers\ProductController;
use App\Modules\Client\Http\Controllers\ShopController;
use App\Modules\Client\Http\Controllers\WellKnownController;
use Illuminate\Support\Facades\Route;

Route::domain(config('akevas.domains.client'))
    ->middleware(['portal.context:client'])
    ->name('client.')
    ->group(function (): void {
        // Deep Linking Mobile (Android App Links & iOS Universal Links)
        Route::get('/.well-known/assetlinks.json', [WellKnownController::class, 'assetLinks'])->name('well-known.assetlinks');
        Route::get('/.well-known/apple-app-site-association', [WellKnownController::class, 'appleAppSiteAssociation'])->name('well-known.aasa');
        Route::get('/apple-app-site-association', [WellKnownController::class, 'appleAppSiteAssociation'])->name('well-known.aasa.root');

        // Vitrine publique (SEO natif)
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/products', [CatalogController::class, 'products'])->name('products.index');
        Route::get('/produit/{productUrl}', [ProductController::class, 'show'])->name('products.show');
        Route::get('/c/{url}', [CatalogController::class, 'category'])->name('categories.show');
        Route::get('/_categories/{id}/children', [CatalogController::class, 'categoryChildren'])->name('categories.children');
        Route::get('/_geo/locations', [ClientAuthController::class, 'locations'])->name('geo.locations');
        Route::get('/home', [CatalogController::class, 'genderHome'])->name('gender.home');
        Route::get('/gender/{id}', [CatalogController::class, 'gender'])->name('gender.show');
        Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');
        Route::get('/shop/{id}', [ShopController::class, 'show'])->name('shops.show');
        Route::get('/cart', [CartController::class, 'index'])->name('cart');
        Route::get('/payment/success', [CheckoutController::class, 'success'])->name('payment.success');
        Route::get('/payment/cancel', [CheckoutController::class, 'cancel'])->name('payment.cancel');
        Route::get('/payment/error', [CheckoutController::class, 'error'])->name('payment.error');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');
        Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
        Route::get('/legal-terms', [PageController::class, 'legalTerms'])->name('legal.terms');
        Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('legal.privacy');
        Route::get('/terms-of-use', [PageController::class, 'termsOfUse'])->name('legal.use');

        // Authentification, Inscription & Mot de passe oublié OTP
        Route::middleware('portal.guest:client')->group(function (): void {
            Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [PortalAuthController::class, 'login'])->name('login.submit');
            Route::get('/register', [ClientAuthController::class, 'showRegister'])->name('register');
            Route::post('/register', [ClientAuthController::class, 'register'])->name('register.submit');
            Route::get('/forgot-password', [ClientAuthController::class, 'showForgotPassword'])->name('password.forgot');
            Route::post('/forgot-password', [ClientAuthController::class, 'sendOtp'])->name('password.forgot.submit');
            Route::get('/verify-otp', [ClientAuthController::class, 'showVerifyOtp'])->name('password.verify.form');
            Route::post('/verify-otp', [ClientAuthController::class, 'verifyOtp'])->name('password.verify.submit');
            Route::get('/reset-password', [ClientAuthController::class, 'showResetPassword'])->name('password.reset.form');
            Route::post('/reset-password', [ClientAuthController::class, 'resetPassword'])->name('password.reset.submit');
        });

        // Espace client connecté
        Route::middleware('portal.auth:client')->group(function (): void {
            Route::get('/account', [AccountController::class, 'index'])->name('account');
            Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
            Route::get('/orders/receipt/{ref}', [AccountController::class, 'showReceipt'])->name('orders.receipt');
            Route::get('/user/payment/{ref}', [AccountController::class, 'showReceipt'])->name('payment.ticket');
            Route::get('/orders/{id}', [AccountController::class, 'showOrder'])->name('orders.show');
            Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
            Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
            Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
            Route::post('/produit/{productId}/review', [ProductController::class, 'storeReview'])->name('products.review');
            Route::post('/logout', [PortalAuthController::class, 'logout'])->name('logout');
        });
    });
