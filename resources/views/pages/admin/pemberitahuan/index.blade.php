@extends('layouts.admin.main')
@section('title', 'Kelola Pemberitahuan')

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
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .search-box {
        position: relative;
        flex: 1;
        min-width: 250px;
        max-width: 400px;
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

    .btn-add {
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

    .btn-add:hover {
        background: linear-gradient(135deg, #5568d3 0%, #63408d 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        color: white;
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

    /* =====================
       BADGES
    ===================== */
    .badge-kategori-pemadaman {
        background: linear-gradient(135deg, #6d28d9, #5b21b6);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-kategori-pemeliharaan {
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-kategori-tagihan {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-kategori-pengumuman {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-kategori-lainnya {
        background: linear-gradient(135deg, #64748b, #475569);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-prioritas-tinggi {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-prioritas-sedang {
        background: linear-gradient(135deg, #ffc107, #ffb300);
        color: #222;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    
    .badge-prioritas-rendah {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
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

    .btn-info {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }

    .btn-info:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4);
    }

    .btn-warning {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        color: #212529;
    }

    .btn-warning:hover {
        background: linear-gradient(135deg, #ffb300 0%, #ffa000 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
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
    .btn-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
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
    }

    .pagination-links .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }

    /* =====================
       MODAL STYLES
    ===================== */
    .modal-pemberitahuan {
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

    .modal-pemberitahuan.show {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    .modal-content-pemberitahuan {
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

    .modal-header-pemberitahuan {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header-pemberitahuan h4 {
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

    .modal-body-pemberitahuan {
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

    .form-control.error {
        border-color: #dc3545;
        background: #fff5f5;
    }

    .error-message {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
        display: none;
    }

    .error-message.show {
        display: block;
    }

    .form-help {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
        font-style: italic;
    }

    /* =====================
       MODAL FOOTER
    ===================== */
    .modal-footer-pemberitahuan {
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

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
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

        .action-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            max-width: 100%;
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

        .badge-kategori-pemadaman,
        .badge-kategori-pemeliharaan,
        .badge-kategori-tagihan,
        .badge-kategori-pengumuman,
        .badge-kategori-lainnya,
        .badge-prioritas-tinggi,
        .badge-prioritas-sedang,
        .badge-prioritas-rendah {
            padding: 6px 12px;
            font-size: 11px;
        }

        .pagination-wrapper {
            flex-direction: column;
            gap: 12px;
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
                <i class="fas fa-bell"></i>
                Kelola Pemberitahuan
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <span>Pemberitahuan</span>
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

            <!-- Action Bar dengan Search dan Tombol -->
        <div class="action-bar" style="display: flex; gap: 10px; justify-content: space-between; align-items: center;">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari judul, isi, kategori..." value="{{ request('q') }}">
            </div>
            <div style="display: flex; gap: 10px;">
                <button onclick="openModal()" class="btn-add">
                    <i class="fas fa-plus"></i>
                    Buat Pemberitahuan
                </button>
                <button id="btn-generate-jatuh-tempo"
                    class="btn"
                    style="background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); color: #fff; font-weight:600; border:none;">
                    <i class="fas fa-bell"></i>
                    Generate Jatuh Tempo
                </button>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-card-header">
                <h5>
                    <i class="fas fa-table"></i>
                    Daftar Pemberitahuan
                </h5>
            </div>
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">
                                <a href="{{ route('admin.pemberitahuan.index', ['sort' => 'id', 'order' => request('sort') === 'id' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>No</span>
                                    @if(request('sort') == 'id')
                                        <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemberitahuan.index', ['sort' => 'judul', 'order' => request('sort') === 'judul' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Judul & Isi</span>
                                    @if(request('sort') == 'judul')
                                       <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                       <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemberitahuan.index', ['sort' => 'kategori', 'order' => request('sort') === 'kategori' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Kategori</span>
                                    @if(request('sort') == 'kategori')
                                       <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                       <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemberitahuan.index', ['sort' => 'prioritas', 'order' => request('sort') === 'prioritas' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Prioritas</span>
                                    @if(request('sort') == 'prioritas')
                                       <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                       <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemberitahuan.index', ['sort' => 'created_at', 'order' => request('sort') === 'created_at' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Jadwal</span>
                                    @if(request('sort') == 'created_at')
                                       <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                       <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th style="width: 220px;">
                                <span class="no-sort">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pemberitahuan as $index => $item)
                        <tr id="row-{{ $item->id }}">
                            <td class="cell-no">{{ $pemberitahuan->firstItem() + $index }}</td>
                            <td class="cell-judul">
                                <span class="judul-text">{{ $item->judul }}</span>
                                <div class="isi-preview">{{ Str::limit(strip_tags($item->isi), 100) }}</div>
                            </td>
                            <td>
                                @php
                                    $kategoriClass = [
                                        'pemadaman' => 'badge-kategori-pemadaman',
                                        'pemeliharaan' => 'badge-kategori-pemeliharaan',
                                        'tagihan' => 'badge-kategori-tagihan',
                                        'pengumuman' => 'badge-kategori-pengumuman',
                                        'lainnya' => 'badge-kategori-lainnya',
                                    ];
                                @endphp
                                <span class="{{ $kategoriClass[$item->kategori] ?? 'bg-secondary' }}">
                                    {{ ucfirst($item->kategori) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $prioritasClass = [
                                        'tinggi' => 'badge-prioritas-tinggi',
                                        'sedang' => 'badge-prioritas-sedang',
                                        'rendah' => 'badge-prioritas-rendah',
                                    ];
                                @endphp
                                <span class="{{ $prioritasClass[$item->prioritas] ?? 'bg-secondary' }}">
                                    {{ ucfirst($item->prioritas) }}
                                </span>
                            </td>
                            <td>
                                <div class="cell-tanggal">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>
                                        {{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y H:i') : '-' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-info" onclick="showStatistik({{ $item->id }})" title="Statistik">
                                    <i class="fas fa-chart-bar"></i>
                                </button>
                                <button class="btn-action btn-warning" onclick="editPemberitahuan({{ $item->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-action btn-primary" onclick="detailPemberitahuan({{ $item->id }})" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn-action btn-danger" onclick="confirmDelete({{ $item->id }}, '{{ addslashes($item->judul) }}')" title="Hapus">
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
                                    <p>{{ request('q') ? 'Tidak ada hasil pencarian untuk "'.request('q').'"' : 'Belum ada pemberitahuan. Klik tombol "Buat Pemberitahuan" untuk membuat info baru.' }}</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- ✅ PAGINATION SECTION -->
            @if($pemberitahuan->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Menampilkan 
                    <strong>{{ $pemberitahuan->firstItem() }}</strong> - 
                    <strong>{{ $pemberitahuan->lastItem() }}</strong> 
                    dari 
                    <strong>{{ $pemberitahuan->total() }}</strong> 
                    data
                </div>
                <div class="pagination-links">
                    {{ $pemberitahuan->appends(request()->all())->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif
        </div>
    </section>
</div>

{{-- Modal Add/Edit --}} 
<div id="modalPemberitahuan" class="modal-pemberitahuan">
    <div class="modal-content-pemberitahuan">
        <form id="formPemberitahuan">
            @csrf
            <input type="hidden" id="pemberitahuan_id">
            <input type="hidden" id="form_method" value="POST">
            <div class="modal-header-pemberitahuan">
                <h4>
                    <i class="fas fa-bell"></i>
                    <span id="modal-title">Buat Pemberitahuan</span>
                </h4>
                <button type="button" class="close-modal" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body-pemberitahuan">
                <div class="form-group">
                    <label>Judul Pemberitahuan <span>*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" required>
                    <small class="error-message" id="error-judul"></small>
                </div>
                <div class="form-group">
                    <label>Isi Pemberitahuan <span>*</span></label>
                    <textarea class="form-control" id="isi" name="isi" rows="5" required></textarea>
                    <small class="error-message" id="error-isi"></small>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Kategori <span>*</span></label>
                            <select class="form-control" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="pemadaman">Pemadaman Air</option>
                                <option value="pemeliharaan">Pemeliharaan</option>
                                <option value="tagihan">Tagihan</option>
                                <option value="pengumuman">Pengumuman Umum</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                            <small class="error-message" id="error-kategori"></small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Prioritas <span>*</span></label>
                            <select class="form-control" id="prioritas" name="prioritas" required>
                                <option value="">Pilih Prioritas</option>
                                <option value="rendah">Rendah</option>
                                <option value="sedang">Sedang</option>
                                <option value="tinggi">Tinggi</option>
                            </select>
                            <small class="error-message" id="error-prioritas"></small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Mulai</label>
                            <input type="datetime-local" class="form-control" id="tanggal_mulai" name="tanggal_mulai">
                            <small class="form-help">Kosongkan jika langsung aktif</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <input type="datetime-local" class="form-control" id="tanggal_selesai" name="tanggal_selesai">
                            <small class="form-help">Kosongkan jika tidak ada batas</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer-pemberitahuan">
                <button type="button" class="btn-cancel" onclick="closeModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-submit" id="btnSubmit">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Detail --}}
<div id="modalDetail" class="modal-pemberitahuan">
    <div class="modal-content-pemberitahuan" style="max-width: 600px;">
        <div class="modal-header-pemberitahuan" style="background: linear-gradient(135deg,#6d28d9 0%,#6366f1 100%);">
            <h4><i class="fas fa-info-circle"></i> Detail Pemberitahuan</h4>
            <button type="button" class="close-modal" onclick="closeDetailModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body-pemberitahuan" id="detailContent"></div>
    </div>
</div>

{{-- Modal Statistik --}}
<div id="modalStatistik" class="modal-pemberitahuan">
    <div class="modal-content-pemberitahuan" style="max-width: 800px;">
        <div class="modal-header-pemberitahuan" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
            <h4>
                <i class="fas fa-chart-bar"></i>
                Statistik Pemberitahuan
            </h4>
            <button type="button" class="close-modal" onclick="closeStatistikModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body-pemberitahuan">
            {{-- Progress Bar --}}
            <div class="text-center mb-3">
                <div class="progress" style="height: 35px; border-radius: 20px;">
                    <div class="progress-bar bg-success" role="progressbar" id="progress-bar" style="width: 0%; font-size: 16px; font-weight: 700;">
                        <span id="progress-text">0%</span>
                    </div>
                </div>
            </div>
            
            {{-- Summary Cards --}}
            <div class="row text-center mb-4">
                <div class="col-4">
                    <div class="card bg-light">
                        <div class="card-body" style="padding: 20px;">
                            <h3 class="mb-0" id="stat-total" style="font-size: 32px; font-weight: 700; color: #495057;">0</h3>
                            <small class="text-muted" style="font-size: 14px; font-weight: 600;">Total Warga</small>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card bg-success text-white">
                        <div class="card-body" style="padding: 20px;">
                            <h3 class="mb-0" id="stat-sudah" style="font-size: 32px; font-weight: 700;">0</h3>
                            <small style="font-size: 14px; font-weight: 600;">Sudah Baca</small>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card bg-warning text-white">
                        <div class="card-body" style="padding: 20px;">
                            <h3 class="mb-0" id="stat-belum" style="font-size: 32px; font-weight: 700;">0</h3>
                            <small style="font-size: 14px; font-weight: 600;">Belum Baca</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅ DAFTAR YANG SUDAH BACA --}}
            <div class="mb-3">
                <h5 style="font-weight: 700; color: #2c3e50; margin-bottom: 12px;">
                    <i class="fas fa-user-check text-success"></i> Daftar yang Sudah Membaca
                </h5>
                <div style="max-height: 300px; overflow-y: auto; border: 2px solid #e9ecef; border-radius: 10px; background: #f8f9fa;">
                    <table class="table table-sm mb-0" id="table-sudah-baca">
                        <thead style="position: sticky; top: 0; background: linear-gradient(135deg, #28a745, #20c997); color: white; z-index: 10;">
                            <tr>
                                <th style="padding: 10px; width: 50px; text-align: center;">No</th>
                                <th style="padding: 10px;">Nama Warga</th>
                                <th style="padding: 10px; text-align: center;">RT</th>
                                <th style="padding: 10px; text-align: center;">Waktu Baca</th>
                            </tr>
                        </thead>
                        <tbody id="list-sudah-baca" style="font-size: 13px;">
                            <tr>
                                <td colspan="4" class="text-center text-muted" style="padding: 40px;">
                                    <i class="fas fa-spinner fa-spin"></i> Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// ** Live AJAX Search **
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

function openModal() {
    document.getElementById('formPemberitahuan').reset();
    document.getElementById('pemberitahuan_id').value = '';
    document.getElementById('form_method').value = 'POST';
    document.getElementById('modal-title').textContent = 'Buat Pemberitahuan';
    document.getElementById('modalPemberitahuan').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modalPemberitahuan').classList.remove('show');
    document.body.style.overflow = 'auto';
}

function closeStatistikModal() {
    document.getElementById('modalStatistik').classList.remove('show');
    document.body.style.overflow = 'auto';
}

function closeDetailModal() {
    document.getElementById('modalDetail').classList.remove('show');
    document.body.style.overflow = 'auto';
}

$('#formPemberitahuan').on('submit', function(e) {
    e.preventDefault();
    const id = $('#pemberitahuan_id').val();
    const url = id ? `/admin/pemberitahuan/${id}` : '/admin/pemberitahuan';
    const method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        method: method,
        data: $(this).serialize(),
        beforeSend: function() {
            $('#btnSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
        },
        success: function(response) {
            if(response.success) {
                closeModal();
                Swal.fire('Berhasil!', response.message, 'success').then(() => location.reload());
            }
        },
        error: function(xhr) {
            if(xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value) {
                    $(`#${key}`).addClass('error');
                    $(`#error-${key}`).text(value[0]).addClass('show');
                });
            }
        },
        complete: function() {
            $('#btnSubmit').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan');
        }
    });
});

function editPemberitahuan(id) {
    $.ajax({
        url: `/admin/pemberitahuan/${id}`,
        method: 'GET',
        success: function(data) {
            $('#pemberitahuan_id').val(data.id);
            $('#form_method').val('PUT');
            $('#modal-title').text('Edit Pemberitahuan');
            $('#judul').val(data.judul);
            $('#isi').val(data.isi);
            $('#kategori').val(data.kategori);
            $('#prioritas').val(data.prioritas);
            $('#tanggal_mulai').val(data.tanggal_mulai);
            $('#tanggal_selesai').val(data.tanggal_selesai);
            document.getElementById('modalPemberitahuan').classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    });
}

function detailPemberitahuan(id) {
    $.ajax({
        url: `/admin/pemberitahuan/${id}`,
        method: 'GET',
        success: function(data) {
            let html = `
                <table class="table table-striped" style="font-size: 14px;">
                    <tr><th style="padding: 12px; width: 40%;">Judul</th><td style="padding: 12px;">${data.judul}</td></tr>
                    <tr><th style="padding: 12px;">Isi</th><td style="padding: 12px;">${data.isi}</td></tr>
                    <tr><th style="padding: 12px;">Kategori</th><td style="padding: 12px;">${data.kategori}</td></tr>
                    <tr><th style="padding: 12px;">Prioritas</th><td style="padding: 12px;">${data.prioritas}</td></tr>
                    <tr><th style="padding: 12px;">Tanggal Mulai</th><td style="padding: 12px;">${data.tanggal_mulai ? data.tanggal_mulai.replace('T',' ') : '-'}</td></tr>
                    <tr><th style="padding: 12px;">Tanggal Selesai</th><td style="padding: 12px;">${data.tanggal_selesai ? data.tanggal_selesai.replace('T',' ') : '-'}</td></tr>
                    <tr><th style="padding: 12px;">Dibuat</th><td style="padding: 12px;">${data.created_at}</td></tr>
                    <tr><th style="padding: 12px;">Diperbarui</th><td style="padding: 12px;">${data.updated_at}</td></tr>
                </table>
            `;
            $('#detailContent').html(html);
            document.getElementById('modalDetail').classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    });
}

function showStatistik(id) {
    $.ajax({
        url: `/admin/pemberitahuan/${id}/statistik`,
        method: 'GET',
        success: function(response) {
            if(response.success) {
                const data = response.data;
                
                // Update summary cards
                $('#stat-total').text(data.total_warga);
                $('#stat-sudah').text(data.sudah_baca);
                $('#stat-belum').text(data.belum_baca);
                $('#progress-bar').css('width', data.persentase_baca + '%');
                $('#progress-text').text(data.persentase_baca + '%');
                
                // ✅ Populate table daftar yang sudah baca
                const listSudahBaca = $('#list-sudah-baca');
                listSudahBaca.empty();
                
                if(data.pembaca && data.pembaca.length > 0) {
                    data.pembaca.forEach((item, index) => {
                        const row = `
                            <tr style="border-bottom: 1px solid #e9ecef;">
                                <td style="padding: 10px; text-align: center; font-weight: 600; color: #667eea;">${index + 1}</td>
                                <td style="padding: 10px; font-weight: 600; color: #2c3e50;">${item.nama_lengkap}</td>
                                <td style="padding: 10px; text-align: center;">
                                    <span style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">
                                        RT ${String(item.rt_id).padStart(2, '0')}
                                    </span>
                                </td>
                                <td style="padding: 10px; text-align: center; font-size: 12px; color: #6c757d;">
                                    <i class="fas fa-clock"></i> ${item.waktu_baca}
                                </td>
                            </tr>
                        `;
                        listSudahBaca.append(row);
                    });
                } else {
                    listSudahBaca.html(`
                        <tr>
                            <td colspan="4" class="text-center text-muted" style="padding: 40px;">
                                <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 10px; display: block; color: #e9ecef;"></i>
                                Belum ada yang membaca pemberitahuan ini
                            </td>
                        </tr>
                    `);
                }
                
                // Show modal
                document.getElementById('modalStatistik').classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak dapat memuat statistik',
                confirmButtonColor: '#dc3545'
            });
        }
    });
}

// FUNGSI HAPUS DENGAN KONFIRMASI
function confirmDelete(id, judul) {
    console.log('🗑️ Hapus ID:', id);
    
    Swal.fire({
        title: 'Hapus Pemberitahuan?',
        html: `Apakah Anda yakin ingin menghapus pemberitahuan:<br><strong>"${judul}"</strong>?<br><br><small class="text-danger">Data yang sudah dihapus tidak dapat dikembalikan!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="fas fa-times"></i> Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading
            Swal.fire({
                title: 'Menghapus...',
                html: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Kirim request DELETE
            const deleteUrl = `/admin/pemberitahuan/${id}`;
            console.log('🔗 Delete URL:', deleteUrl);
            
            $.ajax({
                url: deleteUrl,
                type: 'POST',  // Gunakan POST dengan method spoofing
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    _method: 'DELETE'
                },
                success: function(response) {
                    console.log('✅ Response:', response);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: 'Pemberitahuan berhasil dihapus',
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
                        error: error
                    });
                    
                    let errorMsg = 'Gagal menghapus pemberitahuan';
                    
                    if (xhr.status === 404) {
                        errorMsg = 'Pemberitahuan tidak ditemukan (404)';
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

// Tombol Generate Jatuh Tempo (Manual) pakai SweetAlert & AJAX
document.getElementById('btn-generate-jatuh-tempo').addEventListener('click', function () {
    Swal.fire({
        title: 'Konfirmasi!',
        text: 'Jalankan generate notifikasi jatuh tempo H-3 hari ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, proses!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('admin.pemberitahuan.generate-jatuh-tempo') }}",
                method: 'POST',
                data: {},
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                beforeSend: function() {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang menjalankan cronjob, harap tunggu!',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                },
                success: function(res) {
                    Swal.close();
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: res.message,
                            position: 'center',
                            showConfirmButton: true,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#667eea'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: res.message || 'Terjadi kesalahan!',
                            position: 'center',
                            showConfirmButton: true,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Gagal menjalankan perintah!',
                        position: 'center',
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc3545'
                    });
                }
            });
        }
    });
});

// Close modal on outside click
document.addEventListener('click', function(event) {
    const modalPem = document.getElementById('modalPemberitahuan');
    const modalStat = document.getElementById('modalStatistik');
    const modalDetail = document.getElementById('modalDetail');
    if (event.target === modalPem) closeModal();
    if (event.target === modalStat) closeStatistikModal();
    if (event.target === modalDetail) closeDetailModal();
});
</script>
@endpush
