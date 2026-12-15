<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pencatatan Keuangan - BUMDes Sambimulyo</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        .kop-container { width: 100%; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-table { width: 100%; border-collapse: collapse; }
        .kop-table td { border: none; padding: 0; vertical-align: middle; }
        .kop-logo { width: 85px; text-align: left; }
        .kop-logo img { height: 75px; width: auto; }
        .kop-text { text-align: center; }
        .kop-text h1 { margin: 0; font-size: 18px; font-weight: bold; letter-spacing: 0.5px; }
        .kop-text p { margin: 3px 0 0 0; font-size: 10px; color: #333; }
        .judul { text-align: center; font-size: 13px; font-weight: bold; text-decoration: underline; margin-bottom: 16px; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11px; }
        .meta-table td { border: none; padding: 2px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 6px 8px; }
        .data-table th { background-color: #eaeaea; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .tfoot-row { background-color: #eaeaea; font-weight: bold; }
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

    <div class="judul">LAPORAN PENCATATAN KEUANGAN</div>

    <table class="meta-table">
        <tr>
            <td width="50%">
                <strong>Unit Usaha</strong> : {{ $verifikasi->periode->unitUsaha->nama_unit_usaha }}<br>
                <strong>Periode</strong> : {{ $verifikasi->periode->bulan }} {{ $verifikasi->periode->tahun }}
            </td>
            <td width="50%">
                <strong>Status Dokumen</strong> : {{ $verifikasi->status_verifikasi }}<br>
                <strong>Tanggal Cetak</strong> : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="11%">Tanggal</th>
                <th width="12%">No Bukti</th>
                <th>Uraian</th>
                <th width="13%">Pemasukan</th>
                <th width="13%">Pengeluaran</th>
                <th width="14%">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                <td class="text-center">{{ $trx->no_bukti }}</td>
                <td>{{ $trx->uraian }}</td>
                <td class="text-right">{{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}</td>
                <td class="text-right">Rp {{ number_format($trx->saldo, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="tfoot-row">
                <td colspan="4" class="text-center">TOTAL</td>
                <td class="text-right">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <p>Yogyakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Verifikator,</p>
        <br><br><br>
        <p style="font-weight: bold; text-decoration: underline;">Sugi Muslimah, S.Pd</p>
    </div>

</body>
</html>