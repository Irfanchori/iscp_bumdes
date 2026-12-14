<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Verifikasi;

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
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();

                $view->with(compact('notifCount', 'notifItems'));
            }
        });

        // View Composer untuk Notifikasi Header Unit Usaha
        View::composer('layouts.unit', function ($view) {
            if (Auth::guard('unit')->check()) {
                $unitId = Auth::guard('unit')->user()->id_unit_usaha;
                
                $notifCount = Verifikasi::whereHas('periode', function ($q) use ($unitId) {
                                    $q->where('id_unit_usaha', $unitId);
                                })
                                ->where('status_verifikasi', 'Ditolak')
                                ->count();

                $notifItems = Verifikasi::with(['periode'])
                                ->whereHas('periode', function ($q) use ($unitId) {
                                    $q->where('id_unit_usaha', $unitId);
                                })
                                ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                                ->orderBy('updated_at', 'desc')
                                ->take(5)
                                ->get();

                $view->with(compact('notifCount', 'notifItems'));
            }
        });
    }
}