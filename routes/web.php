<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DataAdminController;
use App\Http\Controllers\UnitUsahaController;
use App\Http\Controllers\AdminVerifikasiController;
use App\Http\Controllers\AdminPencatatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UnitDashboardController;
use App\Http\Controllers\UnitPencatatanController;
use App\Http\Controllers\UnitRiwayatController;
use App\Http\Controllers\UnitLaporanController;
use App\Http\Controllers\UnitProfilController;

Route::get('/', function () {
    return redirect('/login');
});

// ==========================================
// AUTENTIKASI & LUPA PASSWORD
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa Password (Simulasi Ringan)
Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('forgot.password');
Route::post('/lupa-password', [AuthController::class, 'verifyForgotPassword'])->name('forgot.password.verify');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('reset.password');
Route::post('/reset-password', [AuthController::class, 'updateResetPassword'])->name('reset.password.update');

// ==========================================
// GRUP ADMIN
// ==========================================
Route::middleware('auth:admin')->group(function () {

    // Dashboard Admin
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

    // Pencatatan Keuangan (Sisi Admin - 3 Level Drill-Down Read-Only)
    Route::get('/admin/pencatatan', [AdminPencatatanController::class, 'index']);
    Route::get('/admin/pencatatan/unit/{id_unit}', [AdminPencatatanController::class, 'showUnit']);
    Route::get('/admin/pencatatan/periode/{id_periode}', [AdminPencatatanController::class, 'detailPeriode']);

    // Verifikasi Keuangan
    Route::get('/admin/verifikasi', [AdminVerifikasiController::class, 'index']);
    Route::get('/admin/verifikasi/riwayat', [AdminVerifikasiController::class, 'riwayat']);
    Route::get('/admin/verifikasi/{id}/show', [AdminVerifikasiController::class, 'show']);
    Route::post('/admin/verifikasi/{id}/process', [AdminVerifikasiController::class, 'process']);

    // Laporan Pencatatan Keuangan (3 Tahap)
    Route::get('/admin/laporan-pencatatan', [LaporanController::class, 'indexPencatatan']);
    Route::get('/admin/laporan-pencatatan/{id}/preview', [LaporanController::class, 'previewPencatatan']);
    Route::get('/admin/laporan-pencatatan/{id}/cetak', [LaporanController::class, 'cetakPencatatan']);

    // Laporan Verifikasi Keuangan (4 Tahap Berbasis Periode)
    Route::get('/admin/laporan-verifikasi', [LaporanController::class, 'indexVerifikasi']);
    Route::get('/admin/laporan-verifikasi/preview', [LaporanController::class, 'previewVerifikasi']);
    Route::get('/admin/laporan-verifikasi/cetak', [LaporanController::class, 'cetakVerifikasi']);
});

// ==========================================
// GRUP UNIT USAHA
// ==========================================
Route::middleware('auth:unit')->group(function () {

    // Dashboard Unit Usaha
    Route::get('/unit/dashboard', [UnitDashboardController::class, 'index']);

    // Pencatatan Keuangan Unit
    Route::get('/unit/pencatatan', [UnitPencatatanController::class, 'index']);
    Route::get('/unit/pencatatan/create', [UnitPencatatanController::class, 'create']);
    Route::post('/unit/pencatatan', [UnitPencatatanController::class, 'store']);
    Route::get('/unit/pencatatan/{id}', [UnitPencatatanController::class, 'show']);
    Route::get('/unit/pencatatan/{id}/create-transaksi', [UnitPencatatanController::class, 'createTransaksi']);
    Route::post('/unit/pencatatan/{id}/store-transaksi', [UnitPencatatanController::class, 'storeTransaksi']);
    Route::get('/unit/pencatatan/{id_periode}/edit-transaksi/{id_keuangan}', [UnitPencatatanController::class, 'editTransaksi']);
    Route::put('/unit/pencatatan/{id_periode}/update-transaksi/{id_keuangan}', [UnitPencatatanController::class, 'updateTransaksi']);
    Route::delete('/unit/pencatatan/{id_periode}/destroy-transaksi/{id_keuangan}', [UnitPencatatanController::class, 'destroyTransaksi']);
    Route::post('/unit/pencatatan/{id}/kirim', [UnitPencatatanController::class, 'kirim']);

    // Riwayat Data Keuangan Unit
    Route::get('/unit/riwayat', [UnitRiwayatController::class, 'index']);

    // Laporan Saya (Unit Usaha)
    Route::get('/unit/laporan', [UnitLaporanController::class, 'index']);
    Route::get('/unit/laporan/{id_periode}/preview', [UnitLaporanController::class, 'preview']);
    Route::get('/unit/laporan/{id_periode}/cetak', [UnitLaporanController::class, 'cetak']);

    // Profil Unit Usaha
    Route::get('/unit/profil', [UnitProfilController::class, 'edit']);
    Route::put('/unit/profil', [UnitProfilController::class, 'update']);
});