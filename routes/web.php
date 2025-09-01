<?php
// routes/web.php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

// Authentication Routes
Auth::routes(['register' => true]); // Disable registration

// Protected routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    
    // Items (accessible to all authenticated users)
    Route::resource('items', ItemController::class);
    Route::get('items/{item}/stock-card', [ItemController::class, 'stockCard'])->name('items.stock-card');
    
    // Transactions
    Route::resource('transactions', TransactionController::class);
    Route::get('transactions/quick/in', [TransactionController::class, 'quickIn'])->name('transactions.quick-in');
    Route::get('transactions/quick/out', [TransactionController::class, 'quickOut'])->name('transactions.quick-out');
    
    // Reports (accessible to all authenticated users)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/daily', [ReportController::class, 'daily'])->name('daily');
        Route::get('/weekly', [ReportController::class, 'weekly'])->name('weekly');
        Route::get('/stock-card/{item}', [ReportController::class, 'stockCard'])->name('stock-card');
        Route::get('/export/daily', [ReportController::class, 'exportDaily'])->name('export.daily');
        Route::get('/export/weekly', [ReportController::class, 'exportWeekly'])->name('export.weekly');
        Route::get('/export/stock-card/{item}', [ReportController::class, 'exportStockCard'])->name('export.stock-card');
    });
    
    // Admin only routes
    Route::middleware(['admin'])->group(function () {
        
        // Categories
        Route::resource('categories', CategoryController::class);
        
        // Menus
        Route::resource('menus', MenuController::class);
        Route::post('menus/{menu}/process', [MenuController::class, 'processMenu'])->name('menus.process');
    });
});