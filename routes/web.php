<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ReportController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/notifications/{notification}/read', [DashboardController::class, 'markRead'])->name('notifications.read');
Route::post('/notifications/read-all', [DashboardController::class, 'markAllRead'])->name('notifications.read-all');

// Table Management
Route::get('/tables', [TableController::class, 'index'])->name('tables.index');
Route::post('/tables/{table}/seat', [TableController::class, 'seat'])->name('tables.seat');
Route::post('/tables/{table}/reserve', [TableController::class, 'reserve'])->name('tables.reserve');
Route::post('/tables/{table}/clear', [TableController::class, 'clear'])->name('tables.clear');
Route::post('/tables/{table}/request-bill', [TableController::class, 'requestBill'])->name('tables.request-bill');

// Order Management
Route::get('/orders/create/{table}', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{order}/send-to-kitchen', [OrderController::class, 'sendToKitchen'])->name('orders.send-kitchen');
Route::post('/orders/{order}/mark-ready', [OrderController::class, 'markReady'])->name('orders.mark-ready');

// Kitchen Queue
Route::get('/kitchen', [KitchenController::class, 'index'])->name('kitchen.index');
Route::post('/kitchen/execute', [KitchenController::class, 'execute'])->name('kitchen.execute');
Route::post('/kitchen/undo', [KitchenController::class, 'undo'])->name('kitchen.undo');

// Menu
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
Route::post('/menu/{menuItem}/toggle', [MenuController::class, 'toggle'])->name('menu.toggle');

// Billing & POS
Route::get('/billing/{order}', [BillingController::class, 'show'])->name('billing.show');
Route::post('/billing/{order}/generate', [BillingController::class, 'generate'])->name('billing.generate');

// Reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/history', [ReportController::class, 'history'])->name('reports.history');
