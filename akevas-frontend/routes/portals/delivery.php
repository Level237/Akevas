<?php

use App\Core\Http\Controllers\PortalAuthController;
use App\Modules\Delivery\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::domain(config('akevas.domains.delivery'))
    ->middleware(['portal.context:delivery'])
    ->name('delivery.')
    ->group(function (): void {
        Route::middleware('portal.guest:delivery')->group(function (): void {
            Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [PortalAuthController::class, 'login'])->name('login.submit');
        });

        Route::middleware('portal.auth:delivery')->group(function (): void {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('/logout', [PortalAuthController::class, 'logout'])->name('logout');
        });
    });
