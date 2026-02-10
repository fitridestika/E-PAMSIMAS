<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Warga Terdaftar - {{ $data->nama_lengkap }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #f5f8fa;
            margin: 0;
            padding: 18px;
        }
        .surat-container {
            background: #fff;
            border: 1.5px solid #e3e6ee;
            border-radius: 11px;
            max-width: 820px;
            margin: 28px auto;
            box-shadow: 0 5px 24px 0 rgba(43,72,171,0.11);
            overflow: hidden;
        }
        
        /* ✅ KOP SURAT BARU - KONSISTEN DENGAN DOKUMEN LAIN */
        .kop-resmi {
            text-align: center;
            padding: 20px 40px 14px 40px;
            border-bottom: 3px solid #667eea;
        }
        .kop-title {
            color: #667eea;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 0 0 6px 0;
            text-transform: uppercase;
        }
        .kop-address {
            font-size: 11.5px;
            color: #4e5b7f;
            line-height: 1.6;
            margin: 3px 0;
        }
        
        .content {
            padding: 0 40px 28px 40px;
        }
        .nomor-surat {
            font-size: 11px;
            color: #555;
            font-style: italic;
            text-align: left;
            margin: 18px 0 12px 0;
        }
        .intro-text {
            text-align: justify;
            font-size: 12.5px;
            line-height: 1.7;
            margin-bottom: 23px;
            text-indent: 38px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .data-table tr {
            border-bottom: 1px solid #ecf0f6;
        }
        .data-table td {
            padding: 7px 4px;
            font-size: 13px;
        }
        .data-table td:first-child {
            width: 170px;
            font-weight: 700;
            color: #667eea;
        }
        .data-table td:nth-child(2) {
            width: 13px;
            color: #667eea;
        }
        .data-table td:last-child {
            color: #222;
        }
        .badge {
            padding: 5px 13px;
            border-radius: 20px;
            font-size: 11px;
            color: #fff;
            font-weight: 600;
            display: inline-block;
        }
        .badge.success { background: #28a745; }
        .badge.warning { background: #f1c40f; color: #222; }
        .badge.danger { background: #e74c3c; }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #667eea;
            text-align: left;
            letter-spacing: 1px;
            border-left: 4px solid #667eea;
            padding-left: 12px;
            margin: 8px 0 8px 0;
        }
        .login-box {
            background: #f8f9fa;
            border: 2px solid #667eea;
            border-radius: 7px;
            padding: 10px 18px;
            margin: 10px 0 10px 0;
        }
        .login-table {
            width: 100%;
            border-collapse: collapse;
        }
        .login-table td {
            padding: 6px 4px;
            font-size: 13.1px;
        }
        .login-table td:first-child {
            width: 155px;
            font-weight: 700;
            color: #667eea;
        }
        .login-table td:nth-child(2) {
            color: #667eea;
            width: 13px;
            text-align: center;
        }
        .login-table td:last-child {
            color: #202020;
            font-family: 'Consolas', 'Courier New', monospace;
            letter-spacing: 1px;
            font-size: 13.5px;
            font-weight: bold;
        }
        .notice {
            background: #fff7de;
            border-left: 4px solid #ffc107;
            padding: 12px 18px;
            margin: 12px 0 0 0;
            font-size: 11.3px;
            line-height: 1.53;
            color: #444;
            border-radius: 4px;
        }
        .notice strong { color: #d17a04; }
        .footer {
            text-align: center;
            margin-top: 27px;
            padding: 13px 0 2px 0;
            color: #888;
            font-size: 10px;
            border-top: 1.3px solid #e0e0e0;
            font-style: italic;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .surat-container {
                box-shadow: none;
                border-radius: 0;
                border: none;
                margin: 0;
            }
            .kop-resmi, .badge, .login-box, .notice {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        @media (max-width: 640px) {
            .surat-container { padding: 0; }
            .kop-resmi, .content { padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="surat-container">
        {{-- ✅ KOP SURAT BARU --}}
        <div class="kop-resmi">
            <div class="kop-title">PAMSIMAS DESA BAGAN MELIBUR</div>
            <p class="kop-address">RW 03, Dusun 03, Desa Bagan Melibur, Kec. Merbau, Kab. Kepulauan Meranti, Riau - 28752</p>
            <p class="kop-address">E-PAMSIMAS | Sistem Layanan Air Bersih Masyarakat</p>
        </div>

        <div class="content">
            <div class="nomor-surat">Nomor: {{ $data->nomor_pendaftaran }}/PAMSIMAS-BM/{{ date('Y') }}</div>
            <p class="intro-text">
                Dengan surat ini, Pengurus PAMSIMAS Desa Bagan Melibur menyatakan bahwa warga berikut 
                telah terdaftar secara sah sebagai peserta di sistem E-PAMSIMAS dan berhak mengakses seluruh 
                layanan terkait sesuai data di bawah ini.
            </p>
            
            <!-- Data Warga -->
            <table class="data-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><strong>{{ $data->nama_lengkap }}</strong></td>
                </tr>
                <tr>
                    <td>Nomor Pendaftaran</td>
                    <td>:</td>
                    <td><strong>{{ $data->nomor_pendaftaran }}</strong></td>
                </tr>
                <tr>
                    <td>Tanggal Pendaftaran</td>
                    <td>:</td>
                    <td>{{ $data->created_at ? \Carbon\Carbon::parse($data->created_at)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td>{{ $data->alamat }}</td>
                </tr>
                <tr>
                    <td>RT</td>
                    <td>:</td>
                    <td>{{ $data->rt ? $data->rt->name : '-' }}</td>
                </tr>
                <tr>
                    <td>Nomor HP</td>
                    <td>:</td>
                    <td>{{ $data->no_hp }}</td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td>{{ $data->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>:</td>
                    <td>{{ $data->tanggal_lahir ? \Carbon\Carbon::parse($data->tanggal_lahir)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td>Status Akun</td>
                    <td>:</td>
                    <td>
                        <span class="badge {{ $data->status == 'aktif' ? 'success' : ($data->status == 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($data->status) }}
                        </span>
                    </td>
                </tr>
            </table>
            
            <div class="section-title">Informasi Login Aplikasi</div>
            <div class="login-box">
                <table class="login-table">
                    <tr>
                        <td>Nomor Pendaftaran</td>
                        <td>:</td>
                        <td>{{ $data->nomor_pendaftaran }}</td>
                    </tr>
                    <tr>
                        <td>Kode Akses</td>
                        <td>:</td>
                        <td>{{ $data->plain_kode_akses ?? '*** Tidak tersedia ***' }}</td>
                    </tr>
                </table>
            </div>
            
            <div class="notice">
                <strong>Catatan Penting:</strong> 
                Silakan menggunakan nomor pendaftaran dan kode akses yang tertera di atas 
                untuk melakukan akses ke aplikasi E-PAMSIMAS.
            </div>
            
            <div class="footer">
                Dicetak otomatis oleh Sistem E-PAMSIMAS Desa Bagan Melibur © {{ date('Y') }}<br>
            </div>
        </div>
    </div>
</body>
</html>
