<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

// Bagian 1: Penjelasan, Latar Belakang, Masalah, Solusi & Alur
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Bagian 2: Hub Demo & Login Instan (GET/POST & tanpa CSRF agar tidak 419 di Vercel serverless)
Route::get('demo', [DemoController::class, 'index'])->name('demo.index');
Route::match(['get', 'post'], 'demo/login/{role}', [DemoController::class, 'loginAs'])->name('demo.login');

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
    Route::post('admin/deposit/manual', [TransaksiController::class, 'storeManualDeposit'])->name('admin.deposit.manual');
    Route::post('admin/anak', [TransaksiController::class, 'storeAnak'])->name('admin.anak.store');
    Route::get('admin/anak/{anak}', [TransaksiController::class, 'showAnak'])->name('admin.anak.show');
    Route::put('admin/anak/{anak}', [TransaksiController::class, 'updateAnak'])->name('admin.anak.update');
    Route::delete('admin/anak/{anak}', [TransaksiController::class, 'destroyAnak'])->name('admin.anak.destroy');
});

Route::get('members', [RegisterController::class, 'index'])->name('members.index');
Route::get('members/{user}/bukti', [RegisterController::class, 'showBukti'])->name('members.bukti');
Route::put('members/{user}', [RegisterController::class, 'update'])->name('members.update');
Route::delete('members/{user}', [RegisterController::class, 'destroy'])->name('members.destroy');
