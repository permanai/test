<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TentangUmkmController;
use App\Http\Controllers\ProductsController;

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


Route::get('/', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login-post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [AuthController::class, 'regis'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register-post');

Route::group(['prefix' => 'admin'], function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
});

Route::get('/sync-products', [ProductsController::class, 'syncFakeStoreProducts']);
Route::post('/produk/sync', [ProductsController::class, 'syncFakeStoreProducts'])->name('produk.sync');

Route::group(['prefix' => 'admin'], function () {
    Route::get('', [ProductsController::class, 'index'])->name('produk');
    Route::get('/produk', [ProductsController::class, 'index'])->name('produk.index');
});

