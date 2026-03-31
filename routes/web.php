<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Autentikasi
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Protected Portals
Route::middleware(['auth'])->group(function () {
    // Portal Orang Tua
    Route::get('parent', [TransaksiController::class, 'parentPortal'])->name('parent.portal');
    Route::post('parent/send', [TransaksiController::class, 'storeParent'])->name('parent.send');
    Route::post('parent/children/attach', [TransaksiController::class, 'attachChild'])->name('parent.children.attach');

    // Portal Kasir
    Route::get('cashier', [TransaksiController::class, 'cashierPortal'])->name('cashier.portal');
    Route::post('cashier/deposit', [TransaksiController::class, 'storeCashier'])->name('cashier.deposit');
    // POS Kasir
    Route::post('cashier/barang', [\App\Http\Controllers\PosController::class, 'storeBarang'])->name('kasir.barang.store');
    Route::put('cashier/barang/{barang}', [\App\Http\Controllers\PosController::class, 'updateBarang'])->name('kasir.barang.update');
    Route::delete('cashier/barang/{barang}', [\App\Http\Controllers\PosController::class, 'destroyBarang'])->name('kasir.barang.destroy');
    Route::post('cashier/checkout', [\App\Http\Controllers\PosController::class, 'checkout'])->name('kasir.checkout');

    // Portal Admin
    Route::get('admin', [TransaksiController::class, 'adminPortal'])->name('admin.portal');
    Route::post('admin/approve/{transaksi}', [TransaksiController::class, 'approve'])->name('admin.approve');
    Route::post('admin/reject/{transaksi}', [TransaksiController::class, 'reject'])->name('admin.reject');
});

Route::get('members', [RegisterController::class, 'index'])->name('members.index');
Route::get('members/{user}/bukti', [RegisterController::class, 'showBukti'])->name('members.bukti');
Route::put('members/{user}', [RegisterController::class, 'update'])->name('members.update');
Route::delete('members/{user}', [RegisterController::class, 'destroy'])->name('members.destroy');
