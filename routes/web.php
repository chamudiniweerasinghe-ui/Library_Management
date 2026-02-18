<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Routes
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard',           [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/browse',              [UserController::class, 'browse'])->name('browse');
    Route::get('/reading',             [UserController::class, 'reading'])->name('reading');
    Route::get('/completed',           [UserController::class, 'completed'])->name('completed');
    Route::get('/wishlist',            [UserController::class, 'wishlist'])->name('wishlist');
    Route::post('/add-reading/{id}',   [UserController::class, 'addToReading'])->name('add-to-reading');
    Route::post('/add-wishlist/{id}',  [UserController::class, 'addToWishlist'])->name('add-to-wishlist');
    Route::get('/progress/{id}',       [UserController::class, 'showUpdateProgress'])->name('update-progress');
    Route::post('/progress/{id}',      [UserController::class, 'updateProgress'])->name('save-progress');
    Route::get('/requests',            [UserController::class, 'requests'])->name('requests');
    Route::get('/request/create',      [UserController::class, 'requestCreate'])->name('request.create');
    Route::post('/request/store',      [UserController::class, 'requestStore'])->name('request.store');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',               [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/items',                   [AdminController::class, 'items'])->name('items.index');
    Route::get('/items/create',            [AdminController::class, 'createItem'])->name('items.create');
    Route::post('/items',                  [AdminController::class, 'storeItem'])->name('items.store');
    Route::get('/items/{id}/edit',         [AdminController::class, 'editItem'])->name('items.edit');
    Route::put('/items/{id}',              [AdminController::class, 'updateItem'])->name('items.update');
    Route::delete('/items/{id}',           [AdminController::class, 'destroyItem'])->name('items.destroy');
    Route::get('/users',                   [AdminController::class, 'users'])->name('users');
    Route::get('/requests',                [AdminController::class, 'requests'])->name('requests');
    Route::put('/requests/{id}',           [AdminController::class, 'updateRequest'])->name('requests.update');
    Route::get('/notifications',           [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/send',     [AdminController::class, 'sendNotification'])->name('notifications.send');
});
