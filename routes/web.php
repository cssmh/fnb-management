<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/production', [DashboardController::class, 'production'])->name('production');
    Route::post('/production', [DashboardController::class, 'storeProduction'])->name('production.store');

    Route::get('/sales', [DashboardController::class, 'sales'])->name('sales');
    Route::post('/sales', [DashboardController::class, 'storeSale'])->name('sales.store');

    Route::get('/dealers', [DashboardController::class, 'dealers'])->name('dealers');
    Route::post('/dealers', [DashboardController::class, 'storeDealer'])->name('dealers.store');

    Route::get('/employees', [DashboardController::class, 'employees'])->name('employees');
    Route::post('/employees', [DashboardController::class, 'storeEmployee'])->name('employees.store');

    Route::get('/expenses', [DashboardController::class, 'expenses'])->name('expenses');
    Route::post('/expenses', [DashboardController::class, 'storeExpense'])->name('expenses.store');

    Route::get('/expense-categories', [DashboardController::class, 'expenseCategories'])->name('expense.categories');
    Route::post('/expense-categories', [DashboardController::class, 'storeExpenseCategory'])->name('expense.categories.store');

    Route::get('/products', [DashboardController::class, 'products'])->name('products');
    Route::post('/products', [DashboardController::class, 'storeProduct'])->name('products.store');

    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'bn'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
