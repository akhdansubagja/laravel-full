<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServerInfoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AssetController::class, 'index'])->name('home');
Route::get('/assets/export', [AssetController::class, 'export'])->name('assets.export');
Route::resource('assets', AssetController::class);

Route::resource('categories', CategoryController::class)
    ->only(['index', 'store', 'update', 'destroy']);

Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
Route::get('/server', [ServerInfoController::class, 'index'])->name('server.index');
