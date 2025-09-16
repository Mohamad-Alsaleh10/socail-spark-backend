<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['auth', 'admin'])->group(function() {

    // Admin Dashboard
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // CRUD for Services
    Route::get('admin/services/create', [AdminController::class,'createService'])->name('services.create');
    Route::post('admin/services', [AdminController::class,'storeService'])->name('services.store');
    Route::get('admin/services/{service}/edit', [AdminController::class,'editService'])->name('services.edit');
    Route::put('admin/services/{service}', [AdminController::class,'updateService'])->name('services.update');
    Route::delete('admin/services/{service}', [AdminController::class,'destroyService'])->name('services.destroy');

    // CRUD for Portfolio
    Route::get('admin/portfolio/create', [AdminController::class,'createPortfolio'])->name('portfolio.create');
    Route::post('admin/portfolio', [AdminController::class,'storePortfolio'])->name('portfolio.store');
    Route::get('admin/portfolio/{portfolio}/edit', [AdminController::class,'editPortfolio'])->name('portfolio.edit');
    Route::put('admin/portfolio/{portfolio}', [AdminController::class,'updatePortfolio'])->name('portfolio.update');
    Route::delete('admin/portfolio/{portfolio}', [AdminController::class,'destroyPortfolio'])->name('portfolio.destroy');
});


require __DIR__.'/auth.php';
