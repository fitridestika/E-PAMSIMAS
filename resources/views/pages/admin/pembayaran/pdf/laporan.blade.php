<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $judul ?? 'Laporan Pembayaran' }}</title>
    <style>
        @page { margin: 18mm 15mm; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #253047; }
        .header { text-align: center; border-bottom: 3px solid #667eea; margin-bottom: 24px; padding-bottom: 12px; }
        .header h1 { color: #667eea; margin:0 0 2px 0; font-size: 20px;}
        .header p { margin:2px 0; font-size:11px; color: #4e5b7f; }
        .info-box { background: #f8f9fa; padding: 7px 12px; border-radius: 6px; margin-bottom: 12px; border-left: 4px solid #667eea; }
        .info-box table { width: 100%; font-size: 10px; }
        .summary-row td { padding: 4px 7px; border-bottom: 1px solid #e9ecef; }
        .section-title { color: #354080; font-size: 13px; border-bottom:2px solid #667eea; padding-bottom:3px; margin-top:19px; margin-bottom:7px; }
        table.data { width:100%; border-collapse:collapse; margin-top:7px; border: 2px solid #667eea; }
        table.data th { background: #667eea; color: white; font-size:10px;font-weight:700; padding:8px; border: 1px solid #4e5b7f; }
        table.data td { font-size:11px; padding:7px; border: 1px solid #ccc; }
        .status { border-radius:2px; font-size:10px; font-weight:700; padding:2px 7px; letter-spacing:1px;}
        .status.lunas { background: #d4edda; color: #155724;}
        .status.pending { background: #fff3cd; color: #856404;}
        .footer { margin-top: 18px; font-size: 10px; text-align:right; color:#6c757d;}
        .total-row { background: #fff3cd !important; font-weight: bold;}
        .tunggakan-highlight { background: #ffebee !important; color: #c62828; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PEMBAYARAN PAMSIMAS</h1>
        <p>RW 03, Dusun 03, Desa Bagan Melibur, Kecamatan Merbau, Kepulauan Meranti, Riau - 28752</p>
        <p>E-PAMSIMAS | Sistem Layanan Air Bersih Masyarakat</p>
        <p style="font-size:10px;">Dicetak: {{ \Carbon\Carbon::parse($tanggal ?? now())->locale('id')->translatedFormat('d F Y') }}</p>
    </div>

    <div class="info-box">
        <table>
            <tr class="summary-row">
                <td width="25%"><strong>RT</strong></td>
                <td width="25%">: {{ $rt ?? '-' }}</td>
                <td width="25%"><strong>Periode</strong></td>
                <td width="25%">: {{ $periodeFormatted ?? \Carbon\Carbon::now()->locale('id')->translatedFormat('F Y') }}</td>
            </tr>
            <tr class="summary-row">
                <td><strong>Total Transaksi</strong></td>
                <td>: {{ $totalTransaksi ?? 0 }}</td>
                <td><strong>Lunas</strong></td>
                <td>: {{ $totalLunas ?? 0 }}</td>
            </tr>
            <tr class="summary-row">
                <td><strong>Pending</strong></td>
                <td>: {{ $totalPending ?? 0 }}</td>
                <td><strong>Total Pemasukan</strong></td>
                <td>: Rp {{ number_format($totalPembayaran ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="summary-row tunggakan-highlight">
                <td><strong>Total Tunggakan</strong></td>
                <td colspan="3">: Rp {{ number_format($totalTunggakan ?? 0, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="section-title">Detail Pembayaran Warga</div>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Warga</th>
                <th>Periode</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
        @foreach($pembayaran as $index => $item)
            @php
                $namaWarga = $item->nama_warga ?? '-';
                
                // ✅ Format Periode (Bahasa Indonesia)
                try {
                    $periodeTampil = \Carbon\Carbon::createFromFormat('Y-m', $item->periode)
                                        ->locale('id')
                                        ->translatedFormat('F Y');
                } catch (\Exception $e) {
                    $periodeTampil = $item->periode ?? '-';
                }
                
                $jumlahTampil = 'Rp ' . number_format($item->jumlah ?? 0, 0, ',', '.');
                $status = $item->status ?? 'pending';
                
                // ✅ Format Tanggal (Bahasa Indonesia)
                if ($item->tanggal) {
                    try {
                        $tanggalTampil = \Carbon\Carbon::parse($item->tanggal)
                                            ->locale('id')
                                            ->translatedFormat('d/m/Y');
                    } catch (\Exception $e) {
                        $tanggalTampil = '-';
                    }
                } else {
                    $tanggalTampil = '-';
                }
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $namaWarga }}</td>
                <td>{{ $periodeTampil }}</td>
                <td>{{ $jumlahTampil }}</td>
                <td>
                    <span class="status {{ $status }}">{{ strtoupper($status) }}</span>
                </td>
                <td>{{ $tanggalTampil }}</td>
            </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="3" style="text-align:right;"><strong>Total Pembayaran Lunas:</strong></td>
            <td colspan="3"><strong>Rp {{ number_format($totalPembayaran ?? 0, 0, ',', '.') }}</strong></td>
        </tr>
        </tbody>
    </table>
    
    <div class="footer">
        Dicetak otomatis oleh Admin E-PAMSIMAS - {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d-m-Y H:i:s') }}
    </div>
</body>
</html>
