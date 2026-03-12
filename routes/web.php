<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/produk', [App\Http\Controllers\ProdukController::class, 'index'])->name('produk.index');       
Route::get('/produk/create', [App\Http\Controllers\ProdukController::class, 'create'])->name('produk.create')->middleware('auth');
Route::post('/produk', [App\Http\Controllers\ProdukController::class, 'store'])->name('produk.store')->middleware('auth');
Route::get('/produk/{id_produk}/edit', [App\Http\Controllers\ProdukController::class, 'edit'])->name('produk.edit')->middleware('auth');
Route::put('/produk/{id_produk}', [App\Http\Controllers\ProdukController::class, 'update'])->name('produk.update')->middleware('auth');
Route::delete('/produk/{id_produk}', [App\Http\Controllers\ProdukController::class, 'destroy'])->name('produk.destroy')->middleware('auth');
Route::get('/produk/{id_produk}', [ProdukController::class, 'show'])->name('produk.show');

Route::post('/komentar', [App\Http\Controllers\KomentarController::class, 'store'])->name('komentar.store')->middleware('auth');    

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.index');
    }
    return redirect()->route('produk.index');
})->name('dashboard')->middleware('auth');

Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');
Route::delete('/admin/produk/{id_produk}', [App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.produk.destroy')->middleware('auth'); 
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout.get');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register.submit');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');