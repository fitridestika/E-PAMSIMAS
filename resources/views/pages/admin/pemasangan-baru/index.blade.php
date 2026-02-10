@extends('layouts.admin.main')
@section('title', 'Pemasangan Baru')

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

    .cell-nama {
        text-align: left !important;
    }

    .nama-text {
        font-size: 16px;
        font-weight: 700;
        color: #2c3e50;
        line-height: 1.5;
        margin-bottom: 4px;
        display: block;
    }

    .alamat-preview {
        font-size: 13px;
        color: #6c757d;
        line-height: 1.6;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .alamat-preview i {
        font-size: 12px;
        color: #999;
    }

    /* =====================
       BADGES
    ===================== */
    .badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-warning {
        background: linear-gradient(135deg, #ffc107, #ffb300);
        color: #222;
    }

    .badge-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
    }

    .badge-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
    }

    .badge-gender-male {
        background: linear-gradient(135deg, #17a2b8, #138496);
        color: white;
    }

    .badge-gender-female {
        background: linear-gradient(135deg, #e83e8c, #d63384);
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

    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #20c997 0%, #17a689 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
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
       MODAL STYLES
    ===================== */
    .modal {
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

    .modal.show {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    .modal-content {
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

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h5 {
        margin: 0;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
    }

    .btn-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
    }

    .btn-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body {
        padding: 24px;
        max-height: calc(90vh - 160px);
        overflow-y: auto;
    }

    .modal-footer {
        padding: 20px 24px;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #f8f9fa;
    }

    /* =====================
       TABLE IN MODAL
    ===================== */
    .table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        padding: 12px;
        border: 1px solid #dee2e6;
        font-size: 14px;
    }

    .table th {
        background: #f8f9fa;
        font-weight: 600;
        color: #495057;
        width: 35%;
    }

    .table td {
        background: white;
        color: #212529;
    }

    .table-bordered {
        border: 1px solid #dee2e6;
    }

    /* =====================
       FORM STYLES
    ===================== */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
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

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    /* =====================
       BUTTON STYLES
    ===================== */
    .btn-secondary {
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

    .btn-secondary:hover {
        background: #dee2e6;
        transform: translateY(-1px);
    }

    /* Info Box Styles */
    .info-box {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: 2px solid #2196f3;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .info-box i {
        font-size: 20px;
        color: #1976d2;
        margin-top: 2px;
    }

    .info-box-content {
        flex: 1;
    }

    .info-box-content strong {
        color: #0d47a1;
        display: block;
        margin-bottom: 4px;
    }

    .info-box-content p {
        margin: 0;
        color: #1565c0;
        font-size: 13px;
        line-height: 1.5;
    }

    /* Highlight Box for Credentials */
    .credential-box {
        background: linear-gradient(135deg, #fff9c4 0%, #fff59d 100%);
        border: 2px solid #fbc02d;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }

    .credential-box h6 {
        color: #f57f17;
        margin: 0 0 12px 0;
        font-size: 15px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .credential-item {
        background: white;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .credential-item:last-child {
        margin-bottom: 0;
    }

    .credential-label {
        font-weight: 600;
        color: #555;
        font-size: 13px;
    }

    .credential-value {
        font-weight: 700;
        color: #f57f17;
        font-size: 16px;
        letter-spacing: 1px;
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

        .nama-text {
            font-size: 14px;
        }

        .alamat-preview {
            font-size: 12px;
        }

        .badge {
            padding: 6px 12px;
            font-size: 11px;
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
                <i class="fas fa-user-plus"></i>
                Pengajuan Baru
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <span>Pengajuan Baru</span>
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
                <input type="text" id="searchInput" placeholder="Cari nama, alamat, no HP..." value="{{ request('q') }}">
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-card-header">
                <h5>
                    <i class="fas fa-table"></i>
                    Daftar Pengajuan Sambungan Baru
                </h5>
            </div>
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">
                                <a href="{{ route('admin.pemasangan-baru.index', ['sort' => 'id', 'order' => request('sort') === 'id' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>No</span>
                                    @if(request('sort') == 'id')
                                        <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemasangan-baru.index', ['sort' => 'nama_lengkap', 'order' => request('sort') === 'nama_lengkap' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Nama & Alamat</span>
                                    @if(request('sort') == 'nama_lengkap')
                                        <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemasangan-baru.index', ['sort' => 'no_hp', 'order' => request('sort') === 'no_hp' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>No HP</span>
                                    @if(request('sort') == 'no_hp')
                                        <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemasangan-baru.index', ['sort' => 'jenis_kelamin', 'order' => request('sort') === 'jenis_kelamin' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Jenis Kelamin</span>
                                    @if(request('sort') == 'jenis_kelamin')
                                        <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemasangan-baru.index', ['sort' => 'status', 'order' => request('sort') === 'status' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Status</span>
                                    @if(request('sort') == 'status')
                                        <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.pemasangan-baru.index', ['sort' => 'created_at', 'order' => request('sort') === 'created_at' && request('order') === 'asc' ? 'desc' : 'asc', 'q' => request('q')]) }}" class="sort-link">
                                    <span>Tanggal Pengajuan</span>
                                    @if(request('sort') == 'created_at')
                                        <i class="fas fa-sort-{{ request('order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th style="width: 180px;">
                                <span class="no-sort">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $item)
                        <tr id="row-{{ $item->id }}">
                            <td class="cell-no">{{ $index + 1 }}</td>
                            <td class="cell-nama">
                                <span class="nama-text">{{ $item->nama_lengkap }}</span>
                                <div class="alamat-preview">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ Str::limit($item->alamat, 50) }}
                                </div>
                            </td>
                            <td>{{ $item->no_hp }}</td>
                            <td>
                                @if($item->jenis_kelamin === 'L')
                                    <span class="badge badge-gender-male">
                                        <i class="fas fa-mars"></i> Laki-laki
                                    </span>
                                @else
                                    <span class="badge badge-gender-female">
                                        <i class="fas fa-venus"></i> Perempuan
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'pending')
                                    <span class="badge badge-warning">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                @elseif($item->status === 'aktif')
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        <i class="fas fa-times-circle"></i> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="cell-tanggal">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    @if ($item->status === 'pending')
                                        {{-- Tombol untuk status pending --}}
                                        <button class="btn-action btn-success" onclick="openVerifikasiModal({{ $item->id }})" title="Verifikasi">
                                            <i class="fas fa-check"></i>
                                            <span>Verifikasi</span>
                                        </button>
                                        <button class="btn-action btn-danger" onclick="openTolakModal({{ $item->id }})" title="Tolak">
                                            <i class="fas fa-times"></i>
                                            <span>Tolak</span>
                                        </button>
                                    @else
                                        {{-- Tombol untuk status aktif/nonaktif --}}
                                        <button class="btn-action btn-info" onclick="openDetailModal({{ $item->id }})" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action btn-danger" onclick="openHapusModal({{ $item->id }})" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h5>Tidak Ada Data</h5>
                                    <p>{{ request('q') ? 'Tidak ada hasil pencarian untuk "'.request('q').'"' : 'Belum ada pengajuan pemasangan baru.' }}</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

{{-- Modal Verifikasi --}}
<div class="modal fade" id="modalVerifikasi" tabindex="-1" aria-hidden="true">
    <form id="formVerifikasi" method="POST" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i>
                    Verifikasi & Aktifkan Warga
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="verifikasiData">
               <!-- Data detail akan di-load ajax -->
            </div>
            <div class="modal-footer">
                @csrf
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-success">
                    <i class="fas fa-check"></i> Aktifkan
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Modal Tolak --}}
<div class="modal fade" id="modalTolak" tabindex="-1" aria-hidden="true">
    <form id="formTolak" method="POST" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle"></i>
                    Tolak Pengajuan Pemasangan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="status" value="nonaktif">
                <div class="form-group">
                    <label for="catatan_admin" class="form-label">Alasan Penolakan (Opsional)</label>
                    <textarea name="catatan_admin" id="catatan_admin" class="form-control" rows="3" placeholder="Masukkan alasan penolakan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                @csrf
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-danger">
                    <i class="fas fa-ban"></i> Tolak
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle"></i>
                    Detail Pengajuan Pemasangan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="detailData">
               <!-- Data detail akan di-load ajax -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <form id="formHapus" method="POST" class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-trash"></i>
                    Hapus Pengajuan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger" style="margin-bottom: 20px; background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); border: 2px solid #dc3545;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Perhatian!</strong> Data pengajuan akan dihapus permanen dan tidak dapat dikembalikan.
                </div>
                <p style="font-size: 14px; color: #495057; margin: 0;">Apakah Anda yakin ingin menghapus pengajuan ini?</p>
            </div>
            <div class="modal-footer">
                @csrf
                @method('DELETE')
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-danger">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </form>
</div>

@endsection

@push('scripts')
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

// ✅ FUNGSI UNTUK PREVIEW FOTO KK (DI BAWAH BIODATA)
function createImagePreview(fotoUrl) {
    if (!fotoUrl) {
        return `
            <div style="margin-top: 24px; text-align: center; padding: 40px; background: #f8f9fa; border-radius: 12px; border: 2px dashed #dee2e6;">
                <i class="fas fa-image" style="font-size: 48px; color: #adb5bd; margin-bottom: 12px;"></i>
                <p style="color: #6c757d; margin: 0; font-size: 14px;">Foto KK tidak tersedia</p>
            </div>
        `;
    }

    const fullUrl = fotoUrl.startsWith('http') ? fotoUrl : `{{ url('storage') }}/${fotoUrl}`;
    
    return `
        <div style="margin-top: 24px;">
            <h6 style="font-weight: 700; color: #2c3e50; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-image"></i>
                Foto Kartu Keluarga (KK)
            </h6>
            <div style="position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); cursor: pointer;" 
                 onclick="openImageFullscreen('${fullUrl}')">
                <img src="${fullUrl}" 
                     alt="Foto KK" 
                     style="width: 100%; height: auto; display: block; transition: transform 0.3s ease;"
                     onmouseover="this.style.transform='scale(1.02)'"
                     onmouseout="this.style.transform='scale(1)'">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); padding: 16px; color: white; text-align: center;">
                    <i class="fas fa-search-plus"></i>
                    <span style="margin-left: 8px; font-weight: 600; font-size: 14px;">Klik untuk memperbesar</span>
                </div>
            </div>
        </div>
    `;
}

// ✅ FUNGSI UNTUK FULL SCREEN IMAGE (MODAL HILANG, GAMBAR MUNCUL)
function openImageFullscreen(imageUrl) {
    // Tutup semua modal Bootstrap
    $('#modalVerifikasi').modal('hide');
    $('#modalDetail').modal('hide');
    
    // Tunggu modal hilang, lalu tampilkan gambar fullscreen
    setTimeout(() => {
        Swal.fire({
            imageUrl: imageUrl,
            imageAlt: 'Foto Kartu Keluarga',
            width: '95%',
            showCloseButton: true,
            showConfirmButton: false,
            background: '#fff',
            backdrop: 'rgba(0,0,0,0.95)',
            customClass: {
                image: 'img-fluid',
                popup: 'rounded-3'
            },
            imageWidth: '100%',
            imageHeight: 'auto'
        });
    }, 300);
}

// ** Open Modal Verifikasi **
function openVerifikasiModal(id) {
    $.ajax({
        url: `/admin/pemasangan-baru/${id}`,
        method: 'GET',
        success: function(res) {
            $('#verifikasiData').html(`
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <div class="info-box-content">
                        <strong>Perhatian:</strong>
                        <p>Setelah diverifikasi, data warga akan dipindahkan ke sistem dan mendapat nomor pendaftaran serta kode akses.</p>
                    </div>
                </div>
                
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 35%;">Nama Lengkap</th>
                        <td><strong>${res.nama_lengkap}</strong></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>${res.alamat}</td>
                    </tr>
                    <tr>
                        <th>RT</th>
                        <td><strong>${res.rt ?? '-'}</strong></td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td>${res.no_hp}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>${res.jenis_kelamin == 'L' ? '<span class="badge badge-gender-male"><i class="fas fa-mars"></i> Laki-laki</span>' : '<span class="badge badge-gender-female"><i class="fas fa-venus"></i> Perempuan</span>'}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>${res.tanggal_lahir ?? '-'}</td>
                    </tr>
                </table>
                
                ${createImagePreview(res.foto_kk)}
            `);
            $('#formVerifikasi').attr('action', `/admin/pemasangan-baru/${id}/verifikasi`);
            $('#modalVerifikasi').modal('show');
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal memuat data pengajuan',
                confirmButtonColor: '#dc3545'
            });
        }
    });
}

// ** Open Modal Tolak ** (TANPA FOTO KK)
function openTolakModal(id) {
    $('#formTolak').attr('action', `/admin/pemasangan-baru/${id}/verifikasi`);
    $('#catatan_admin').val('');
    $('#modalTolak').modal('show');
}

// ** Open Modal Detail **
function openDetailModal(id) {
    $.ajax({
        url: `/admin/pemasangan-baru/${id}`,
        method: 'GET',
        success: function(res) {
            let statusBadge = '';
            if (res.status === 'aktif') {
                statusBadge = '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Aktif</span>';
            } else if (res.status === 'nonaktif') {
                statusBadge = '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Nonaktif</span>';
            } else {
                statusBadge = '<span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>';
            }

            let detailHTML = `
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 35%;">Status</th>
                        <td>${statusBadge}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td><strong>${res.nama_lengkap}</strong></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>${res.alamat}</td>
                    </tr>
                    <tr>
                        <th>RT</th>
                        <td><strong>${res.rt ?? '-'}</strong></td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td>${res.no_hp}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>${res.jenis_kelamin == 'L' ? '<span class="badge badge-gender-male"><i class="fas fa-mars"></i> Laki-laki</span>' : '<span class="badge badge-gender-female"><i class="fas fa-venus"></i> Perempuan</span>'}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>${res.tanggal_lahir ?? '-'}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pengajuan</th>
                        <td>${new Date(res.created_at).toLocaleString('id-ID', { 
                            day: '2-digit', 
                            month: '2-digit', 
                            year: 'numeric', 
                            hour: '2-digit', 
                            minute: '2-digit' 
                        })}</td>
                    </tr>
                </table>
            `;

            // Jika status aktif, tampilkan credential
            if (res.status === 'aktif' && res.nomor_pendaftaran && res.kode_akses) {
                detailHTML += `
                    <div class="credential-box">
                        <h6><i class="fas fa-key"></i> Informasi Akun Warga</h6>
                        <div class="credential-item">
                            <span class="credential-label">Nomor Pendaftaran:</span>
                            <span class="credential-value">${res.nomor_pendaftaran}</span>
                        </div>
                        <div class="credential-item">
                            <span class="credential-label">Kode Akses:</span>
                            <span class="credential-value">${res.kode_akses}</span>
                        </div>
                    </div>
                `;
            }

            // Tampilkan catatan admin jika ditolak
            if (res.status === 'nonaktif' && res.catatan_admin) {
                detailHTML += `
                    <div class="alert alert-danger" style="margin-top: 16px; background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); border: 2px solid #dc3545;">
                        <strong><i class="fas fa-exclamation-circle"></i> Alasan Penolakan:</strong>
                        <p style="margin: 8px 0 0 0; color: #721c24;">${res.catatan_admin}</p>
                    </div>
                `;
            }

            // ✅ TAMBAHKAN FOTO KK DI BAWAH
            detailHTML += createImagePreview(res.foto_kk);

            $('#detailData').html(detailHTML);
            $('#modalDetail').modal('show');
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal memuat data detail',
                confirmButtonColor: '#dc3545'
            });
        }
    });
}

// ** Open Modal Hapus **
function openHapusModal(id) {
    $('#formHapus').attr('action', `/admin/pemasangan-baru/${id}`);
    $('#modalHapus').modal('show');
}

// ** Submit Form Verifikasi **
$('#formVerifikasi').submit(function(e) {
    e.preventDefault();
    
    $('#modalVerifikasi').modal('hide');
    
    setTimeout(() => {
        Swal.fire({
            title: 'Konfirmasi Verifikasi',
            text: 'Yakin ingin memverifikasi dan mengaktifkan warga ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Verifikasi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $('#formVerifikasi').attr('action'),
                    method: 'POST',
                    data: $('#formVerifikasi').serialize(),
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Memproses...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Pengajuan berhasil diverifikasi dan warga telah aktif',
                            confirmButtonColor: '#28a745'
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        let errorMsg = 'Gagal memproses verifikasi!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            } else {
                $('#modalVerifikasi').modal('show');
            }
        });
    }, 300);
});

// ** Submit Form Tolak **
$('#formTolak').submit(function(e){
    e.preventDefault();
    
    $('#modalTolak').modal('hide');
    
    setTimeout(() => {
        Swal.fire({
            title: 'Konfirmasi Penolakan',
            text: 'Yakin ingin menolak pengajuan ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $('#formTolak').attr('action'),
                    method: 'POST',
                    data: $('#formTolak').serialize(),
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Memproses...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Pengajuan berhasil ditolak',
                            confirmButtonColor: '#28a745'
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        let errorMsg = 'Gagal memproses penolakan!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            } else {
                $('#modalTolak').modal('show');
            }
        });
    }, 300);
});

// ** Submit Form Hapus **
$('#formHapus').submit(function(e){
    e.preventDefault();
    
    $('#modalHapus').modal('hide');
    
    setTimeout(() => {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Data akan dihapus permanen dan tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $('#formHapus').attr('action'),
                    method: 'POST',
                    data: $('#formHapus').serialize(),
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Pengajuan berhasil dihapus',
                            confirmButtonColor: '#28a745'
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        let errorMsg = 'Gagal menghapus pengajuan!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg,
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            } else {
                $('#modalHapus').modal('show');
            }
        });
    }, 300);
});

// ✅ PERBAIKAN: Event listener untuk tombol close dan batal yang lebih spesifik
$(document).ready(function() {
    // Close button untuk semua modal
    $('.btn-close, [data-bs-dismiss="modal"]').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const modal = $(this).closest('.modal');
        modal.modal('hide');
    });
    
    // Tombol Batal khusus untuk setiap modal
    $('#modalVerifikasi .btn-secondary').on('click', function(e) {
        e.preventDefault();
        $('#modalVerifikasi').modal('hide');
    });
    
    $('#modalTolak .btn-secondary').on('click', function(e) {
        e.preventDefault();
        $('#modalTolak').modal('hide');
    });
    
    $('#modalDetail .btn-secondary').on('click', function(e) {
        e.preventDefault();
        $('#modalDetail').modal('hide');
    });
    
    $('#modalHapus .btn-secondary').on('click', function(e) {
        e.preventDefault();
        $('#modalHapus').modal('hide');
    });
});

// ✅ Close modal on backdrop click (klik di luar modal)
$(document).on('click', '.modal', function(e) {
    if ($(e.target).hasClass('modal')) {
        $(this).modal('hide');
    }
});
</script>
@endpush
