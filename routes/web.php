<?php

use App\Http\Controllers\KapeCarretoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('kc.home')
        : redirect()->route('login');
});

Route::get('/login', [KapeCarretoController::class, 'showLogin'])->name('login');
Route::post('/login', [KapeCarretoController::class, 'login'])->name('login.submit');
Route::post('/logout', [KapeCarretoController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/app', [KapeCarretoController::class, 'index'])->name('kc.home');
    Route::get('/kc-portal', [KapeCarretoController::class, 'index'])->name('kc.portal');

    Route::post('/kc-portal/users', [KapeCarretoController::class, 'storeUser'])->name('kc.users.store');
    Route::patch('/kc-portal/users/{user}/toggle', [KapeCarretoController::class, 'toggleUser'])->name('kc.users.toggle');
    Route::delete('/kc-portal/users/{user}', [KapeCarretoController::class, 'destroyUser'])->name('kc.users.destroy');
    Route::post('/kc-portal/schedules', [KapeCarretoController::class, 'saveSchedule'])->name('kc.schedules.save');

    Route::post('/kc-portal/products', [KapeCarretoController::class, 'storeProduct'])->name('kc.products.store');
    Route::post('/kc-portal/orders', [KapeCarretoController::class, 'storeOrder'])->name('kc.orders.store');
    Route::patch('/kc-portal/orders/{order}/kitchen', [KapeCarretoController::class, 'updateKitchenStatus'])->name('kc.orders.kitchen');

    Route::post('/kc-portal/inventories', [KapeCarretoController::class, 'storeInventory'])->name('kc.inventories.store');
    Route::post('/kc-portal/stock-in', [KapeCarretoController::class, 'stockIn'])->name('kc.stock-in');
    Route::post('/kc-portal/stock-out', [KapeCarretoController::class, 'stockOut'])->name('kc.stock-out');
    Route::patch('/kc-portal/movements/{movementId}/approve', [KapeCarretoController::class, 'approveMovement'])->name('kc.movements.approve');
    Route::patch('/kc-portal/movements/{movementId}/reject', [KapeCarretoController::class, 'rejectMovement'])->name('kc.movements.reject');
    Route::patch('/kc-portal/stock-movements/{movementId}/approve', [KapeCarretoController::class, 'approveMovement'])->name('kc.stock-movements.approve');
    Route::patch('/kc-portal/stock-movements/{movementId}/reject', [KapeCarretoController::class, 'rejectMovement'])->name('kc.stock-movements.reject');

    Route::post('/kc-portal/suppliers', [KapeCarretoController::class, 'storeSupplier'])->name('kc.suppliers.store');
    Route::post('/kc-portal/purchase-orders', [KapeCarretoController::class, 'storePurchaseOrder'])->name('kc.po.store');
    Route::patch('/kc-portal/purchase-orders/{purchaseOrder}/approve', [KapeCarretoController::class, 'approvePurchaseOrder'])->name('kc.po.approve');
    Route::patch('/kc-portal/purchase-orders/{purchaseOrder}/receive', [KapeCarretoController::class, 'receivePurchaseOrder'])->name('kc.po.receive');
    Route::get('/kc-portal/purchase-orders/csv', [KapeCarretoController::class, 'exportPoCsv'])->name('kc.po.csv');
    Route::get('/kc-portal/purchase-orders/pdf', [KapeCarretoController::class, 'exportPoPdf'])->name('kc.po.pdf');
    Route::get('/kc-portal/purchase-orders/export/csv', [KapeCarretoController::class, 'exportPoCsv'])->name('kc.po.export.csv');
    Route::get('/kc-portal/purchase-orders/export/pdf', [KapeCarretoController::class, 'exportPoPdf'])->name('kc.po.export.pdf');

    Route::get('/kc-portal/reports/csv', [KapeCarretoController::class, 'exportReportCsv'])->name('kc.reports.csv');
    Route::get('/kc-portal/reports/pdf', [KapeCarretoController::class, 'exportReportPdf'])->name('kc.reports.pdf');
    Route::get('/kc-portal/reports/export/csv', [KapeCarretoController::class, 'exportReportCsv'])->name('kc.reports.export.csv');
    Route::get('/kc-portal/reports/export/pdf', [KapeCarretoController::class, 'exportReportPdf'])->name('kc.reports.export.pdf');
});