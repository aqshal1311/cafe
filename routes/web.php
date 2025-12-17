<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// HALAMAN ADMIN
Route::middleware('admin')->group(function () {

    // DASHBOARD ADMIN (OLD)
    Route::get('/admin/dashboard-old', [MenuController::class, 'adminDashboard'])
        ->name('admin.dashboard.old');
    
    // MAIN DASHBOARD (NEW)
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
    
    // NEW ENHANCED DASHBOARD
    Route::get('/admin/dashboard-new', [App\Http\Controllers\AdminDashboardController::class, 'index'])
        ->name('admin.dashboard-new');
    
    // SALES REPORT
    Route::get('/admin/sales-report', [App\Http\Controllers\AdminDashboardController::class, 'salesReport'])
        ->name('admin.sales-report');
    
    // SETTINGS
    Route::get('/admin/settings', [App\Http\Controllers\AdminDashboardController::class, 'settings'])
        ->name('admin.settings');
    Route::post('/admin/settings', [App\Http\Controllers\AdminDashboardController::class, 'updateSettings'])
        ->name('admin.settings.update');
    
    // ORDERS MANAGEMENT
    Route::get('/admin/orders', [OrderController::class, 'adminIndex'])->name('admin.orders');
    Route::get('/admin/orders/{id}', [OrderController::class, 'adminShow'])->name('admin.orders.show');
    Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.update-status');

    Route::get('/menu-cafe', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu-cafe/search', [MenuController::class, 'search'])->name('menu.search');
    Route::get('/menu-cafe/create', [MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu-cafe/store', [MenuController::class, 'store'])->name('menu.store');
    Route::get('/menu-cafe/edit/{id}', [MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu-cafe/update/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu-cafe/delete/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');
    Route::post('/menu-cafe/duplicate/{id}', [MenuController::class, 'duplicate'])->name('menu.duplicate');
    Route::post('/menu-cafe/bulk-delete', [MenuController::class, 'bulkDelete'])->name('menu.bulk-delete');
    Route::patch('/menu-cafe/toggle-status/{id}', [MenuController::class, 'toggleStatus'])->name('menu.toggle-status');
    Route::get('/menu-cafe/details/{id}', [MenuController::class, 'getMenuDetails'])->name('menu.details');

    // kategori admin
    Route::get('/kategori', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/kategori/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/kategori/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/kategori/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/kategori/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/kategori/delete/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
});

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.loginForm');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// HALAMAN PELANGGAN (PUBLIC)
Route::get('/', [MenuController::class, 'customerView'])->name('menu.customer');

// Receipt Demo Page
Route::get('/receipt-demo', function () {
    return view('receipt-demo');
})->name('receipt.demo');

// Customer Routes
Route::prefix('customer')->group(function () {
    Route::get('/menu', [MenuController::class, 'customerView'])->name('customer.menu');
    
    Route::get('/reservation', function () {
        return view('customer.reservation');
    })->name('customer.reservation');
    
    // Order routes
    Route::post('/order', [OrderController::class, 'storeFromCustomer'])->name('customer.order.store');
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('customer.order.show');
});

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    Route::get('/panel', function () {
        return view('admin.panel');
    })->name('admin.panel');
});


