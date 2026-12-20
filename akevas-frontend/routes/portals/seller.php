<?php

use App\Core\Http\Controllers\PortalAuthController;
use App\Modules\Seller\Http\Controllers\DashboardController;
use App\Modules\Seller\Http\Controllers\SellerAuthController;
use App\Modules\Seller\Http\Controllers\SellerBoostController;
use App\Modules\Seller\Http\Controllers\SellerOrderController;
use App\Modules\Seller\Http\Controllers\SellerProductController;
use App\Modules\Seller\Http\Controllers\SellerPublicController;
use App\Modules\Seller\Http\Controllers\SellerShopController;
use Illuminate\Support\Facades\Route;

Route::domain(config('akevas.domains.seller'))
    ->middleware(['portal.context:seller'])
    ->name('seller.')
    ->group(function (): void {
        // Pages publiques
        Route::get('/', [SellerPublicController::class, 'home'])->name('home');
        Route::get('/seller/guide', [SellerPublicController::class, 'guide'])->name('guide');
        Route::get('/help', [SellerPublicController::class, 'help'])->name('help');

        // Invités uniquement
        Route::middleware('portal.guest:seller')->group(function (): void {
            Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [PortalAuthController::class, 'login'])->name('login.submit');
            Route::get('/seller-registration', [SellerAuthController::class, 'showRegister'])->name('register');
            Route::get('/seller-registration/personal-info', [SellerAuthController::class, 'showRegister'])->name('register.personal');
            Route::post('/seller-registration', [SellerAuthController::class, 'register'])->name('register.submit');
        });

        // Espace vendeur authentifié
        Route::middleware('portal.auth:seller')->group(function (): void {
            Route::get('/seller/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Produits
            Route::get('/seller/products', [SellerProductController::class, 'index'])->name('products.index');
            Route::get('/seller/create-product', [SellerProductController::class, 'create'])->name('products.create');
            Route::post('/seller/create-product', [SellerProductController::class, 'store'])->name('products.store');
            Route::get('/seller/product/edit/{url}', [SellerProductController::class, 'edit'])->name('products.edit');
            Route::post('/seller/product/edit/{id}', [SellerProductController::class, 'update'])->name('products.update');
            Route::post('/seller/products/{id}/trash', [SellerProductController::class, 'trash'])->name('products.trash');
            Route::post('/seller/products/{id}/restore', [SellerProductController::class, 'restore'])->name('products.restore');

            // Commandes
            Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
            Route::get('/seller/orders/{id}', [SellerOrderController::class, 'show'])->name('orders.show');

            // Recharge Coins & Boosts
            Route::get('/recharge', [SellerBoostController::class, 'recharge'])->name('recharge');
            Route::get('/coins/ticket/{ref}', [SellerBoostController::class, 'coinTicket'])->name('coins.ticket');
            Route::get('/seller/pro', [SellerBoostController::class, 'storeBoost'])->name('pro');
            Route::post('/seller/pro/boost', [SellerBoostController::class, 'submitStoreBoost'])->name('pro.boost');
            Route::get('/seller/product/boost/{productUrl}', [SellerBoostController::class, 'productBoost'])->name('products.boost');
            Route::post('/seller/product/boost', [SellerBoostController::class, 'submitProductBoost'])->name('products.boost.submit');

            // Boutique, Avis, KYC, Notifications, Compte, Catalogue
            Route::get('/shop-reviews', [SellerShopController::class, 'reviews'])->name('reviews');
            Route::get('/shop/editor', [SellerShopController::class, 'editor'])->name('shop.editor');
            Route::post('/shop/editor/general', [SellerShopController::class, 'updateGeneral'])->name('shop.update');
            Route::post('/shop/editor/categories', [SellerShopController::class, 'updateCategories'])->name('shop.categories');
            Route::post('/shop/editor/images', [SellerShopController::class, 'updateImages'])->name('shop.images');
            Route::get('/seller/update-docs', [SellerShopController::class, 'editDocs'])->name('docs.edit');
            Route::post('/seller/update-docs', [SellerShopController::class, 'updateDocs'])->name('docs.update');
            Route::get('/seller/notifications', [SellerShopController::class, 'notifications'])->name('notifications');
            Route::get('/seller/notifications/{id}', [SellerShopController::class, 'notifications'])->name('notifications.show');
            Route::get('/account', [SellerShopController::class, 'account'])->name('account');
            Route::get('/catalogue', [SellerShopController::class, 'catalogue'])->name('catalogue');

            Route::post('/logout', [PortalAuthController::class, 'logout'])->name('logout');
        });
    });
