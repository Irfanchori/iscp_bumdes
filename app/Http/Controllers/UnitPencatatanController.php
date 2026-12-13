<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitPencatatanController extends Controller
{
    // Menampilkan daftar periode milik unit usaha yang login
    public function index()
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        
        // Ambil periode milik unit ini beserta data verifikasinya
        $periodes = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $unitId)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('id_periode', 'desc')
                    ->get();

        return view('unit.pencatatan.index', compact('periodes'));
    }

    // Menampilkan form tambah periode
    public function create()
    {
        return view('unit.pencatatan.create');
    }

    // Menyimpan periode baru
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string',
            'tahun' => 'required|numeric|min:2024|max:2030',
        ]);

        $unitId = Auth::guard('unit')->user()->id_unit_usaha;

        // Cek apakah periode ini sudah pernah dibuat
        $exists = Periode::where('id_unit_usaha', $unitId)
                    ->where('bulan', $request->bulan)
                    ->where('tahun', $request->tahun)
                    ->exists();

        if ($exists) {
            return back()->withErrors(['bulan' => 'Periode ini sudah Anda buat sebelumnya.'])->withInput();
        }

        // Buat Periode
        $periode = Periode::create([
            'id_unit_usaha' => $unitId,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'tanggal_pengajuan' => now(), // Otomatis hari ini
        ]);

        // Buatkan entri Verifikasi awal dengan status 'Menunggu'
        \App\Models\Verifikasi::create([
            'id_periode' => $periode->id_periode,
            'status_verifikasi' => 'Menunggu'
            // id_admin & tanggal_verifikasi dibiarkan NULL
        ]);

        return redirect('/unit/pencatatan')->with('success', 'Periode berhasil dibuat. Silakan mulai input transaksi.');
    }
}