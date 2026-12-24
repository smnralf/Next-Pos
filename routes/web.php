<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return redirect('/login');
});

// First Door: Wajib Login (Admin & Kasir Boleh Masuk Sini)
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Dashboard
    Route::get('/dashboard', function () {
        $totalBarang = \App\Models\Barang::count();
        $omzetHariIni = \App\Models\Transaction::whereDate('created_at', date('Y-m-d'))->sum('total_price');
        $strukHariIni = \App\Models\Transaction::whereDate('created_at', date('Y-m-d'))->count();
        return view('dashboard', compact('totalBarang', 'omzetHariIni', 'strukHariIni'));
    })->name('dashboard');

    // 2. Fitur Kasir (Admin & Kasir boleh akses)
    Route::get('/kasir', [BarangController::class, 'kasir'])->name('kasir.index');
    Route::get('/kasir/cek-barang/{sku}', [BarangController::class, 'cekBarang'])->name('kasir.cekBarang');
    Route::post('/kasir/bayar', [BarangController::class, 'bayar'])->name('kasir.bayar');
    Route::get('/kasir/nota/{invoice}', [BarangController::class, 'nota'])->name('kasir.nota');

    // ========================================================
    // 🔥 PERBAIKAN: Rute Riwayat Dipindah Ke Sini Biar Bebas
    // ========================================================
    Route::get('/riwayat', [BarangController::class, 'riwayat'])->name('riwayat.index');
    Route::get('/riwayat/detail/{invoice}', [BarangController::class, 'detail'])->name('riwayat.detail');

    // 3. Profile Setting (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // ========================================================
    // 🚧 KANDANG KHUSUS ADMIN (Fitur Tendang Kasir)
    // ========================================================
    Route::middleware(['role:admin'])->group(function () {
        
        // Kelola Data Barang (Admin doang)
        Route::resource('barang', BarangController::class)->except(['kasir', 'cekBarang', 'bayar', 'nota', 'riwayat', 'laporan']);
        
        // Laporan Keuangan Omzet (Admin doang)
        Route::get('/laporan', [BarangController::class, 'laporan'])->name('laporan.index');
        
    });

});

require __DIR__.'/auth.php';