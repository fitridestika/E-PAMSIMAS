<div class="table-card">
    <div class="table-card-header">
        <h5>
            <i class="fas fa-table"></i>
            Data Pembayaran {{ $rt }}
        </h5>
    </div>
    <div class="table-responsive">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 60px;">
                        <a href="?sort_field=warga_id&sort_order={{ request('sort_field') == 'warga_id' && request('sort_order') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&periode={{ request('periode') }}#{{ strtolower(str_replace(' ', '', $rt)) }}" class="sort-link">
                            <span>No</span>
                            @if(request('sort_field') == 'warga_id')
                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort"></i>
                            @endif
                        </a>
                    </th>
                    <th style="min-width: 180px;">
                        <a href="?sort_field=nama_lengkap&sort_order={{ request('sort_field') == 'nama_lengkap' && request('sort_order') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&periode={{ request('periode') }}#{{ strtolower(str_replace(' ', '', $rt)) }}" class="sort-link">
                            <span>Nama Warga</span>
                            @if(request('sort_field') == 'nama_lengkap')
                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 90px;">
                        <span class="no-sort">RT</span>
                    </th>
                    <th style="width: 130px;">
                        <a href="?sort_field=periode&sort_order={{ request('sort_field') == 'periode' && request('sort_order') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&periode={{ request('periode') }}#{{ strtolower(str_replace(' ', '', $rt)) }}" class="sort-link">
                            <span>Periode</span>
                            @if(request('sort_field') == 'periode')
                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 150px;">
                        <a href="?sort_field=jumlah&sort_order={{ request('sort_field') == 'jumlah' && request('sort_order') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&periode={{ request('periode') }}#{{ strtolower(str_replace(' ', '', $rt)) }}" class="sort-link">
                            <span>Jumlah</span>
                            @if(request('sort_field') == 'jumlah')
                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 120px;">
                        <a href="?sort_field=status&sort_order={{ request('sort_field') == 'status' && request('sort_order') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&periode={{ request('periode') }}#{{ strtolower(str_replace(' ', '', $rt)) }}" class="sort-link">
                            <span>Status</span>
                            @if(request('sort_field') == 'status')
                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort"></i>
                            @endif
                        </a>
                    </th>
                    <th style="width: 140px;">
                        <a href="?sort_field=tanggal&sort_order={{ request('sort_field') == 'tanggal' && request('sort_order') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&periode={{ request('periode') }}#{{ strtolower(str_replace(' ', '', $rt)) }}" class="sort-link">
                            <span>Tanggal</span>
                            @if(request('sort_field') == 'tanggal')
                                <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort"></i>
                            @endif
                        </a>
                    </th>
                    <th style="min-width: 180px;">
                        <span class="no-sort">Keterangan</span>
                    </th>
                    <th style="width: 120px;">
                        <span class="no-sort">Aksi</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                    <tr>
                        <td>
                            <div class="cell-no">{{ $data->firstItem() + $index }}</div>
                        </td>
                        <td>
                            <div class="cell-warga">
                                <i class="fas fa-user-circle"></i>
                                <span>{{ $item->nama_lengkap ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="cell-rt">
                                <span class="rt-badge-small">{{ $item->rt_name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="cell-periode">
                                @if($item->periode)
                                    @php
                                        try {
                                            // ✅ BAHASA INDONESIA
                                            $periodeDate = \Carbon\Carbon::createFromFormat('Y-m', $item->periode);
                                            $periodeFormatted = $periodeDate->locale('id')->translatedFormat('M Y');
                                        } catch (\Exception $e) {
                                            $periodeFormatted = $item->periode;
                                        }
                                    @endphp
                                    <i class="far fa-calendar-alt"></i>
                                    <span>{{ $periodeFormatted }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="cell-jumlah">
                                @if($item->jumlah)
                                    <strong>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</strong>
                                @else
                                    <strong class="text-muted">Rp 30.000</strong>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="cell-status">
                                <span class="status-badge {{ $item->status }}">
                                    <i class="fas fa-{{ $item->status == 'lunas' ? 'check-circle' : 'clock' }}"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="cell-tanggal">
                                @if($item->tanggal)
                                    <i class="far fa-calendar"></i>
                                    <span>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="cell-keterangan">
                                @if($item->pembayaran_id && isset($item->keterangan) && $item->keterangan)
                                    <span class="keterangan-text" title="{{ $item->keterangan }}">
                                        {{ Str::limit($item->keterangan, 40) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="cell-aksi">
                                <button class="btn-riwayat" 
                                        onclick="showRiwayat({{ $item->warga_id }}, '{{ addslashes($item->nama_lengkap ?? 'Warga') }}')"
                                        title="Lihat Riwayat Pembayaran">
                                    <i class="fas fa-history"></i>
                                    <span>Riwayat</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h5>Tidak Ada Data</h5>
                                <p>
                                    @if(request('search'))
                                        Tidak ada hasil untuk pencarian <strong>"{{ request('search') }}"</strong>
                                    @else
                                        Belum ada data warga untuk {{ $rt }}
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <!-- Pagination -->
    @if($data->hasPages())
    <div class="pagination-wrapper">
        <div class="pagination-info">
            Menampilkan <strong>{{ $data->firstItem() }}</strong> - <strong>{{ $data->lastItem() }}</strong> dari <strong>{{ $data->total() }}</strong> data
        </div>
        <div class="pagination-links">
            {{ $data->appends(request()->all())->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>


<style>
    .text-muted {
        color: #6c757d !important;
        font-style: italic;
    }
    /* =====================
       TABLE CARD
    ===================== */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }


    .table-card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px 24px;
        border-bottom: 2px solid #dee2e6;
    }


    .table-card-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
    }


    /* =====================
       MODERN TABLE
    ===================== */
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
        vertical-align: middle;
    }


    /* =====================
       SORTING LINKS
    ===================== */
    .sort-link {
        color: white;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 4px 8px;
        border-radius: 6px;
        transition: all 0.3s ease;
        white-space: nowrap;
    }


    .sort-link:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-1px);
    }


    .sort-link span {
        font-weight: 600;
    }


    .sort-link i {
        font-size: 12px;
        opacity: 0.8;
    }


    .sort-link:hover i {
        opacity: 1;
    }


    /* Active Sort */
    .sort-link i.fa-sort-up,
    .sort-link i.fa-sort-down {
        color: #ffd700;
        opacity: 1;
        font-weight: 900;
    }


    .no-sort {
        color: white;
        font-weight: 600;
        display: block;
        padding: 4px 8px;
    }


    /* =====================
       TABLE BODY
    ===================== */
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


    /* =====================
       CELL STYLING
    ===================== */
    .cell-no {
        font-weight: 600;
        color: #6c757d;
        text-align: center;
    }


    .cell-warga {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 0;
    }


    .cell-warga i {
        font-size: 20px;
        color: #667eea;
        flex-shrink: 0;
    }


    .cell-warga span {
        font-weight: 500;
        color: #2c3e50;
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


    .cell-periode {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }


    .cell-periode i {
        font-size: 16px;
        color: #667eea;
    }


    .cell-periode span {
        font-weight: 600;
        color: #2c3e50;
        font-size: 13px;
    }


    .cell-jumlah {
        text-align: center;
    }


    .cell-jumlah strong {
        color: #28a745;
        font-size: 15px;
        font-weight: 700;
    }


    .cell-status {
        text-align: center;
    }


    .status-badge {
        padding: 7px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }


    .status-badge.lunas {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
    }


    .status-badge.pending {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        color: #212529;
        box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
    }


    .cell-tanggal {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }


    .cell-tanggal i {
        font-size: 15px;
        color: #6c757d;
    }


    .cell-tanggal span {
        font-size: 13px;
        color: #495057;
        font-weight: 500;
    }


    .cell-keterangan {
        text-align: center;
    }


    .keterangan-text {
        font-size: 13px;
        color: #6c757d;
        font-style: italic;
    }


    .cell-aksi {
        text-align: center;
    }


    /* =====================
       BUTTON RIWAYAT
    ===================== */
    .btn-riwayat {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 9px 18px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
    }


    .btn-riwayat:hover {
        background: linear-gradient(135deg, #5568d3 0%, #63408d 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    }


    .btn-riwayat:active {
        transform: translateY(0);
    }


    .btn-riwayat i {
        font-size: 14px;
    }


    /* =====================
       PAGINATION
    ===================== */
    .pagination-wrapper {
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-top: 2px solid #dee2e6;
    }


    .pagination-info {
        font-size: 14px;
        color: #495057;
    }


    .pagination-info strong {
        color: #667eea;
        font-weight: 700;
    }


    .pagination-links .pagination {
        margin: 0;
    }


    .pagination-links .page-link {
        color: #667eea;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        margin: 0 4px;
        padding: 8px 14px;
        transition: all 0.3s ease;
        font-weight: 500;
    }


    .pagination-links .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        transform: translateY(-2px);
    }


    .pagination-links .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }


    .pagination-links .page-item.disabled .page-link {
        color: #6c757d;
        background: #e9ecef;
    }


    /* =====================
       EMPTY STATE
    ===================== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }


    .empty-state i {
        font-size: 64px;
        color: #e9ecef;
        margin-bottom: 16px;
    }


    .empty-state h5 {
        color: #6c757d;
        margin-bottom: 8px;
        font-weight: 600;
    }


    .empty-state p {
        color: #adb5bd;
        font-size: 14px;
    }


    .empty-state strong {
        color: #667eea;
    }


    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 1200px) {
        .cell-warga span {
            font-size: 13px;
        }
        
        .cell-keterangan .keterangan-text {
            font-size: 12px;
        }
    }


    @media (max-width: 992px) {
        .modern-table {
            font-size: 13px;
        }


        .modern-table thead th,
        .modern-table tbody td {
            padding: 12px 8px;
        }


        .btn-riwayat span {
            display: none;
        }


        .btn-riwayat {
            padding: 9px 14px;
        }


        .sort-link {
            flex-direction: column;
            gap: 4px;
        }
    }


    @media (max-width: 768px) {
        .modern-table {
            font-size: 12px;
        }


        .modern-table thead th,
        .modern-table tbody td {
            padding: 10px 6px;
        }


        .cell-warga {
            flex-direction: column;
            gap: 4px;
            text-align: center;
        }


        .cell-periode,
        .cell-tanggal {
            flex-direction: column;
            gap: 4px;
        }


        .rt-badge-small {
            font-size: 10px;
            padding: 4px 10px;
        }


        .status-badge {
            font-size: 10px;
            padding: 5px 12px;
        }


        .pagination-wrapper {
            flex-direction: column;
            gap: 12px;
            text-align: center;
        }


        .pagination-links {
            width: 100%;
        }


        .pagination-links .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
    }


    @media (max-width: 576px) {
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }


        .modern-table {
            min-width: 900px;
        }
    }
</style>
