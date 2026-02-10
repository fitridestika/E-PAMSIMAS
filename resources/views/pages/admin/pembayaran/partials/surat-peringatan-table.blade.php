<style>
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    
    .modern-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }
    
    .modern-table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        text-align: center;
        padding: 16px 12px;
        font-size: 13px;
        text-transform: uppercase;
        border: none;
    }
    
    .modern-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .modern-table tbody tr:hover {
        background: linear-gradient(to right, #f8f9ff, #ffffff);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }
    
    .modern-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 14px;
        border: none;
    }
    
    .cell-no {
        font-weight: 600;
        color: #6c757d;
        text-align: center;
    }
    
    .cell-rt {
        text-align: center;
    }
    
    .rt-badge-small {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    
    .btn-download {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white !important;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn-download:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(220, 53, 69, 0.4);
        color: white !important;
    }
    
    .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .alert i {
        font-size: 20px;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-left: 4px solid #2196f3;
        color: #0d47a1;
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        border-left: 4px solid #28a745;
        color: #155724;
    }
    
</style>

@if(isset($error))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Terjadi Kesalahan:</strong><br>
            {{ $error }}
        </div>
    </div>
@elseif(count($listSurat) > 0)
    <div class="alert alert-success" style="margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i>
        <div>
            Ditemukan <strong>{{ count($listSurat) }} warga</strong> dengan tunggakan di <strong>{{ $rt }}</strong>
        </div>
    </div>

    <div class="table-card">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width:5%">No</th>
                    <th style="width:25%">Nama Warga</th>
                    <th>Alamat</th>
                    <th style="width:8%">RT</th>
                    <th style="width:13%">Download</th>
                </tr>
            </thead>
            <tbody>
                @foreach($listSurat as $i => $surat)
                <tr>
                    <td class="cell-no">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $surat['nama'] }}</strong>
                    </td>
                    <td>{{ $surat['alamat'] ?? '-' }}</td>
                    <td class="cell-rt">
                        <span class="rt-badge-small">
                            RT {{ str_pad($surat['rt'], 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <a class="btn-download"
                           href="{{ route('admin.pembayaran.download-peringatan', $surat['filename']) }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            <i class="fas fa-file-pdf"></i>
                            Download
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-info">
        <i class="fas fa-smile"></i>
        <div>
            <strong>Tidak ada warga yang menunggak</strong><br>
            Semua warga di <strong>{{ $rt }}</strong> sudah membayar tepat waktu. Bagus sekali!
        </div>
    </div>
@endif