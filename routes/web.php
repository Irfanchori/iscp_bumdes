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
});

Route::middleware('auth:unit')->group(function () {
    Route::get('/unit/dashboard', function () {
        return "Halo Unit Usaha! Ini halaman Dashboard Unit Usaha.";
    });
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard'); 
    });
    
    // Tambahkan baris ini
    Route::get('/admin/data-admin', [App\Http\Controllers\DataAdminController::class, 'index']);
});