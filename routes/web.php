<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DataAdminController;
use App\Http\Controllers\UnitUsahaController;
use App\Http\Controllers\AdminVerifikasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UnitPencatatanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// GRUP ADMIN
// ==========================================
Route::middleware('auth:admin')->group(function () {
    
    // Dashboard Admin (Cukup satu saja)
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);

    // Data Admin
    Route::get('/admin/data-admin', [DataAdminController::class, 'index']);
    Route::get('/admin/data-admin/create', [DataAdminController::class, 'create']);
    Route::post('/admin/data-admin', [DataAdminController::class, 'store']);
    Route::get('/admin/data-admin/{id}/edit', [DataAdminController::class, 'edit']);
    Route::put('/admin/data-admin/{id}', [DataAdminController::class, 'update']);
    Route::delete('/admin/data-admin/{id}', [DataAdminController::class, 'destroy']);

    // Data Unit Usaha
    Route::get('/admin/data-unit', [UnitUsahaController::class, 'index']);
    Route::get('/admin/data-unit/create', [UnitUsahaController::class, 'create']);
    Route::post('/admin/data-unit', [UnitUsahaController::class, 'store']);
    Route::get('/admin/data-unit/{id}/edit', [UnitUsahaController::class, 'edit']);
    Route::put('/admin/data-unit/{id}', [UnitUsahaController::class, 'update']);
    Route::delete('/admin/data-unit/{id}', [UnitUsahaController::class, 'destroy']);

    // Pencatatan Keuangan (Sisi Admin - 3 Level Drill-Down)
    Route::get('/admin/pencatatan', [App\Http\Controllers\AdminPencatatanController::class, 'index']);
    Route::get('/admin/pencatatan/unit/{id_unit}', [App\Http\Controllers\AdminPencatatanController::class, 'showUnit']);
    Route::get('/admin/pencatatan/periode/{id_periode}', [App\Http\Controllers\AdminPencatatanController::class, 'detailPeriode']);

    // Rute Verifikasi Keuangan
    Route::get('/admin/verifikasi', [App\Http\Controllers\AdminVerifikasiController::class, 'index']);
    Route::get('/admin/verifikasi/riwayat', [App\Http\Controllers\AdminVerifikasiController::class, 'riwayat']);
    Route::get('/admin/verifikasi/{id}/show', [App\Http\Controllers\AdminVerifikasiController::class, 'show']);
    Route::post('/admin/verifikasi/{id}/process', [App\Http\Controllers\AdminVerifikasiController::class, 'process']);

    // Rute Laporan Admin
    Route::get('/admin/laporan-pencatatan', [App\Http\Controllers\LaporanController::class, 'indexPencatatan']);
    Route::get('/admin/laporan-pencatatan/{id}/preview', [App\Http\Controllers\LaporanController::class, 'previewPencatatan']);
    Route::get('/admin/laporan-pencatatan/{id}/cetak', [App\Http\Controllers\LaporanController::class, 'cetakPencatatan']);
    
    Route::get('/admin/laporan-verifikasi', [App\Http\Controllers\LaporanController::class, 'indexVerifikasi']);
    Route::get('/admin/laporan-verifikasi/preview', [App\Http\Controllers\LaporanController::class, 'previewVerifikasi']);
    Route::get('/admin/laporan-verifikasi/cetak', [App\Http\Controllers\LaporanController::class, 'cetakVerifikasi']);
});

// ==========================================
// GRUP UNIT USAHA
// ==========================================
Route::middleware('auth:unit')->group(function () {
    
    Route::get('/unit/dashboard', [App\Http\Controllers\UnitDashboardController::class, 'index']);
    
    // Rute Profil Unit Usaha
    Route::get('/unit/profil', [App\Http\Controllers\UnitProfilController::class, 'edit']);
    Route::put('/unit/profil', [App\Http\Controllers\UnitProfilController::class, 'update']);

    // Pencatatan Keuangan Unit
    Route::get('/unit/pencatatan', [UnitPencatatanController::class, 'index']);
    Route::get('/unit/pencatatan/create', [UnitPencatatanController::class, 'create']);
    Route::post('/unit/pencatatan', [UnitPencatatanController::class, 'store']);
    Route::post('/unit/pencatatan/{id}/kirim', [App\Http\Controllers\UnitPencatatanController::class, 'kirim']);
    Route::get('/unit/pencatatan/{id}', [UnitPencatatanController::class, 'show']);
    Route::get('/unit/pencatatan/{id}/create-transaksi', [UnitPencatatanController::class, 'createTransaksi']);
    Route::post('/unit/pencatatan/{id}/store-transaksi', [UnitPencatatanController::class, 'storeTransaksi']);
    Route::get('/unit/pencatatan/{id_periode}/edit-transaksi/{id_keuangan}', [UnitPencatatanController::class, 'editTransaksi']);
    Route::put('/unit/pencatatan/{id_periode}/update-transaksi/{id_keuangan}', [UnitPencatatanController::class, 'updateTransaksi']);
    Route::delete('/unit/pencatatan/{id_periode}/destroy-transaksi/{id_keuangan}', [UnitPencatatanController::class, 'destroyTransaksi']);
    Route::get('/unit/riwayat', [App\Http\Controllers\UnitRiwayatController::class, 'index']);

    // Rute Laporan Saya (Unit Usaha)
    Route::get('/unit/laporan', [App\Http\Controllers\UnitLaporanController::class, 'index']);
    Route::get('/unit/laporan/{id_periode}/preview', [App\Http\Controllers\UnitLaporanController::class, 'preview']);
    Route::get('/unit/laporan/{id_periode}/cetak', [App\Http\Controllers\UnitLaporanController::class, 'cetak']);
});