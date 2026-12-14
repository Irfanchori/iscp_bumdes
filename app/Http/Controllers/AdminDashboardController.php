<?php

namespace App\Http\Controllers;

use App\Models\UnitUsaha;
use App\Models\Keuangan;
use App\Models\Verifikasi;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung total unit usaha
        $totalUnit = UnitUsaha::count();
        
        // 2. Hitung total seluruh transaksi keuangan
        $totalKeuangan = Keuangan::count();
        
        // 3. Hitung berapa periode yang menunggu verifikasi
        $verifikasiMenunggu = Verifikasi::where('status_verifikasi', 'Menunggu')->count();
        
        // 4. Ambil 5 aktivitas verifikasi terbaru untuk tabel
        $aktivitas = Verifikasi::with(['periode.unitUsaha', 'admin'])
                        ->orderBy('updated_at', 'desc')
                        ->take(5)
                        ->get();

        return view('admin.dashboard', compact('totalUnit', 'totalKeuangan', 'verifikasiMenunggu', 'aktivitas'));
    }
}