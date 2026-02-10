{{-- File: resources/views/pages/admin/laporan-keuangan/pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan {{ \Carbon\Carbon::parse($periode.'-01')->locale('id')->translatedFormat('F Y') }}</title>
    <style>
        @page { margin: 18mm 15mm; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #253047; }
        
        /* HEADER */
        .header { 
            text-align: center; 
            border-bottom: 3px solid #667eea; 
            margin-bottom: 24px; 
            padding-bottom: 12px; 
        }
        .header h1 { 
            color: #667eea; 
            margin: 0 0 2px 0; 
            font-size: 20px;
        }
        .header p { 
            margin: 2px 0; 
            font-size: 11px; 
            color: #4e5b7f; 
        }
        
        /* ✅ INFO BOX - LEBIH RINGKAS */
        .info-box { 
            background: #f8f9fa; 
            padding: 7px 12px; 
            border-radius: 6px; 
            margin-bottom: 12px; 
            border-left: 4px solid #667eea; 
        }
        .info-box table { 
            width: 100%; 
            font-size: 10px; 
        }
        .summary-row td { 
            padding: 4px 7px; 
            border-bottom: 1px solid #e9ecef; 
        }
        
        /* SECTION TITLE */
        .section-title { 
            color: #354080; 
            font-size: 13px; 
            border-bottom: 2px solid #667eea; 
            padding-bottom: 3px; 
            margin-top: 19px; 
            margin-bottom: 7px; 
        }
        
        /* TABLE - GARIS JELAS */
        table.data { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 7px; 
            border: 2px solid #667eea;
        }
        table.data th { 
            background: #667eea; 
            color: white; 
            font-size: 10px;
            font-weight: 700; 
            padding: 8px; 
            border: 1px solid #4e5b7f;
        }
        table.data td { 
            font-size: 10px; 
            padding: 7px; 
            border: 1px solid #ccc;
            vertical-align: top;
        }
        
        /* DETAIL BOXES */
        .pemasukan-box {
            background: #e7f9ef;
            padding: 4px 6px;
            border-radius: 3px;
            border-left: 3px solid #28a745;
            margin-bottom: 3px;
        }
        .pemasukan-box .rt {
            display: block;
            margin: 2px 0;
            font-size: 9px;
            line-height: 1.4;
        }
        .pemasukan-box .rt strong { color: #0066cc; }
        .pemasukan-box .rt .belum-lunas { color: #dc3545; font-size: 8px; } /* ✅ BARU */
        
        .pemasukan-total {
            background: #28a745;
            color: white;
            padding: 4px 6px;
            text-align: center;
            font-weight: bold;
            border-radius: 3px;
            margin-top: 4px;
            font-size: 10px;
        }
        
        .pengeluaran-box {
            background: #fff3cd;
            padding: 4px 6px;
            border-radius: 3px;
            border-left: 3px solid #ffc107;
            margin-bottom: 3px;
        }
        .pengeluaran-box strong {
            color: #856404;
            font-size: 10px;
        }
        
        .keterangan-box {
            background: #f8f9fa;
            padding: 4px 6px;
            border-radius: 3px;
            border-left: 3px solid #667eea;
            margin-bottom: 3px;
        }
        .keterangan-box strong {
            color: #2c3e50;
            font-size: 10px;
        }
        .keterangan-box small {
            font-style: italic;
            color: #6c757d;
            display: block;
            margin-top: 2px;
            font-size: 8px;
        }
        
        .saldo {
            background: #d4edda;
            padding: 5px 7px;
            text-align: right;
            font-weight: bold;
            border-radius: 3px;
            color: #155724;
            font-size: 10px;
        }
        .saldo.minus {
            background: #f8d7da;
            color: #721c24;
        }
        
        /* FOOTER TABEL */
        .total-row { 
            background: #fff3cd !important; 
            font-weight: bold;
        }
        
        /* FOOTER */
        .footer { 
            margin-top: 18px; 
            font-size: 10px; 
            text-align: right; 
            color: #6c757d;
        }
        
        .tc { text-align: center; }
        .tr { text-align: right; }
        .kosong { text-align: center; color: #999; font-style: italic; font-size: 9px; }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="header">
        <h1>LAPORAN KEUANGAN PAMSIMAS</h1>
        <p>RW 03, Dusun 03, Desa Bagan Melibur, Kecamatan Merbau, Kepulauan Meranti, Riau - 28752</p>
        <p>E-PAMSIMAS | Sistem Layanan Air Bersih Masyarakat</p>
        <p style="font-size:10px;">Dicetak: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
    </div>


    {{-- ✅ INFO BOX - RINGKAS (TANPA TOTAL PEMASUKAN/PENGELUARAN/SISA KAS) --}}
    <div class="info-box">
        <table>
            <tr class="summary-row">
                <td width="25%"><strong>Jenis Laporan</strong></td>
                <td width="25%">: Laporan Keuangan</td>
                <td width="25%"><strong>Periode</strong></td>
                <td width="25%">: {{ \Carbon\Carbon::parse($periode.'-01')->locale('id')->translatedFormat('F Y') }}</td>
            </tr>
        </table>
    </div>


    {{-- SECTION TITLE --}}
    <div class="section-title">Detail Transaksi Keuangan</div>


    {{-- TABLE --}}
    <table class="data">
        <thead>
            <tr>
                <th width="10%">TANGGAL</th>
                <th width="30%">PEMASUKAN</th>
                <th width="15%">PENGELUARAN</th>
                <th width="30%">KETERANGAN</th>
                <th width="15%">SALDO</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $item)
                <tr>
                    {{-- TANGGAL --}}
                    <td class="tc">
                        @if($item['tipe'] == 'pemasukan')
                            <strong style="color: #28a745; font-size: 10px;">
                                {{ \Carbon\Carbon::parse($item['tanggal'])->locale('id')->translatedFormat('M Y') }}
                            </strong>
                            <br><small style="font-size: 8px; color: #6c757d;">Pemasukan</small>
                        @else
                            <strong style="font-size: 10px;">{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</strong>
                        @endif
                    </td>


                    {{-- PEMASUKAN --}}
                    <td>
                        @if(!empty($item['pemasukan']))
                            <div class="pemasukan-box">
                                @foreach($item['pemasukan'] as $bayar)
                                    <span class="rt">
                                        <strong>{{ $bayar['rt_name'] }}</strong>: 
                                        {{ $bayar['jumlah_warga_lunas'] }} lunas = Rp {{ number_format($bayar['total'], 0, ',', '.') }}
                                        {{-- ✅ TAMBAH INFO BELUM LUNAS --}}
                                        @if($bayar['jumlah_warga_belum_lunas'] > 0)
                                            <span class="belum-lunas">
                                                ({{ $bayar['jumlah_warga_belum_lunas'] }} belum = Rp {{ number_format($bayar['iuran_belum_bayar'], 0, ',', '.') }})
                                            </span>
                                        @endif
                                    </span>
                                @endforeach
                            </div>
                            <div class="pemasukan-total">
                                Rp {{ number_format($item['total_pemasukan'], 0, ',', '.') }}
                            </div>
                        @else
                            <div class="kosong">-</div>
                        @endif
                    </td>


                    {{-- PENGELUARAN --}}
                    <td class="tr">
                        @if(!empty($item['pengeluaran']))
                            @foreach($item['pengeluaran'] as $keluar)
                                <div class="pengeluaran-box">
                                    <strong>Rp {{ number_format($keluar['jumlah'], 0, ',', '.') }}</strong>
                                </div>
                            @endforeach
                        @else
                            <div class="kosong">-</div>
                        @endif
                    </td>


                    {{-- KETERANGAN --}}
                    <td>
                        @if(!empty($item['pengeluaran']))
                            @foreach($item['pengeluaran'] as $keluar)
                                <div class="keterangan-box">
                                    <strong>{{ $keluar['keterangan'] }}</strong>
                                    @if($keluar['catatan'])
                                        <small>{{ $keluar['catatan'] }}</small>
                                    @endif
                                </div>
                            @endforeach
                        @elseif($item['tipe'] == 'pemasukan')
                            <div style="padding: 4px 6px; background: #e7f9ef; border-radius: 3px; border-left: 3px solid #28a745;">
                                <strong style="color: #28a745; font-size: 10px;">Iuran Air Bersih</strong>
                            </div>
                        @else
                            <div class="kosong">-</div>
                        @endif
                    </td>


                    {{-- SALDO --}}
                    <td>
                        <div class="saldo {{ $item['saldo'] < 0 ? 'minus' : '' }}">
                            Rp {{ number_format($item['saldo'], 0, ',', '.') }}
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 25px; color: #999;">
                        <strong style="font-size: 11px;">Tidak ada transaksi untuk periode ini</strong>
                    </td>
                </tr>
            @endforelse
            
            {{-- TOTAL ROW --}}
            @if(!empty($laporan))
            <tr class="total-row">
                <td colspan="5" style="padding: 10px 7px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td width="25%" style="text-align: left; border: none; padding: 3px;">
                                <strong style="font-size: 9px;">TOTAL PEMASUKAN</strong><br>
                                <span style="font-size: 11px; font-weight: bold;">Rp {{ number_format($totalPemasukanBulan, 0, ',', '.') }}</span>
                            </td>
                            <td width="25%" style="text-align: center; border: none; padding: 3px;">
                                <strong style="font-size: 9px;">TOTAL PENGELUARAN</strong><br>
                                <span style="font-size: 11px; font-weight: bold;">Rp {{ number_format($totalPengeluaranBulan, 0, ',', '.') }}</span>
                            </td>
                            <td width="25%" style="text-align: center; border: none; padding: 3px;">
                                {{-- ✅ TAMBAH INFO BELUM LUNAS --}}
                                <strong style="font-size: 9px; color: #dc3545;">BELUM LUNAS</strong><br>
                                <span style="font-size: 10px; font-weight: bold; color: #dc3545;">
                                    {{ $totalWargaBelumLunasSemuaRT }} org<br>
                                    Rp {{ number_format($totalIuranBelumBayar, 0, ',', '.') }}
                                </span>
                            </td>
                            <td width="25%" style="text-align: right; border: none; padding: 3px;">
                                <strong style="font-size: 9px;">SISA KAS</strong><br>
                                <span style="font-size: 12px; font-weight: bold;">Rp {{ number_format($sisaKas, 0, ',', '.') }}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            @endif
        </tbody>
    </table>


    {{-- ✅ FOOTER - DENGAN JAM --}}
    <div class="footer">
        Dicetak otomatis oleh Admin E-PAMSIMAS - {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d-m-Y H:i:s') }}
    </div>
</body>
</html>
