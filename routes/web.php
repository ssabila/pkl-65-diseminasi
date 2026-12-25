<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\AdminSettingController;



Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/hasil-riset', [PageController::class, 'hasilRiset'])->name('hasil-riset');
Route::get('/dokumen', [PageController::class, 'dokumen'])->name('dokumen');




Route::middleware(['auth'])->group(function () {

    Route::prefix('user')->name('user.')->group(function () {
        Route::controller(UserAccountController::class)->group(function () {
            Route::get('/account', 'index')->name('index');
        });
    });

    Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

    
    Route::middleware(['role:Super Admin|Riset User'])->group(function () {

        Route::get('/admin/history', [\App\Http\Controllers\Admin\HistoryController::class, 'index'])
            ->name('admin.history');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        
        Route::prefix('admin')->name('admin.')->group(function () {

            
            Route::get('/dashboard/topics', [DashboardController::class, 'getTopics'])
                ->name('dashboard.topics');

            Route::post('/dashboard/upload-map', [DashboardController::class, 'uploadMapData'])
                ->name('dashboard.upload-map');

            Route::post('/dashboard/upload-histogram', [DashboardController::class, 'uploadHistogram'])
                ->name('dashboard.upload-histogram');

            Route::post('/dashboard/upload-boxplot', [DashboardController::class, 'uploadBoxPlot'])
                ->name('dashboard.upload-boxplot');

            Route::post('/dashboard/publish', [DashboardController::class, 'publish'])
                ->name('dashboard.publish');

            Route::get('/dashboard/{visualization}/edit', [DashboardController::class, 'edit'])
                ->name('dashboard.edit');

            Route::put('/dashboard/{visualization}', [DashboardController::class, 'update'])
                ->name('dashboard.update');

            Route::delete('/dashboard/{visualization}', [DashboardController::class, 'destroy'])
                ->name('dashboard.delete');

            
            Route::get('/data', [DataController::class, 'index'])->name('data');

        });
    });
});

