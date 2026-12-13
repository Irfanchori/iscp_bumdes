<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:admin')->group(function () {
    // ... rute dashboard ...
    
    // Rute untuk menampilkan tabel
    Route::get('/admin/data-admin', [App\Http\Controllers\DataAdminController::class, 'index']);
    
    // TAMBAHKAN DUA BARIS INI:
    Route::get('/admin/data-admin/create', [App\Http\Controllers\DataAdminController::class, 'create']);
    Route::post('/admin/data-admin', [App\Http\Controllers\DataAdminController::class, 'store']);

    // ROUTE EDIT DATA ADMIN
    Route::get('/admin/data-admin/{id}/edit', [App\Http\Controllers\DataAdminController::class, 'edit']);
    Route::put('/admin/data-admin/{id}', [App\Http\Controllers\DataAdminController::class, 'update']);
    Route::delete('/admin/data-admin/{id}', [App\Http\Controllers\DataAdminController::class, 'destroy']);

    // Rute Data Unit Usaha
    Route::get('/admin/data-unit', [App\Http\Controllers\UnitUsahaController::class, 'index']);
    Route::get('/admin/data-unit/create', [App\Http\Controllers\UnitUsahaController::class, 'create']);
    Route::post('/admin/data-unit', [App\Http\Controllers\UnitUsahaController::class, 'store']);
    Route::get('/admin/data-unit/{id}/edit', [App\Http\Controllers\UnitUsahaController::class, 'edit']);
    Route::put('/admin/data-unit/{id}', [App\Http\Controllers\UnitUsahaController::class, 'update']);
    Route::delete('/admin/data-unit/{id}', [App\Http\Controllers\UnitUsahaController::class, 'destroy']);

    // Rute Verifikasi Keuangan
    Route::get('/admin/verifikasi', [App\Http\Controllers\AdminVerifikasiController::class, 'index']);
    Route::get('/admin/verifikasi/{id}/show', [App\Http\Controllers\AdminVerifikasiController::class, 'show']);
    Route::post('/admin/verifikasi/{id}/process', [App\Http\Controllers\AdminVerifikasiController::class, 'process']);

    // Rute Laporan Admin
    Route::get('/admin/laporan-pencatatan', [App\Http\Controllers\LaporanController::class, 'indexPencatatan']);
    Route::get('/admin/laporan-pencatatan/{id}/cetak', [App\Http\Controllers\LaporanController::class, 'cetakPencatatan']);
    
    Route::get('/admin/laporan-verifikasi', [App\Http\Controllers\LaporanController::class, 'indexVerifikasi']);
    Route::get('/admin/laporan-verifikasi/cetak', [App\Http\Controllers\LaporanController::class, 'cetakVerifikasi']);
});

Route::middleware('auth:unit')->group(function () {
    Route::get('/unit/dashboard', function () {
        return view('unit.dashboard');
    });
    
    // TAMBAHKAN TIGA BARIS INI:
    Route::get('/unit/pencatatan', [App\Http\Controllers\UnitPencatatanController::class, 'index']);
    Route::get('/unit/pencatatan/create', [App\Http\Controllers\UnitPencatatanController::class, 'create']);
    Route::post('/unit/pencatatan', [App\Http\Controllers\UnitPencatatanController::class, 'store']);

        // Rute Detail & Transaksi
    Route::get('/unit/pencatatan/{id}', [App\Http\Controllers\UnitPencatatanController::class, 'show']);
    Route::get('/unit/pencatatan/{id}/create-transaksi', [App\Http\Controllers\UnitPencatatanController::class, 'createTransaksi']);
    Route::post('/unit/pencatatan/{id}/store-transaksi', [App\Http\Controllers\UnitPencatatanController::class, 'storeTransaksi']);
    Route::get('/unit/pencatatan/{id_periode}/edit-transaksi/{id_keuangan}', [App\Http\Controllers\UnitPencatatanController::class, 'editTransaksi']);
    Route::put('/unit/pencatatan/{id_periode}/update-transaksi/{id_keuangan}', [App\Http\Controllers\UnitPencatatanController::class, 'updateTransaksi']);
    Route::delete('/unit/pencatatan/{id_periode}/destroy-transaksi/{id_keuangan}', [App\Http\Controllers\UnitPencatatanController::class, 'destroyTransaksi']);
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard'); 
    });
    
    // Tambahkan baris ini
    Route::get('/admin/data-admin', [App\Http\Controllers\DataAdminController::class, 'index']);
});