<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Siswa\PeminjamanController;

// Rute Utam / Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes
Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])->name('dashboard.admin');
Route::get('/siswa/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard.siswa');

// Route Admin Resource
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class)->except(['create', 'store']);
    Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('transaksi/{id}/kembalikan', [TransaksiController::class, 'kembalikan'])->name('transaksi.kembalikan');
});

// Route Peminjaman Siswa
Route::post('/siswa/pinjam/{id_buku}', [PeminjamanController::class, 'pinjam'])->name('siswa.pinjam');