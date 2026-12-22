<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Laporan Verifikasi Keuangan - BUMDes Sambimulyo</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');
        * { box-sizing: border-box; }
        body { font-family: 'Montserrat', sans-serif; background-color: #F4F6F9; color: #1e293b; margin: 0; padding: 32px 16px; }
        .wrapper { max-width: 1100px; margin: 0 auto; }
        .top-bar { margin-bottom: 20px; }
        .top-bar h2 { margin: 0; font-size: 22px; font-weight: 700; color: #163A5F; }
        .top-bar p { margin: 4px 0 0 0; font-size: 13px; color: #64748b; }
        .paper { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 40px; box-shadow: 0 2px 8px rgba(22, 58, 95, 0.04); }
        .kop { display: flex; align-items: center; gap: 20px; border-bottom: 3px double #163A5F; padding-bottom: 16px; margin-bottom: 24px; }
        .kop img { height: 80px; width: auto; object-fit: contain; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h1 { margin: 0; font-size: 22px; font-weight: 700; color: #163A5F; letter-spacing: 0.5px; }
        .kop-text p { margin: 4px 0 0 0; font-size: 11px; color: #334155; }
        .judul { text-align: center; font-size: 16px; font-weight: 700; color: #163A5F; text-decoration: underline; margin: 0 0 24px 0; }
        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 24px; font-size: 13px; margin-bottom: 24px; }
        .meta-grid strong { color: #163A5F; }
        .doc-status { text-align: right; font-weight: 600; color: #163A5F; }
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 12px; margin-bottom: 24px; }
        table.data th, table.data td { border: 1px solid #163A5F; padding: 8px 8px; vertical-align: middle; word-wrap: break-word; }
        table.data th { background-color: #E9F1FF; color: #163A5F; font-weight: 600; text-align: center; }
        .text-center { text-align: center; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .status-setuju { color: #0C6B4E; font-weight: 600; }
        .status-tolak { color: #991B1B; font-weight: 600; }
        .signature { width: 240px; margin-left: auto; text-align: center; font-size: 13px; margin-top: 32px; }
        .signature .space { height: 72px; }
        .signature .name { font-weight: 700; text-decoration: underline; color: #163A5F; }
        .actions { display: flex; justify-content: space-between; align-items: center; margin-top: 28px; padding-top: 16px; border-top: 1px solid #E2E8F0; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; font-family: 'Montserrat', sans-serif; transition: all 150ms ease-out; }
        .btn-outline-danger { background: #FFFFFF; border: 1px solid #DC2626; color: #DC2626; }
        .btn-outline-danger:hover { background: #FEE2E2; }
        .btn-primary { background: #163A5F; border: 1px solid #163A5F; color: #FFFFFF; }
        .btn-primary:hover { background: #1E4B7A; }
        .btn svg { width: 14px; height: 14px; flex-shrink: 0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="top-bar">
            <h2>Preview Laporan Verifikasi Keuangan</h2>
            <p>Pratinjau dokumen sebelum dicetak atau diunduh (Font: Montserrat).</p>
        </div>

        <div class="paper">
            <div class="kop">
                <img src="{{ asset('images/logo-bumdes.png') }}" alt="Logo BUMDes Sambimulyo">
                <div class="kop-text">
                    <h1>BUMDes SAMBIMULYO</h1>
                    <p>Jl. Candi Ijo, Gn. Sari, Sambirejo, Kec. Prambanan, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55572</p>
                    <p>No. Tlp: (0274) 487-711 | email: bumdessambimulyo@gmail.com</p>
                </div>
            </div>

            <h2 class="judul">LAPORAN VERIFIKASI KEUANGAN</h2>

            <div class="meta-grid">
                <div>
                    <p><strong>Periode</strong> : {{ $periodeLabel }}</p>
                    <p><strong>Tanggal Cetak</strong> : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                </div>
                <div class="doc-status">
                    <p style="margin-top:26px;">Dokumen Resmi</p>
                </div>
            </div>

            <table class="data">
                <colgroup>
                    <col style="width: 4%;">
                    <col style="width: 16%;">
                    <col style="width: 11%;">
                    <col style="width: 12%;">
                    <col style="width: 13%;">
                    <col style="width: 18%;">
                    <col style="width: 26%;">
                </colgroup>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Unit Usaha</th>
                        <th>Periode</th>
                        <th>Status Verifikasi</th>
                        <th>Tanggal Verifikasi</th>
                        <th>Verifikator</th>
                        <th>Catatan Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporans as $idx => $laporan)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $laporan->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="text-center">{{ $laporan->periode->bulan }} {{ $laporan->periode->tahun }}</td>
                        <td class="text-center {{ $laporan->status_verifikasi == 'Disetujui' ? 'status-setuju' : 'status-tolak' }}">
                            {{ $laporan->status_verifikasi }}
                        </td>
                        <td class="text-center">{{ $laporan->tanggal_verifikasi ? \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d-m-Y') : '-' }}</td>
                        <td class="text-center">{{ $laporan->admin->nama_admin ?? '-' }}</td>
                        <td>{{ $laporan->catatan_verifikasi ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data verifikasi pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="signature">
                <p style="margin:0;">Yogyakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p style="margin:4px 0 0 0;">Admin Penerbit Laporan,</p>
                <div class="space"></div>
                <p class="name" style="margin:0;">{{ Auth::guard('admin')->user()->nama_admin ?? 'Sugi Muslimah, S.Pd' }}</p>
            </div>

            <div class="actions">
                <a href="/admin/laporan-verifikasi?bulan_mulai={{ request('bulan_mulai', 'Januari') }}&tahun_mulai={{ request('tahun_mulai', date('Y')) }}&bulan_selesai={{ request('bulan_selesai', 'Desember') }}&tahun_selesai={{ request('tahun_selesai', date('Y')) }}" class="btn btn-outline-danger">
                    <x-icon name="arrow-left" /> Kembali
                </a>
                <a href="/admin/laporan-verifikasi/cetak?{{ $queryParams }}" target="_blank" class="btn btn-primary">
                    <x-icon name="printer" /> Cetak PDF
                </a>
            </div>
        </div>
    </div>
</body>
</html>