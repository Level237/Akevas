<?php

use App\Core\Http\Controllers\PortalAuthController;
use App\Modules\Admin\Http\Controllers\AdminAccountController;
use App\Modules\Admin\Http\Controllers\AdminCategoryController;
use App\Modules\Admin\Http\Controllers\AdminDeliveryController;
use App\Modules\Admin\Http\Controllers\AdminLocationController;
use App\Modules\Admin\Http\Controllers\AdminModerationController;
use App\Modules\Admin\Http\Controllers\AdminOrderController;
use App\Modules\Admin\Http\Controllers\AdminProductController;
use App\Modules\Admin\Http\Controllers\AdminShopController;
use App\Modules\Admin\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::domain(config('akevas.domains.admin'))
    ->middleware(['portal.context:admin', 'admin.headers'])
    ->name('admin.')
    ->group(function (): void {
        // Invités (login protégé par rate-limit strict)
        Route::middleware('portal.guest:admin')->group(function (): void {
            Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [PortalAuthController::class, 'login'])
                ->middleware('throttle:5,1')
                ->name('login.submit');
        });

        // Back-office authentifié (role_id = 1)
        Route::middleware('portal.auth:admin')->group(function (): void {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard.alias');

            // Produits
            Route::get('/admin/products', [AdminProductController::class, 'index'])->name('products.index');
            Route::get('/admin/products/{url}', [AdminProductController::class, 'show'])->name('products.show');
            Route::post('/admin/products/{id}/publish', [AdminProductController::class, 'togglePublish'])->name('products.publish');

            // Livreurs
            Route::get('/admin/delivery', [AdminDeliveryController::class, 'index'])->name('deliveries.index');
            Route::get('/admin/delivery/{id}', [AdminDeliveryController::class, 'show'])->name('deliveries.show');
            Route::post('/admin/delivery/{id}/confirm', [AdminDeliveryController::class, 'confirm'])->name('deliveries.confirm');

            // Boutiques / Vendeurs
            Route::get('/admin/shops', [AdminShopController::class, 'index'])->name('shops.index');
            Route::get('/admin/shop/new', [AdminShopController::class, 'create'])->name('shops.create');
            Route::post('/admin/shop/new', [AdminShopController::class, 'store'])->name('shops.store');
            Route::post('/admin/shops/coins', [AdminShopController::class, 'giveCoins'])->name('shops.coins');
            Route::get('/admin/shops/{id}', [AdminShopController::class, 'show'])->name('shops.show');
            Route::post('/admin/shops/{id}/confirm', [AdminShopController::class, 'confirm'])->name('shops.confirm');
            Route::get('/admin/kyc/{userId}/{field}', [AdminShopController::class, 'kycDocument'])
                ->whereNumber('userId')
                ->whereIn('field', ['identity_card_in_front', 'identity_card_in_back', 'identity_card_with_the_person', 'drivers_license'])
                ->name('kyc.document');

            // Catégories
            Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
            Route::get('/admin/category/new', [AdminCategoryController::class, 'create'])->name('categories.create');
            Route::post('/admin/category/new', [AdminCategoryController::class, 'store'])->name('categories.store');
            Route::get('/admin/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
            Route::post('/admin/categories/{id}/edit', [AdminCategoryController::class, 'update'])->name('categories.update');
            Route::delete('/admin/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

            // Clients
            Route::get('/admin/customers', [AdminModerationController::class, 'customers'])->name('customers.index');

            // Commandes
            Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::get('/admin/order/{id}', [AdminOrderController::class, 'show'])->name('orders.show');

            // Avis & Feedbacks
            Route::get('/admin/reviews/products', [AdminModerationController::class, 'productReviews'])->name('reviews.products');
            Route::post('/admin/reviews/products/{id}/{status}', [AdminModerationController::class, 'moderateProductReview'])
                ->whereIn('status', ['0', '1'])
                ->name('reviews.products.moderate');
            Route::get('/admin/reviews/shops', [AdminModerationController::class, 'shopReviews'])->name('reviews.shops');
            Route::post('/admin/reviews/shops/{id}/{status}', [AdminModerationController::class, 'moderateShopReview'])
                ->whereIn('status', ['0', '1'])
                ->name('reviews.shops.moderate');
            Route::get('/admin/feedbacks', [AdminModerationController::class, 'feedbacks'])->name('feedbacks.index');

            // Villes
            Route::get('/admin/cities', [AdminLocationController::class, 'towns'])->name('towns.index');
            Route::get('/admin/city/add', [AdminLocationController::class, 'createTown'])->name('towns.create');
            Route::post('/admin/city/add', [AdminLocationController::class, 'storeTown'])->name('towns.store');
            Route::get('/admin/city/{id}', [AdminLocationController::class, 'editTown'])->name('towns.edit');
            Route::post('/admin/city/{id}', [AdminLocationController::class, 'updateTown'])->name('towns.update');
            Route::delete('/admin/city/{id}', [AdminLocationController::class, 'destroyTown'])->name('towns.destroy');

            // Quartiers
            Route::get('/admin/quarters', [AdminLocationController::class, 'quarters'])->name('quarters.index');
            Route::get('/admin/quarter/add', [AdminLocationController::class, 'createQuarter'])->name('quarters.create');
            Route::post('/admin/quarter/add', [AdminLocationController::class, 'storeQuarter'])->name('quarters.store');
            Route::get('/admin/quarter/{id}', [AdminLocationController::class, 'editQuarter'])->name('quarters.edit');
            Route::post('/admin/quarter/{id}', [AdminLocationController::class, 'updateQuarter'])->name('quarters.update');
            Route::delete('/admin/quarter/{id}', [AdminLocationController::class, 'destroyQuarter'])->name('quarters.destroy');

            // Compte admin
            Route::get('/admin/account', [AdminAccountController::class, 'index'])->name('account.index');
            Route::post('/admin/account', [AdminAccountController::class, 'update'])->name('account.update');

            Route::post('/logout', [PortalAuthController::class, 'logout'])->name('logout');
        });
    });
