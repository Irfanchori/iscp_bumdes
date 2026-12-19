<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Verifikasi Keuangan - BUMDes Sambimulyo</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');
        body { font-family: 'Montserrat', sans-serif; font-size: 10.5px; color: #1e293b; }
        .kop-container { width: 100%; border-bottom: 3px double #163A5F; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-table td { border: none; padding: 0; vertical-align: middle; }
        .kop-logo { width: 85px; text-align: left; }
        .kop-logo img { height: 75px; width: auto; }
        .kop-text { text-align: center; }
        .kop-text h1 { margin: 0; font-size: 18px; font-weight: 700; color: #163A5F; letter-spacing: 0.5px; }
        .kop-text p { margin: 3px 0 0 0; font-size: 10px; color: #334155; }
        .judul { text-align: center; font-size: 13px; font-weight: 700; color: #163A5F; text-decoration: underline; margin-bottom: 16px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11px; }
        .meta-table td { border: none; padding: 2px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #163A5F; padding: 6px 8px; vertical-align: top; }
        .data-table th { background-color: #E9F1FF; color: #163A5F; text-align: center; font-weight: 600; }
        .text-right { text-align: right; font-variant-numeric: tabular-nums; }
        .text-center { text-align: center; font-variant-numeric: tabular-nums; }
        .signature { width: 220px; float: right; text-align: center; margin-top: 25px; font-size: 11px; }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('images/logo-bumdes.png');
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';
    @endphp

    <div class="kop-container">
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" alt="Logo BUMDes">
                    @endif
                </td>
                <td class="kop-text">
                    <h1>BUMDes SAMBIMULYO</h1>
                    <p>Jl. Candi Ijo, Gn. Sari, Sambirejo, Kec. Prambanan, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55572</p>
                    <p>No. Tlp: (0274) 487-711 | email: bumdessambimulyo@gmail.com</p>
                </td>
                <td style="width: 85px;"></td>
            </tr>
        </table>
    </div>

    <div class="judul">LAPORAN VERIFIKASI KEUANGAN</div>

    <table class="meta-table">
        <tr>
            <td width="60%">
                <strong>Periode</strong> : {{ $periodeLabel }}<br>
                <strong>Tanggal Cetak</strong> : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </td>
            <td width="40%" class="text-right" style="font-weight: bold;">Dokumen Resmi</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="17%">Unit Usaha</th>
                <th width="12%">Periode</th>
                <th width="11%">Status Verifikasi</th>
                <th width="12%">Tanggal Verifikasi</th>
                <th width="14%">Verifikator</th>
                <th>Catatan Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $index => $laporan)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $laporan->periode->unitUsaha->nama_unit_usaha }}</td>
                <td class="text-center">{{ $laporan->periode->bulan }} {{ $laporan->periode->tahun }}</td>
                <td class="text-center">{{ $laporan->status_verifikasi }}</td>
                <td class="text-center">{{ $laporan->tanggal_verifikasi ? \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d-m-Y') : '-' }}</td>
                <td class="text-center">{{ $laporan->admin->nama_admin ?? '-' }}</td>
                <td>{{ $laporan->catatan_verifikasi ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data verifikasi pada rentang periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <p>Yogyakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Admin Penerbit Laporan,</p>
        <br><br><br>
        <p style="font-weight: 700; text-decoration: underline; color:#163A5F;">{{ Auth::guard('admin')->user()->nama_admin ?? 'Sugi Muslimah, S.Pd' }}</p>
    </div>

</body>
</html>