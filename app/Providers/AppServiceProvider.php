<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Verifikasi;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // View Composer untuk Notifikasi Header Admin
        View::composer('layouts.admin', function ($view) {
            if (Auth::guard('admin')->check()) {
                $notifCount = Verifikasi::where('status_verifikasi', 'Menunggu')->count();
                $notifItems = Verifikasi::with(['periode.unitUsaha'])
                                ->where('status_verifikasi', 'Menunggu')
                                ->orderBy('updated_at', 'desc')
                                ->take(5)
                                ->get();

                $view->with(compact('notifCount', 'notifItems'));
            }
        });

        // View Composer untuk Notifikasi Header Unit Usaha (3 Alur)
        View::composer('layouts.unit', function ($view) {
            if (Auth::guard('unit')->check()) {
                $unitId = Auth::guard('unit')->user()->id_unit_usaha;
                $now = Carbon::now();

                // Alur 2: Hasil verifikasi dari Admin (Disetujui / Ditolak)
                $hasilVerifikasi = Verifikasi::with(['periode'])
                                ->whereHas('periode', function ($q) use ($unitId) {
                                    $q->where('id_unit_usaha', $unitId);
                                })
                                ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                                ->orderBy('updated_at', 'desc')
                                ->take(4)
                                ->get()
                                ->map(function ($v) {
                                    return [
                                        'id' => 'verif-' . $v->id_verifikasi,
                                        'tipe' => 'verifikasi',
                                        'judul' => 'Periode ' . $v->periode->bulan . ' ' . $v->periode->tahun,
                                        'pesan' => $v->catatan_verifikasi ?? ($v->status_verifikasi == 'Disetujui' ? 'Laporan telah disetujui admin.' : 'Laporan ditolak, mohon periksa kembali.'),
                                        'status' => $v->status_verifikasi,
                                        'url' => '/unit/pencatatan/' . $v->periode->id_periode,
                                        'waktu' => $v->updated_at,
                                    ];
                                });

                // Alur 3: Pengingat otomatis akhir bulan (tanggal >= 25)
                $pengingatAkhirBulan = collect();
                if ($now->day >= 25) {
                    $bulanIndo = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                    $namaBulanIni = $bulanIndo[$now->month];

                    // Cek apakah periode bulan ini sudah ada dan disetujui
                    $periodeBulanIni = \App\Models\Periode::with('verifikasi')
                                        ->where('id_unit_usaha', $unitId)
                                        ->where('bulan', $namaBulanIni)
                                        ->where('tahun', $now->year)
                                        ->first();

                    $sudahDisetujui = $periodeBulanIni && $periodeBulanIni->verifikasi && $periodeBulanIni->verifikasi->status_verifikasi == 'Disetujui';

                    if (!$sudahDisetujui) {
                        $pengingatAkhirBulan->push([
                            'id' => 'reminder-' . $now->format('Y-m'),
                            'tipe' => 'pengingat',
                            'judul' => 'Pengingat Akhir Bulan',
                            'pesan' => 'Segera selesaikan dan kirim pencatatan keuangan periode ' . $namaBulanIni . ' ' . $now->year . ' Anda sebelum akhir bulan.',
                            'status' => 'Pengingat',
                            'url' => '/unit/pencatatan',
                            'waktu' => $now,
                        ]);
                    }
                }

                // Gabungkan item notifikasi
                $notifItems = collect()
                    ->concat($pengingatAkhirBulan)
                    ->concat($hasilVerifikasi)
                    ->take(6);

                $perluRevisiCount = Verifikasi::whereHas('periode', function ($q) use ($unitId) {
                                        $q->where('id_unit_usaha', $unitId);
                                    })
                                    ->where('status_verifikasi', 'Ditolak')
                                    ->count();

                $notifCount = $notifItems->count() + $perluRevisiCount;

                $view->with(compact('notifCount', 'notifItems'));
            }
        });
    }
}