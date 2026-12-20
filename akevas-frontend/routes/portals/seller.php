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

        // Endpoints BFF pour l'inscription vendeur multi-étapes
        Route::post('/_seller/check-contact', [SellerAuthController::class, 'checkContact'])->name('register.check-contact');
        Route::get('/_seller/categories-by-gender/{genderId}', [SellerAuthController::class, 'categoriesByGender'])->name('register.categories-by-gender');
        Route::get('/_seller/locations', [SellerAuthController::class, 'locations'])->name('register.locations');

        // Invités uniquement
        Route::middleware('portal.guest:seller')->group(function (): void {
            Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [PortalAuthController::class, 'login'])->name('login.submit');

            // Inscription vendeur en 6 pages distinctes avec gardes serveur
            Route::get('/seller-registration', fn () => redirect()->route('seller.register.personal'))->name('register');

            Route::get('/seller-registration/personal-info', [SellerAuthController::class, 'showPersonalInfo'])->name('register.personal');
            Route::post('/seller-registration/personal-info', [SellerAuthController::class, 'storePersonalInfo'])->name('register.personal.store');

            Route::get('/seller-registration/identity-info', [SellerAuthController::class, 'showIdentityInfo'])->name('register.identity');
            Route::post('/seller-registration/identity-info', [SellerAuthController::class, 'storeIdentityInfo'])->name('register.identity.store');

            Route::get('/seller-registration/shop-info', [SellerAuthController::class, 'showShopInfo'])->name('register.shop');
            Route::post('/seller-registration/shop-info', [SellerAuthController::class, 'storeShopInfo'])->name('register.shop.store');

            Route::get('/seller-registration/seller-type', [SellerAuthController::class, 'showSellerType'])->name('register.type');
            Route::post('/seller-registration/seller-type', [SellerAuthController::class, 'storeSellerType'])->name('register.type.store');

            Route::get('/seller-registration/address-info', [SellerAuthController::class, 'showAddressInfo'])->name('register.address');
            Route::post('/seller-registration/address-info', [SellerAuthController::class, 'storeAddressInfo'])->name('register.address.store');

            Route::get('/seller-registration/security-info', [SellerAuthController::class, 'showSecurityInfo'])->name('register.security');
            Route::post('/seller-registration/security-info', [SellerAuthController::class, 'storeSecurityInfo'])->name('register.security.store');

            Route::get('/seller-registration/generating', [SellerAuthController::class, 'showGenerating'])->name('register.generating');
            Route::post('/seller-registration/generating/start', [SellerAuthController::class, 'startGeneration'])->name('register.generating.start');
            Route::post('/seller-registration/generating/status', [SellerAuthController::class, 'checkGenerationStatus'])->name('register.generating.status');
        });

        // Espace vendeur authentifié
        Route::middleware('portal.auth:seller')->group(function (): void {
            Route::get('/seller/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Produits
            Route::get('/_seller/products/sub-categories', [SellerProductController::class, 'subCategories'])->name('products.sub-categories');
            Route::get('/_seller/products/attribute-values/{attributeId}', [SellerProductController::class, 'attributeValuesByGroup'])->name('products.attribute-values');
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
