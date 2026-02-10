{{-- File: resources/views/pages/admin/pembayaran/pdf/surat-peringatan-single.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Peringatan - {{ $warga->nama_lengkap }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #000;
            padding: 20mm;
        }
        
        .kop-surat {
            text-align: center;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        
        .kop-surat h1 {
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 2px;
            text-transform: uppercase;
            color: #667eea;
        }
        
        .kop-surat p {
            font-size: 8pt;
            margin: 0;
            color: #555;
            line-height: 1.3;
        }
        
        .nomor-surat {
            margin: 8px 0;
            font-size: 9pt;
            background: #f8f9fa;
            padding: 6px 8px;
            border-radius: 4px;
        }
        
        .nomor-surat table {
            width: 100%;
        }
        
        .nomor-surat td {
            padding: 1px 0;
            vertical-align: top;
        }
        
        .nomor-surat td:first-child {
            width: 15%;
            font-weight: 600;
        }
        
        .nomor-surat td:nth-child(2) {
            width: 2%;
        }
        
        .judul-surat {
            text-align: center;
            margin: 8px 0;
        }
        
        .judul-surat h3 {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            color: #dc3545;
        }
        
        .isi-surat {
            text-align: justify;
            margin: 8px 0;
            font-size: 9.5pt;
        }
        
        .isi-surat p {
            margin-bottom: 6px;
        }
        
        .penerima {
            margin-bottom: 8px;
        }
        
        .data-warga {
            margin: 8px 0;
            background: #f8f9fa;
            padding: 6px 8px;
            border-radius: 4px;
            border-left: 3px solid #667eea;
        }
        
        .data-warga table {
            width: 100%;
            font-size: 9pt;
        }
        
        .data-warga td {
            padding: 1px 0;
            vertical-align: top;
        }
        
        .data-warga td:first-child {
            width: 28%;
            font-weight: 600;
            color: #555;
        }
        
        .data-warga td:nth-child(2) {
            width: 2%;
        }
        
        .tunggakan-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffe8a1 100%);
            border: 2px solid #ffc107;
            padding: 8px 10px;
            margin: 8px 0;
            border-radius: 5px;
        }
        
        .tunggakan-box h4 {
            color: #856404;
            margin-bottom: 4px;
            font-size: 10pt;
        }
        
        .tunggakan-detail {
            display: flex;
            justify-content: space-between;
            font-size: 9pt;
            margin-bottom: 4px;
        }
        
        .periode-list {
            margin: 3px 0;
            padding-left: 12px;
            font-size: 8.5pt;
            column-count: 3;
            column-gap: 8px;
            line-height: 1.3;
        }
        
        .periode-list li {
            margin: 0;
            break-inside: avoid;
            padding: 1px 0;
        }
        
        .total-tunggakan {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 6px 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            margin: 4px 0 0 0;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
        }

        .total-tunggakan .label {
            font-size: 8pt;
            opacity: 0.95;
            display: inline-block;
            margin-right: 5px;
        }

        .total-tunggakan .amount {
            font-size: 12pt;
            font-weight: bold;
        }
        
        .info-pembayaran {
            background: #e3f2fd;
            padding: 8px 10px;
            border-radius: 4px;
            border-left: 3px solid #2196f3;
            margin: 8px 0;
        }
        
        .info-pembayaran h5 {
            font-size: 9.5pt;
            margin-bottom: 4px;
            color: #1565c0;
            font-weight: bold;
        }
        
        .info-pembayaran p {
            font-size: 9pt;
            margin: 3px 0;
            line-height: 1.5;
        }
        
        .warning-box {
            background: #ffebee;
            padding: 8px 10px;
            border-left: 3px solid #f44336;
            margin: 8px 0;
            border-radius: 4px;
        }
        
        .warning-box h5 {
            font-size: 9.5pt;
            margin-bottom: 3px;
            color: #c62828;
            font-weight: bold;
        }
        
        .warning-box p {
            margin: 0;
            font-size: 9pt;
            line-height: 1.5;
        }
        
        .ttd {
            margin-top: 12px;
            float: right;
            text-align: center;
            width: 150px;
        }
        
        .ttd p {
            margin: 2px 0;
            font-size: 9pt;
        }
        
        .ttd-space {
            height: 50px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
        }
        
        .footer {
            clear: both;
            margin-top: 50px;
            padding-top: 6px;
            border-top: 1px solid #ddd;
            font-size: 7pt;
            text-align: center;
            color: #999;
        }
        
        @page {
            margin: 20mm;
            size: A4;
        }
    </style>
</head>
<body>
    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <h1>PAMSIMAS DESA BAGAN MELIBUR</h1>
        <p>RW 03, Dusun 03, Desa Bagan Melibur, Kec. Merbau, Kab. Kepulauan Meranti, Riau - 28752</p>
        <p>E-PAMSIMAS | Sistem Layanan Air Bersih Masyarakat</p>
    </div>

    {{-- NOMOR SURAT --}}
    <div class="nomor-surat">
        <table>
            <tr>
                <td>Nomor</td>
                <td>:</td>
                <td>{{ $nomorSurat }}</td>
            </tr>
            <tr>
                <td>Perihal</td>
                <td>:</td>
                <td><strong>Peringatan Tunggakan Iuran Air PAMSIMAS</strong></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y') }}</td>
            </tr>
        </table>
    </div>

    {{-- JUDUL --}}
    <div class="judul-surat">
        <h3>SURAT PERINGATAN</h3>
    </div>

    {{-- ISI SURAT --}}
    <div class="isi-surat">
        {{-- ✅ PENERIMA OTOMATIS BERDASARKAN GENDER --}}
        <div class="penerima">
            <p>
                <strong>Kepada Yth. 
                    @if(strtolower($warga->jenis_kelamin) === 'laki-laki' || strtolower($warga->jenis_kelamin) === 'l')
                        Bapak
                    @else
                        Ibu
                    @endif
                    {{ $warga->nama_lengkap }}
                </strong><br>
                {{ $warga->alamat }}
            </p>
        </div>

        <p>Dengan hormat, Berdasarkan catatan pembayaran kami, terdapat <strong>tunggakan iuran air bersih</strong> atas nama:</p>

        <div class="data-warga">
            <table>
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td>{{ $warga->nama_lengkap }}</td>
                </tr>
                <tr>
                    <td>No. Pendaftaran</td>
                    <td>:</td>
                    <td>{{ $warga->nomor_pendaftaran }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td>{{ $warga->alamat }}, RT {{ str_pad($warga->rt_id, 2, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr>
                    <td>No. HP</td>
                    <td>:</td>
                    <td>{{ $warga->no_hp ?? '-' }}</td>
                </tr>
            </table>
        </div>

        {{-- BOX TUNGGAKAN --}}
        <div class="tunggakan-box">
            <h4>RINCIAN TUNGGAKAN:</h4>
            <div class="tunggakan-detail">
                <span><strong>Jumlah Bulan:</strong> {{ $jumlah_periode }} bulan</span>
                <span><strong>Tarif/Bulan:</strong> Rp {{ number_format($tarifPerBulan, 0, ',', '.') }}</span>
            </div>
            
            <p style="margin: 2px 0; font-size: 9pt;"><strong>Periode Belum Dibayar:</strong></p>
            <ul class="periode-list">
                @foreach($periode_belum_bayar_formatted as $periode)
                <li>{{ $periode }}</li>
                @endforeach
            </ul>
            
            <div class="total-tunggakan">
                <span class="label">TOTAL TUNGGAKAN:</span>
                <span class="amount">Rp {{ number_format($jumlah_periode * $tarifPerBulan, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- ✅ FIXED: BATAS WAKTU +7 HARI OTOMATIS --}}
        <p><strong>Mohon 
            @if(strtolower($warga->jenis_kelamin) === 'laki-laki' || strtolower($warga->jenis_kelamin) === 'l')
                Bapak
            @else
                Ibu
            @endif
            untuk segera melunasi tunggakan paling lambat tanggal 
            {{ \Carbon\Carbon::parse($tanggal)->addDays(7)->locale('id')->translatedFormat('d F Y') }}.
        </strong></p>

        {{-- INFO PEMBAYARAN --}}
        <div class="info-pembayaran">
            <h5>Cara Pembayaran:</h5>
            <p>Pembayaran dapat dilakukan dengan <strong>langsung ke Ketua RT</strong> setempat di lingkungan 
                @if(strtolower($warga->jenis_kelamin) === 'laki-laki' || strtolower($warga->jenis_kelamin) === 'l')
                    Bapak
                @else
                    Ibu
                @endif
                atau <strong>langsung ke Pengelola PAMSIMAS RW 03</strong>.
            </p>
        </div>

        {{-- WARNING BOX --}}
        <div class="warning-box">
            <h5>PERINGATAN PENTING:</h5>
            <p>Jika tunggakan tidak dilunasi hingga batas waktu yang ditentukan, kami terpaksa akan <strong>memutus sambungan air</strong> sesuai ketentuan yang berlaku untuk menjaga keberlangsungan layanan bagi warga lainnya.</p>
        </div>

        <p>Demikian surat ini kami sampaikan. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>
    </div>

    {{-- TANDA TANGAN --}}
    <div class="ttd">
        {{-- ✅ FIXED: Tanggal TTD sama dengan tanggal surat --}}
        <p>{{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
        <p><strong>Ketua RW 03 Dusun 03</strong></p>
        <p><strong>Desa Bagan Melibur</strong></p>
        <div class="ttd-space"></div>
        <p class="ttd-name">Sudarmaji</p>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Dokumen dibuat otomatis oleh Sistem E-PAMSIMAS | Dicetak: {{ Carbon\Carbon::now()->locale('id')->translatedFormat('d/m/Y H:i') }} WIB</p>
    </div>
</body>
</html>
