<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Laporan Pencatatan Keuangan - BUMDes Sambimulyo</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');
        * { box-sizing: border-box; }
        body { font-family: 'Montserrat', sans-serif; background-color: #F4F6F9; color: #1e293b; margin: 0; padding: 32px 16px; }
        .wrapper { max-width: 960px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; }
        .top-bar h2 { margin: 0; font-size: 22px; font-weight: 700; color: #163A5F; }
        .top-bar p { margin: 4px 0 0 0; font-size: 13px; color: #64748b; }
        .paper { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 40px; box-shadow: 0 2px 8px rgba(22, 58, 95, 0.04); }
        .kop { display: flex; align-items: center; gap: 20px; border-bottom: 3px double #163A5F; padding-bottom: 16px; margin-bottom: 24px; }
        .kop img { height: 80px; width: auto; object-fit: contain; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h1 { margin: 0; font-size: 22px; font-weight: 700; color: #163A5F; letter-spacing: 0.5px; }
        .kop-text p { margin: 4px 0 0 0; font-size: 11px; color: #334155; }
        .judul { text-align: center; font-size: 16px; font-weight: 700; color: #163A5F; text-decoration: underline; margin: 0 0 24px 0; }

        .meta-outer { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 13px; color: #1e293b; }
        .meta-outer > tbody > tr > td { border: none; padding: 0; vertical-align: top; width: 50%; }
        .meta-inner { border-collapse: collapse; }
        .meta-inner td { border: none; padding: 0 0 6px 0; font-size: 13px; line-height: 1.5; }
        .meta-inner tr:last-child td { padding-bottom: 0; }
        .meta-right { text-align: right; }
        .meta-right .meta-inner { margin-left: auto; }
        .meta-right .meta-inner td { text-align: left; }

        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 12px; margin-bottom: 24px; }
        table.data th, table.data td { border: 1px solid #163A5F; padding: 8px 8px; word-wrap: break-word; }
        table.data th { background-color: #E9F1FF; color: #163A5F; font-weight: 600; text-align: center; }
        table.data tfoot td { background-color: #F1F5F9; font-weight: 700; color: #163A5F; }
        .text-center { text-align: center; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .num-right { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .signature { width: 240px; margin-left: auto; text-align: center; font-size: 13px; color: #1e293b; margin-top: 32px; }
        .signature .space { height: 72px; }
        .signature .name { font-weight: 700; text-decoration: underline; color: #163A5F; }
        .actions { display: flex; justify-content: space-between; align-items: center; margin-top: 28px; padding-top: 16px; border-top: 1px solid #E2E8F0; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; transition: all 150ms ease-out; font-family: 'Montserrat', sans-serif; }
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
            <div>
                <h2>Preview Laporan Pencatatan Keuangan</h2>
                <p>Pratinjau dokumen sebelum dicetak atau diunduh (Font: Montserrat).</p>
            </div>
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

            <h2 class="judul">LAPORAN PENCATATAN KEUANGAN</h2>

            <table class="meta-outer">
                <tr>
                    <td>
                        <table class="meta-inner">
                            <tr>
                                <td><strong>Unit Usaha</strong> : {{ $verifikasi->periode->unitUsaha->nama_unit_usaha }}</td>
                            </tr>
                            <tr>
                                <td><strong>Periode</strong> : {{ $verifikasi->periode->bulan }} {{ $verifikasi->periode->tahun }}</td>
                            </tr>
                        </table>
                    </td>
                    <td class="meta-right">
                        <table class="meta-inner" align="right">
                            <tr>
                                <td><strong>Status Dokumen</strong> : {{ $verifikasi->status_verifikasi }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Cetak</strong> : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <table class="data">
                <colgroup>
                    <col style="width: 4%;">
                    <col style="width: 10.5%;">
                    <col style="width: 11.5%;">
                    <col style="width: 21.5%;">
                    <col style="width: 17.5%;">
                    <col style="width: 17.5%;">
                    <col style="width: 17.5%;">
                </colgroup>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nomor Bukti</th>
                        <th>Uraian</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                        <th>Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $idx => $trx)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="text-center">{{ $trx->no_bukti }}</td>
                        <td>{{ $trx->uraian }}</td>
                        <td class="num-right">{{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}</td>
                        <td class="num-right">{{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}</td>
                        <td class="num-right">Rp {{ number_format($trx->saldo, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-center">TOTAL</td>
                        <td class="num-right">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                        <td class="num-right">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                        <td class="num-right">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="signature">
                <p style="margin:0;">Yogyakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p style="margin:4px 0 0 0;">Verifikator,</p>
                <div class="space"></div>
                <p class="name" style="margin:0;">{{ $verifikasi->admin->nama_admin ?? 'Sugi Muslimah, S.Pd' }}</p>
            </div>

            <div class="actions">
                <a href="/admin/laporan-pencatatan" class="btn btn-outline-danger">
                    <x-icon name="arrow-left" /> Kembali
                </a>
                <a href="/admin/laporan-pencatatan/{{ $verifikasi->id_verifikasi }}/cetak" target="_blank" class="btn btn-primary">
                    <x-icon name="printer" /> Cetak PDF
                </a>
            </div>
        </div>
    </div>
</body>
</html>