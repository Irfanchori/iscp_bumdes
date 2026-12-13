<!DOCTYPE html>
<html>
<head>
    <title>Laporan Verifikasi Keuangan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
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

    <h3 style="text-align: center; margin-bottom: 20px;">REKAPITULASI LAPORAN VERIFIKASI KEUANGAN</h3>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Unit Usaha</th>
                <th>Periode</th>
                <th>Status Verifikasi</th>
                <th>Tanggal Verifikasi</th>
                <th>Catatan Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporans as $index => $laporan)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $laporan->periode->unitUsaha->nama_unit_usaha }}</td>
                <td>{{ $laporan->periode->bulan }} {{ $laporan->periode->tahun }}</td>
                <td class="text-center">{{ $laporan->status_verifikasi }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d-m-Y') }}</td>
                <td>{{ $laporan->catatan_verifikasi ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature">
        <p>Yogyakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Verifikator,</p>
        <br><br><br>
        <p style="font-weight: bold; text-decoration: underline;">Sugi Muslimah, S.Pd</p>
    </div>

</body>
</html>