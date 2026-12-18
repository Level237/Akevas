<?php

use App\Core\Http\Controllers\PortalAuthController;
use App\Modules\Admin\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::domain(config('akevas.domains.admin'))
    ->middleware(['portal.context:admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::middleware('portal.guest:admin')->group(function (): void {
            Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
            Route::post('/login', [PortalAuthController::class, 'login'])->name('login.submit');
        });

        Route::middleware('portal.auth:admin')->group(function (): void {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('/logout', [PortalAuthController::class, 'logout'])->name('logout');
        });
    });
