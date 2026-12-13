<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pencatatan Keuangan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .signature { width: 200px; float: right; text-align: center; margin-top: 30px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>BUMDes SAMBIMULYO</h1>
        <p>Jl. Candi Ijo, Gn. Sari, Sambirejo, Kec. Prambanan, Kabupaten Sleman, DIY 55572</p>
        <p>No. Tlp: (0274) 487-711 | email: bumdessambimulyo@gmail.com</p>
    </div>

    <h3 style="text-align: center; margin-bottom: 20px;">LAPORAN PENCATATAN KEUANGAN</h3>

    <table style="border: none; margin-bottom: 20px;">
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Unit Usaha</strong></td>
            <td style="border: none; padding: 2px 0;">: {{ $verifikasi->periode->unitUsaha->nama_unit_usaha }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Periode</strong></td>
            <td style="border: none; padding: 2px 0;">: {{ $verifikasi->periode->bulan }} {{ $verifikasi->periode->tahun }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px 0;"><strong>Status Dokumen</strong></td>
            <td style="border: none; padding: 2px 0;">: {{ $verifikasi->status_verifikasi }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="15%">No Bukti</th>
                <th>Uraian</th>
                <th width="15%">Pemasukan</th>
                <th width="15%">Pengeluaran</th>
                <th width="15%">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                <td>{{ $trx->no_bukti }}</td>
                <td>{{ $trx->uraian }}</td>
                <td class="text-right">{{ $trx->pemasukan > 0 ? number_format($trx->pemasukan, 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ $trx->pengeluaran > 0 ? number_format($trx->pengeluaran, 0, ',', '.') : '-' }}</td>
                <td class="text-right">{{ number_format($trx->saldo, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f2f2f2;">
                <td colspan="4" class="text-center">TOTAL</td>
                <td class="text-right">{{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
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