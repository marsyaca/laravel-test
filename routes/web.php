<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('products', ProductController::class);
Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');

Route::resource('categories', CategoryController::class);
Route::get('api/categories', [CategoryController::class, 'apiData'])->name('categories.api');

Route::resource('members', MemberController::class);
Route::get('api/members', [MemberController::class, 'apiData'])->name('members.api');

Route::resource('users', UserController::class);
Route::get('api/users', [UserController::class, 'apiData'])->name('users.api');

Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
Route::get('history', [OrderController::class, 'history'])->name('orders.history');
Route::get('api/orders', [OrderController::class, 'apiHistory'])->name('orders.api');

Route::prefix('reports')->group(function () {
    Route::get('transactions', [ReportController::class, 'transactions'])->name('reports.transactions');
    Route::get('products', [ReportController::class, 'products'])->name('reports.products');
    Route::get('members', [ReportController::class, 'members'])->name('reports.members');
});

