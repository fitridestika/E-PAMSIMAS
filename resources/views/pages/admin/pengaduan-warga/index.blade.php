@extends('layouts.admin.main')
@section('title', 'Pengaduan Warga')

@section('content')
<style>
    /* =====================
       PAGE HEADER
    ===================== */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .breadcrumb-custom {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 16px;
        border-radius: 20px;
        margin-top: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .breadcrumb-custom a {
        color: white;
        text-decoration: none;
    }

    .breadcrumb-custom a:hover {
        text-decoration: underline;
    }

    /* =====================
       ALERTS
    ===================== */
    .alert {
        border-radius: 12px;
        padding: 18px 24px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 16px;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        border: 2px solid #28a745;
        color: #155724;
    }

    /* =====================
       ACTION BAR
    ===================== */
    .action-bar {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .search-box {
        position: relative;
        width: 100%;
        max-width: 500px;
    }

    .search-box input {
        width: 100%;
        padding: 12px 16px 12px 45px;
        border: 2px solid #e9ecef;
        border-radius: 25px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .search-box i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 16px;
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
        border-top: 2px solid #dee2e6;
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
        color: #667eea;
        text-align: center;
        font-size: 15px;
    }

    .cell-judul {
        text-align: left !important;
    }

    .judul-text {
        font-size: 16px;
        font-weight: 700;
        color: #2c3e50;
        line-height: 1.5;
        margin-bottom: 6px;
        display: block;
    }

    .isi-preview {
        font-size: 14px;
        color: #6c757d;
        line-height: 1.6;
        margin-top: 4px;
    }

    .warga-name {
        font-size: 14px;
        color: #495057;
        font-weight: 500;
    }

    /* =====================
       BADGES
    ===================== */
    .badge-status {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-open {
        background: linear-gradient(135deg, #ffc107, #ffb300);
        color: #222;
    }

    .badge-responded {
        background: linear-gradient(135deg, #17a2b8, #138496);
        color: white;
    }

    .badge-closed {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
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
        white-space: nowrap;
    }

    /* =====================
       ACTION BUTTONS
    ===================== */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 9px 14px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 40px;
    }
    .btn-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
    }

    .btn-info {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }

    .btn-info:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4);
    }

    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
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

    /* =====================
       MODAL STYLES
    ===================== */
    .modal-pengaduan {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        padding: 20px;
        overflow-y: auto;
        animation: fadeIn 0.3s ease;
    }

    .modal-pengaduan.show {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    .modal-content-pengaduan {
        background: white;
        border-radius: 16px;
        max-width: 700px;
        width: 100%;
        max-height: 90vh;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header-pengaduan {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header-pengaduan h4 {
        margin: 0;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .close-modal {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
    }

    .close-modal:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body-pengaduan {
        padding: 24px;
        max-height: calc(90vh - 160px);
        overflow-y: auto;
    }

    /* =====================
       FORM STYLES
    ===================== */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group label span {
        color: #dc3545;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    /* =====================
       MODAL FOOTER
    ===================== */
    .modal-footer-pengaduan {
        padding: 20px 24px;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #f8f9fa;
    }

    .btn-cancel {
        background: #e9ecef;
        color: #495057;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cancel:hover {
        background: #dee2e6;
        transform: translateY(-1px);
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #5568d3 0%, #63408d 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
    }

    /* =====================
       DETAIL TABLE
    ===================== */
    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table th,
    .detail-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e9ecef;
    }

    .detail-table th {
        background: #f8f9fa;
        font-weight: 600;
        color: #2c3e50;
        width: 35%;
    }

    .detail-table td {
        color: #495057;
        word-wrap: break-word;
    }

    /* =====================
       IMAGE ATTACHMENT STYLES
    ===================== */
    .attachment-section {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
        border: 2px dashed #dee2e6;
    }

    .attachment-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 15px;
    }

    .attachment-label i {
        color: #667eea;
        font-size: 18px;
    }

    .image-preview-container {
        display: flex;
        justify-content: center;
        align-items: center;
        background: white;
        border-radius: 8px;
        padding: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .image-preview {
        max-width: 100%;
        max-height: 400px;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.3s ease;
        object-fit: contain;
    }

    .image-preview:hover {
        transform: scale(1.02);
    }

    .no-attachment {
        text-align: center;
        padding: 30px;
        color: #6c757d;
        font-style: italic;
    }

    .no-attachment i {
        font-size: 48px;
        color: #dee2e6;
        margin-bottom: 10px;
        display: block;
    }

    /* =====================
       IMAGE MODAL (LIGHTBOX)
    ===================== */
    .image-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 10000;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    .image-modal.show {
        display: flex;
    }

    .image-modal-content {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
    }

    .close-image-modal {
        position: absolute;
        top: 20px;
        right: 30px;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        font-size: 40px;
        cursor: pointer;
        padding: 10px 20px;
        border-radius: 8px;
        transition: all 0.3s ease;
        line-height: 1;
    }

    .close-image-modal:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 992px) {
        .modern-table {
            font-size: 13px;
        }

        .modern-table thead th,
        .modern-table tbody td {
            padding: 12px 8px;
        }

        .btn-action span {
            display: none;
        }

        .btn-action {
            padding: 9px 12px;
        }
    }

    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 22px;
        }

        .modern-table {
            font-size: 12px;
        }

        .modern-table thead th,
        .modern-table tbody td {
            padding: 10px 6px;
        }

        .judul-text {
            font-size: 14px;
        }

        .isi-preview {
            font-size: 12px;
        }

        .image-preview {
            max-height: 250px;
        }

        .close-image-modal {
            font-size: 30px;
            top: 10px;
            right: 15px;
            padding: 8px 15px;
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

<div class="main-content">
    <section class="section">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-comments"></i>
                Pengaduan Warga
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <span>Pengaduan Warga</span>
            </div>
        </div>

        <!-- Success Messages -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Action Bar dengan Search -->
        <div class="action-bar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari judul atau isi pengaduan..." value="{{ request('q') }}">
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-card-header">
                <h5>
                    <i class="fas fa-table"></i>
                    Daftar Pengaduan
                </h5>
            </div>
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                    <tr>
                        <th style="width: 80px;">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'id', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" style="color: white; text-decoration: none;">
                                No
                                @if(request('sort') == 'id')
                                    @if(request('direction') == 'asc')
                                        <i class="fas fa-sort-up"></i>
                                    @else
                                        <i class="fas fa-sort-down"></i>
                                    @endif
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'judul', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" style="color: white; text-decoration: none;">
                                Judul & Isi
                                @if(request('sort') == 'judul')
                                    @if(request('direction') == 'asc')
                                        <i class="fas fa-sort-up"></i>
                                    @else
                                        <i class="fas fa-sort-down"></i>
                                    @endif
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'warga', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" style="color: white; text-decoration: none;">
                                Nama Warga
                                @if(request('sort') == 'warga')
                                    @if(request('direction') == 'asc')
                                        <i class="fas fa-sort-up"></i>
                                    @else
                                        <i class="fas fa-sort-down"></i>
                                    @endif
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" style="color: white; text-decoration: none;">
                                Status
                                @if(request('sort') == 'status')
                                    @if(request('direction') == 'asc')
                                        <i class="fas fa-sort-up"></i>
                                    @else
                                        <i class="fas fa-sort-down"></i>
                                    @endif
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" style="color: white; text-decoration: none;">
                                Tanggal
                                @if(request('sort') == 'created_at')
                                    @if(request('direction') == 'asc')
                                        <i class="fas fa-sort-up"></i>
                                    @else
                                        <i class="fas fa-sort-down"></i>
                                    @endif
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        <th style="width: 240px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $i => $lap)
                        <tr>
                            <td class="cell-no">{{ ($laporan->currentPage() - 1) * $laporan->perPage() + $i + 1 }}</td>
                            <td class="cell-judul">
                                <span class="judul-text">{{ $lap->judul }}</span>
                                <div class="isi-preview">{{ Str::limit($lap->isi, 100) }}</div>
                            </td>
                            <td class="text-center">
                                <span class="warga-name">{{ $lap->warga->nama_lengkap ?? '-' }}</span>
                            </td>
                            <td class="text-center">
                                @if($lap->status == 'menunggu')
                                    <span class="badge-status badge-open">Menunggu</span>
                                @elseif($lap->status == 'diproses')
                                    <span class="badge-status badge-responded">Diproses</span>
                                @else
                                    <span class="badge-status badge-closed">Selesai</span>
                                @endif

                            </td>
                            <td>
                                <div class="cell-tanggal">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>{{ $lap->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </td>
                           <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-primary" onclick="openTanggapiModal({{ $lap->id }})" title="Tanggapi">
                                    <i class="fas fa-reply"></i>
                                    <span>Tanggapi</span>
                                </button>
                                <button class="btn-action btn-info" onclick="showDetail({{ $lap->id }})" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>                      
                                <button class="btn-action btn-danger" onclick="confirmDelete({{ $lap->id }}, '{{ addslashes($lap->judul) }}')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h5>Tidak Ada Data</h5>
                                    <p>{{ request('q') ? 'Tidak ada hasil pencarian untuk "'.request('q').'"' : 'Belum ada pengaduan masuk.' }}</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div style="padding: 20px;">
                    {{ $laporan->links() }}
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Modal Detail --}}
<div id="modalDetail" class="modal-pengaduan">
    <div class="modal-content-pengaduan">
        <div class="modal-header-pengaduan">
            <h4>
                <i class="fas fa-info-circle"></i>
                Detail Pengaduan
            </h4>
            <button type="button" class="close-modal" onclick="closeDetailModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body-pengaduan" id="modalDetailBody">
            <!-- Content akan dimuat via AJAX -->
        </div>
    </div>
</div>

{{-- Modal Tanggapi --}}
<div id="modalTanggapi" class="modal-pengaduan">
    <div class="modal-content-pengaduan">
        <form id="formTanggapi" method="POST">
            @csrf
            <div class="modal-header-pengaduan">
                <h4>
                    <i class="fas fa-reply"></i>
                    Tanggapi Pengaduan
                </h4>
                <button type="button" class="close-modal" onclick="closeTanggapiModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body-pengaduan">
                <div class="form-group">
                    <label>Tanggapan Admin <span>*</span></label>
                    <textarea class="form-control" name="tanggapan_admin" rows="5" required placeholder="Tulis tanggapan Anda..."></textarea>
                </div>
                <div class="form-group">
                    <label>Status <span>*</span></label>
                    <select class="form-control" name="status" required>
                    <option value="">Pilih Status</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                </select>

                </div>
            </div>
            <div class="modal-footer-pengaduan">
                <button type="button" class="btn-cancel" onclick="closeTanggapiModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Tanggapan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Image Lightbox --}}
<div id="imageModal" class="image-modal" onclick="closeImageModal()">
    <button class="close-image-modal" onclick="closeImageModal()">&times;</button>
    <img id="imageModalContent" class="image-modal-content" src="" alt="Lampiran">
</div>

@endsection
@push('scripts')
<script>
$(document).ready(function() {
    console.log('✅ jQuery loaded');
    
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const searchValue = this.value.trim();
            searchTimeout = setTimeout(function() {
                const url = new URL(window.location.href);
                url.searchParams.set('q', searchValue);
                url.searchParams.set('page', 1);
                window.location.href = url.toString();
            }, 400);
        });
    }

    $(document).on('click', '.modal-pengaduan', function(event) {
        if (event.target === this) {
            closeDetailModal();
            closeTanggapiModal();
        }
    });
}); 


// FUNGSI DETAIL - DENGAN GAMBAR LAMPIRAN
function showDetail(id) {
    console.log('🔍 Memuat detail ID:', id);
    
    const url = "{{ url('pengaduan-warga') }}/" + id;
    console.log('🔗 URL:', url);
    
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        beforeSend: function() {
            $('#modalDetailBody').html(`
                <div style="text-align:center;padding:40px;">
                    <i class="fas fa-spinner fa-spin fa-3x" style="color:#667eea;"></i>
                    <p style="margin-top:15px;">Memuat...</p>
                </div>
            `);
            $('#modalDetail').addClass('show');
            $('body').css('overflow', 'hidden');
        },
        success: function(data) {
            console.log('✅ Data:', data);
            
            let statusBadge = '';
            if (data.status === 'menunggu') {
                statusBadge = '<span class="badge-status badge-open">Menunggu</span>';
            } else if (data.status === 'diproses') {
                statusBadge = '<span class="badge-status badge-responded">Diproses</span>';
            } else {
                statusBadge = '<span class="badge-status badge-closed">Selesai</span>';
            }

            let tanggal = '-';
            if (data.created_at) {
                try {
                    tanggal = new Date(data.created_at).toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                } catch (e) {
                    tanggal = data.created_at;
                }
            }

            let html = `
                <table class="detail-table">
                    <tr><th>Judul</th><td>${data.judul || '-'}</td></tr>
                    <tr><th>Isi Pengaduan</th><td style="white-space:pre-line;">${data.isi || '-'}</td></tr>
                    <tr><th>Nama Warga</th><td>${data.warga ? data.warga.nama_lengkap : '-'}</td></tr>
                    <tr><th>Status</th><td>${statusBadge}</td></tr>
                    <tr><th>Tanggal</th><td>${tanggal}</td></tr>
                    <tr><th>Tanggapan Admin</th><td style="white-space:pre-line;">${data.tanggapan_admin || '<i style="color:#999;">Belum ada tanggapan</i>'}</td></tr>
                </table>
            `;
            
            // TAMBAHAN: Tampilkan gambar lampiran jika ada
            if (data.lampiran) {
                const imageUrl = "{{ url('storage') }}/" + data.lampiran;
                html += `
                    <div class="attachment-section">
                        <div class="attachment-label">
                            <i class="fas fa-paperclip"></i>
                            Lampiran Foto
                        </div>
                        <div class="image-preview-container">
                            <img src="${imageUrl}" 
                                 alt="Lampiran Pengaduan" 
                                 class="image-preview"
                                 onclick="openImageModal('${imageUrl}')"
                                 onerror="this.parentElement.innerHTML='<div class=\'no-attachment\'><i class=\'fas fa-image-slash\'></i><p>Gambar tidak dapat dimuat</p></div>'">
                        </div>
                    </div>
                `;
            } else {
                html += `
                    <div class="attachment-section">
                        <div class="attachment-label">
                            <i class="fas fa-paperclip"></i>
                            Lampiran Foto
                        </div>
                        <div class="no-attachment">
                            <i class="fas fa-image"></i>
                            <p>Tidak ada lampiran</p>
                        </div>
                    </div>
                `;
            }
            
            $('#modalDetailBody').html(html);
        },
        error: function(xhr) {
            console.error('❌ Error:', xhr.status, url);
            $('#modalDetailBody').html(`
                <div style="text-align:center;padding:40px;">
                    <i class="fas fa-times-circle fa-3x" style="color:#dc3545;"></i>
                    <h5 style="margin-top:20px;">Error ${xhr.status}</h5>
                    <p>URL: ${url}</p>
                    <button onclick="closeDetailModal()" class="btn-cancel" style="margin-top:15px;">Tutup</button>
                </div>
            `);
        }
    });
}

// FUNGSI BUKA IMAGE MODAL (LIGHTBOX)
function openImageModal(imageUrl) {
    $('#imageModalContent').attr('src', imageUrl);
    $('#imageModal').addClass('show');
    $('body').css('overflow', 'hidden');
}

// FUNGSI TUTUP IMAGE MODAL
function closeImageModal() {
    $('#imageModal').removeClass('show');
    $('body').css('overflow', 'auto');
    event.stopPropagation();
}

// FUNGSI TANGGAPI
function openTanggapiModal(id) {
    console.log('💬 Tanggapi ID:', id);
    
    const actionUrl = "{{ url('pengaduan-warga') }}/" + id + "/tanggapi";
    console.log('🔗 Action:', actionUrl);
    
    $('#formTanggapi').attr('action', actionUrl);
    $('#modalTanggapi').addClass('show');
    $('body').css('overflow', 'hidden');
}

// FUNGSI HAPUS DENGAN KONFIRMASI
function confirmDelete(id, judul) {
    console.log('🗑️ Hapus ID:', id);
    
    Swal.fire({
        title: 'Hapus Pengaduan?',
        html: `Apakah Anda yakin ingin menghapus pengaduan:<br><strong>"${judul}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="fas fa-times"></i> Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Menghapus...',
                html: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const deleteUrl = "{{ url('pengaduan-warga') }}/" + id;
            console.log('🔗 Delete URL:', deleteUrl);
            
            $.ajax({
                url: deleteUrl,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function(response) {
                    console.log('✅ Response:', response);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: 'Pengaduan berhasil dihapus',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                },
                error: function(xhr, status, error) {
                    console.error('❌ Error Details:', {
                        status: xhr.status,
                        statusText: xhr.statusText,
                        responseText: xhr.responseText,
                        error: error,
                        url: deleteUrl
                    });
                    
                    let errorMsg = 'Gagal menghapus pengaduan';
                    
                    if (xhr.status === 404) {
                        errorMsg = 'Pengaduan tidak ditemukan (404)';
                    } else if (xhr.status === 405) {
                        errorMsg = 'Method tidak diizinkan (405)';
                    } else if (xhr.status === 500) {
                        errorMsg = 'Error server (500)';
                    } else if (xhr.status === 419) {
                        errorMsg = 'CSRF token expired. Refresh halaman!';
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: `<strong>${errorMsg}</strong><br><small>Status: ${xhr.status}</small>`,
                        confirmButtonColor: '#667eea',
                        footer: 'Cek Console (F12) untuk detail error'
                    });
                }
            });
        }
    });
}

function closeDetailModal() {
    $('#modalDetail').removeClass('show');
    $('body').css('overflow', 'auto');
}

function closeTanggapiModal() {
    $('#modalTanggapi').removeClass('show');
    $('#formTanggapi')[0].reset();
    $('body').css('overflow', 'auto');
}

$(document).keyup(function(e) {
    if (e.key === "Escape") {
        closeDetailModal();
        closeTanggapiModal();
        closeImageModal();
    }
});
</script>
@endpush