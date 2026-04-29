<?php

use Illuminate\Support\Facades\Route;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
Route::get('/', function () {
    $totalKendaraan = Kendaraan::count();

    $sedangParkir = Transaksi::where('status', 'parkir')->count();

    $totalPendapatan = Pembayaran::sum('total_bayar');

    return view('dashboard', compact(
        'totalKendaraan',
        'sedangParkir',
        'totalPendapatan'
        ));
});
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PembayaranController;

// kendaraan
Route::get('/kendaraan', [KendaraanController::class, 'index']);
Route::get('/kendaraan/create', [KendaraanController::class, 'create']);
Route::post('/kendaraan/store', [KendaraanController::class, 'store']);
Route::get('/kendaraan/edit/{id}', [KendaraanController::class, 'edit']);
Route::post('/kendaraan/update/{id}', [KendaraanController::class, 'update']);
Route::get('/kendaraan/delete/{id}', [KendaraanController::class, 'destroy']);

// transaksi
Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::get('/transaksi/masuk', [TransaksiController::class, 'masuk']);
Route::post('/transaksi/store', [TransaksiController::class, 'store']);
Route::get('/transaksi/keluar/{id}', [TransaksiController::class, 'keluar']);

// pembayaran
Route::get('/pembayaran/{id}', [PembayaranController::class, 'bayar']);
Route::post('/pembayaran/store', [PembayaranController::class, 'store']);