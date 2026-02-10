@extends('layouts.admin.main')
@section('title', 'Data RT')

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
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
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

    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        border: 2px solid #dc3545;
        color: #721c24;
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
        text-decoration: none;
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
        white-space: nowrap;
        border: none;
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

    .modern-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .modern-table tbody tr:hover {
        background: linear-gradient(to right, #f8f9ff, #ffffff);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }

    .modern-table tbody td {
        padding: 16px 12px;
        vertical-align: middle;
        text-align: center;
        font-size: 14px;
        border: none;
    }

    /* =====================
       CELL STYLES
    ===================== */
    .cell-name {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-weight: 600;
        color: #2c3e50;
    }

    .cell-name i {
        font-size: 20px;
        color: #667eea;
    }

    .badge-count {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-block;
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
        padding: 8px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-detail {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }

    .btn-detail:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4);
    }

    .btn-edit {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        color: #212529;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #ffb300 0%, #ffa000 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .btn-delete:hover {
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
       MODAL STYLES
    ===================== */
    .modal-rt {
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

    .modal-rt.show {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .modal-content-rt {
        background: white;
        border-radius: 16px;
        max-width: 600px;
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

    .modal-header-rt {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header-rt h4 {
        margin: 0;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .close-modal-rt {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
    }

    .close-modal-rt:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body-rt {
        padding: 24px;
        max-height: calc(90vh - 160px);
        overflow-y: auto;
    }

    .modal-body-rt::-webkit-scrollbar {
        width: 8px;
    }

    .modal-body-rt::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .modal-body-rt::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #667eea, #764ba2);
        border-radius: 10px;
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
    .modal-footer-rt {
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
       DELETE WARNING BOX
    ===================== */
    .delete-warning {
        background: #fff3cd;
        border: 2px solid #ffc107;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .delete-warning-content {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        text-align: left;
    }

    .delete-warning-icon {
        color: #856404;
        font-size: 20px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .delete-warning-text {
        flex: 1;
    }

    .delete-warning-title {
        color: #856404;
        margin: 0;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .delete-warning-message {
        color: #856404;
        margin: 0;
        font-size: 13px;
        line-height: 1.6;
    }

    /* =====================
       RESPONSIVE
    ===================== */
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

        .action-buttons {
            flex-direction: column;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }

        .pagination-wrapper {
            flex-direction: column;
            gap: 12px;
        }

        .modal-content-rt {
            margin: 10px;
        }

        .modal-footer-rt {
            flex-direction: column;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
            justify-content: center;
        }

        .cell-name {
            flex-direction: column;
            gap: 6px;
        }
    }
</style>
<div class="main-content">
    <section class="section">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-sitemap"></i>
                Data RT 
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <span>Data RT</span>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> 
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> 
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Action Bar -->
        <div class="action-bar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" 
                       id="searchInput" 
                       placeholder="Cari nama RT, username, atau email..."
                       value="{{ request('search') }}">
            </div>
            <button onclick="openModal()" class="btn-add">
                <i class="fas fa-plus"></i>
                Tambah RT
            </button>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-card-header">
                <h5>
                    <i class="fas fa-table"></i>
                    Daftar RT
                </h5>
            </div>
            <div class="table-responsive">
                <table class="modern-table">
                   <thead>
                    <tr>
                        <!-- Kolom No dengan Sorting berdasarkan ID -->
                        <th style="width: 60px;">
                            <a href="?sortfield=id&sortorder={{ (request('sortfield') == 'id' && request('sortorder') == 'asc') ? 'desc' : 'asc' }}&search={{ request('search') }}" 
                            class="sort-link">
                                <span>No</span>
                                @if(request('sortfield') == 'id')
                                    <i class="fas fa-sort-{{ request('sortorder') == 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        
                        <!-- Nama RT -->
                        <th>
                            <a href="?sortfield=name&sortorder={{ (request('sortfield') == 'name' && request('sortorder') == 'asc') ? 'desc' : 'asc' }}&search={{ request('search') }}" 
                            class="sort-link">
                                <span>Nama RT</span>
                                @if(request('sortfield') == 'name')
                                    <i class="fas fa-sort-{{ request('sortorder') == 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        
                        <!-- Username -->
                        <th>
                            <a href="?sortfield=username&sortorder={{ (request('sortfield') == 'username' && request('sortorder') == 'asc') ? 'desc' : 'asc' }}&search={{ request('search') }}" 
                            class="sort-link">
                                <span>Username</span>
                                @if(request('sortfield') == 'username')
                                    <i class="fas fa-sort-{{ request('sortorder') == 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        
                        <!-- Email -->
                        <th>
                            <a href="?sortfield=email&sortorder={{ (request('sortfield') == 'email' && request('sortorder') == 'asc') ? 'desc' : 'asc' }}&search={{ request('search') }}" 
                            class="sort-link">
                                <span>Email</span>
                                @if(request('sortfield') == 'email')
                                    <i class="fas fa-sort-{{ request('sortorder') == 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        
                        <th>Jumlah Warga</th>
                        <th>Total Transaksi</th>
                        
                        <!-- Terdaftar -->
                        <th>
                            <a href="?sortfield=created_at&sortorder={{ (request('sortfield') == 'created_at' && request('sortorder') == 'asc') ? 'desc' : 'asc' }}&search={{ request('search') }}" 
                            class="sort-link">
                                <span>Terdaftar</span>
                                @if(request('sortfield') == 'created_at')
                                    <i class="fas fa-sort-{{ request('sortorder') == 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort"></i>
                                @endif
                            </a>
                        </th>
                        
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>

                    <tbody>
                        @forelse($rts as $index => $rt)
                            <tr>
                                <td>{{ $rts->firstItem() + $index }}</td>
                                <td>
                                    <div class="cell-name">
                                        <i class="fas fa-building"></i>
                                        <span>{{ $rt->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $rt->username }}</td>
                                <td>{{ $rt->email }}</td>
                                <td>
                                    <span class="badge-count">{{ $rt->wargas_count }} Warga</span>
                                </td>
                                <td>
                                    <span class="badge-count">{{ $rt->pembayaran_count }} Transaksi</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($rt->created_at)->format('d-m-Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <!-- Detail Button -->
                                        <button 
                                            class="btn-action btn-detail" 
                                            data-id="{{ $rt->id }}"
                                            data-name="{{ addslashes($rt->name) }}"
                                            data-username="{{ $rt->username }}"
                                            data-email="{{ $rt->email }}"
                                            data-warga="{{ $rt->wargas_count }}"
                                            data-pembayaran="{{ $rt->pembayaran_count }}"
                                            data-created="{{ \Carbon\Carbon::parse($rt->created_at)->format('d M Y, H:i') }}"
                                            onclick="showDetail(this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <!-- Edit Button -->
                                        <button 
                                            class="btn-action btn-edit" 
                                            data-id="{{ $rt->id }}"
                                            data-name="{{ addslashes($rt->name) }}"
                                            data-username="{{ $rt->username }}"
                                            data-email="{{ $rt->email }}"
                                            onclick="editRT(this)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        <!-- Delete Button -->
                                        <button 
                                            class="btn-action btn-delete"
                                            data-id="{{ $rt->id }}"
                                            data-name="{{ addslashes($rt->name) }}"
                                            data-warga="{{ $rt->wargas_count }}"
                                            data-pembayaran="{{ $rt->pembayaran_count }}"
                                            onclick="confirmDelete(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p>Belum ada data RT yang terdaftar. Klik tombol "Tambah RT Baru" untuk menambahkan data.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($rts->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Menampilkan <strong>{{ $rts->firstItem() }}</strong> - <strong>{{ $rts->lastItem() }}</strong> dari <strong>{{ $rts->total() }}</strong> data
                </div>
                <div class="pagination-links">
                    {{ $rts->appends(request()->all())->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif
        </div>
    </section>
</div>
<!-- Modal Add/Edit RT -->
<div id="modalRT" class="modal-rt">
    <div class="modal-content-rt">
        <div class="modal-header-rt">
            <h4>
                <i class="fas fa-building"></i>
                <span id="modalTitle">Tambah RT</span>
            </h4>
            <button class="close-modal-rt" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="formRT" method="POST" action="{{ route('admin.rt.store') }}">
            @csrf
            <input type="hidden" id="methodField" name="_method" value="POST">
            <input type="hidden" id="rtId" name="rt_id" value="">
            
            <div class="modal-body-rt">
                <!-- Nama RT -->
                <div class="form-group">
                    <label>Nama RT <span>*</span></label>
                    <input type="text" 
                           class="form-control" 
                           id="name" 
                           name="name" 
                           placeholder="Contoh: RT 01" 
                           required>
                    <small class="error-message" id="error-name"></small>
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label>Username <span>*</span></label>
                    <input type="text" 
                           class="form-control" 
                           id="username" 
                           name="username" 
                           placeholder="Username untuk login" 
                           required>
                    <small class="error-message" id="error-username"></small>
                    <small class="form-help">Username digunakan untuk login ke sistem</small>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label>Email <span>*</span></label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           placeholder="email@example.com" 
                           required>
                    <small class="error-message" id="error-email"></small>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label>Password <span id="passwordRequired">*</span></label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Minimal 8 karakter"
                           minlength="8">
                    <small class="error-message" id="error-password"></small>
                    <small class="form-help" id="passwordHelp">Minimal 8 karakter, kombinasi huruf dan angka</small>
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label>Konfirmasi Password <span id="confirmRequired">*</span></label>
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Ulangi password"
                           minlength="8">
                    <small class="error-message" id="error-password_confirmation"></small>
                </div>
            </div>

            <div class="modal-footer-rt">
                <button type="button" class="btn-cancel" onclick="closeModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-submit" id="btnSubmit">
                    <i class="fas fa-save"></i> 
                    <span id="btnText">Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete Confirmation -->
<div id="modalDelete" class="modal-rt">
    <div class="modal-content-rt" style="max-width: 500px;">
        <div class="modal-header-rt" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
            <h4>
                <i class="fas fa-exclamation-triangle"></i>
                <span>Konfirmasi Hapus</span>
            </h4>
            <button class="close-modal-rt" onclick="closeDeleteModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body-rt" style="text-align: center; padding: 30px 24px;">
            <div style="font-size: 64px; color: #dc3545; margin-bottom: 20px;">
                <i class="fas fa-trash-alt"></i>
            </div>
            <h5 style="font-size: 18px; font-weight: 700; color: #2c3e50; margin-bottom: 12px;">
                Yakin ingin menghapus RT ini?
            </h5>
            <p style="color: #6c757d; margin-bottom: 20px; font-size: 14px;">
                <strong id="deleteRTName" style="color: #dc3545;"></strong>
            </p>
            
            <div id="deleteWarning" class="delete-warning" style="display: none;">
                <div class="delete-warning-content">
                    <i class="fas fa-exclamation-circle delete-warning-icon"></i>
                    <div class="delete-warning-text">
                        <p class="delete-warning-title">⚠️ Peringatan!</p>
                        <p id="deleteWarningText" class="delete-warning-message"></p>
                    </div>
                </div>
            </div>

            <p style="color: #6c757d; font-size: 13px;">
                Data yang dihapus tidak dapat dikembalikan!
            </p>
        </div>

        <div class="modal-footer-rt">
            <button type="button" class="btn-cancel" onclick="closeDeleteModal()">
                <i class="fas fa-times"></i> Batal
            </button>
            <form id="formDelete" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <i class="fas fa-trash"></i> 
                    <span>Ya, Hapus!</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail RT -->
<div id="modalDetail" class="modal-rt">
    <div class="modal-content-rt" style="max-width: 700px;">
        <div class="modal-header-rt" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
            <h4>
                <i class="fas fa-info-circle"></i>
                <span>Detail Data RT</span>
            </h4>
            <button class="close-modal-rt" onclick="closeDetailModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body-rt" style="padding: 30px 24px;">
            <!-- RT Info -->
            <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h5 style="margin: 0 0 16px 0; color: #2c3e50; font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-building" style="color: #17a2b8;"></i>
                    <span id="detailName"></span>
                </h5>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">Username</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-user" style="color: #17a2b8; margin-right: 8px;"></i>
                            <span id="detailUsername"></span>
                        </p>
                    </div>
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">Email</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-envelope" style="color: #17a2b8; margin-right: 8px;"></i>
                            <span id="detailEmail"></span>
                        </p>
                    </div>
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">Terdaftar</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-calendar" style="color: #17a2b8; margin-right: 8px;"></i>
                            <span id="detailCreated"></span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <h6 style="margin: 0 0 16px 0; color: #2c3e50; font-size: 16px; font-weight: 700;">Statistik</h6>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px;">
                <!-- Jumlah Warga -->
                <div style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); padding: 20px; border-radius: 12px; border: 2px solid #28a745;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fas fa-users" style="font-size: 32px; color: #28a745;"></i>
                        <div>
                            <p style="margin: 0; font-size: 12px; color: #155724; font-weight: 600;">Jumlah Warga</p>
                            <p style="margin: 4px 0 0 0; font-size: 24px; color: #28a745; font-weight: 700;" id="detailWarga"></p>
                        </div>
                    </div>
                </div>

                <!-- Total Transaksi -->
                <div style="background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%); padding: 20px; border-radius: 12px; border: 2px solid #17a2b8;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fas fa-money-bill-wave" style="font-size: 32px; color: #17a2b8;"></i>
                        <div>
                            <p style="margin: 0; font-size: 12px; color: #0c5460; font-weight: 600;">Total Transaksi</p>
                            <p style="margin: 4px 0 0 0; font-size: 24px; color: #17a2b8; font-weight: 700;" id="detailPembayaran"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer-rt">
            <button type="button" class="btn-cancel" onclick="closeDetailModal()">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // =====================
    // LIVE SEARCH
    // =====================
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const searchValue = this.value;
            searchTimeout = setTimeout(function() {
                const url = new URL(window.location.href);
                url.searchParams.set('search', searchValue);
                window.location.href = url.toString();
            }, 500);
        });
    }

    // =====================
    // MODAL ADD/EDIT RT
    // =====================
    
    // Open Modal (Add)
    function openModal() {
        document.getElementById('modalTitle').textContent = 'Tambah RT Baru';
        document.getElementById('formRT').action = '{{ route("admin.rt.store") }}';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('rtId').value = '';
        document.getElementById('formRT').reset();
        document.getElementById('btnText').textContent = 'Simpan';
        
        // Password required for add
        document.getElementById('password').required = true;
        document.getElementById('password_confirmation').required = true;
        document.getElementById('passwordRequired').style.display = 'inline';
        document.getElementById('confirmRequired').style.display = 'inline';
        document.getElementById('passwordHelp').textContent = 'Minimal 8 karakter, kombinasi huruf dan angka';
        
        clearErrors();
        document.getElementById('modalRT').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // Edit RT
    function editRT(button) {
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const username = button.getAttribute('data-username');
        const email = button.getAttribute('data-email');
        
        document.getElementById('modalTitle').textContent = 'Edit Data RT';
        document.getElementById('formRT').action = '{{ url("admin/rt") }}/' + id;
        document.getElementById('methodField').value = 'PUT';
        document.getElementById('rtId').value = id;
        document.getElementById('btnText').textContent = 'Update';
        
        document.getElementById('name').value = name;
        document.getElementById('username').value = username;
        document.getElementById('email').value = email;
        document.getElementById('password').value = '';
        document.getElementById('password_confirmation').value = '';
        
        // Password optional for edit
        document.getElementById('password').required = false;
        document.getElementById('password_confirmation').required = false;
        document.getElementById('passwordRequired').style.display = 'none';
        document.getElementById('confirmRequired').style.display = 'none';
        document.getElementById('passwordHelp').textContent = 'Kosongkan jika tidak ingin mengubah password';
        
        clearErrors();
        document.getElementById('modalRT').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // Close Modal Add/Edit
    function closeModal() {
        document.getElementById('modalRT').classList.remove('show');
        document.body.style.overflow = 'auto';
        document.getElementById('formRT').reset();
        clearErrors();
    }

    // =====================
    // MODAL DELETE
    // =====================
    
    function confirmDelete(button) {
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const wargaCount = parseInt(button.getAttribute('data-warga'));
        const pembayaranCount = parseInt(button.getAttribute('data-pembayaran'));
        
        document.getElementById('deleteRTName').textContent = name;
        document.getElementById('formDelete').action = '{{ url("admin/rt") }}/' + id;
        
        // Show warning if has related data
        const warningDiv = document.getElementById('deleteWarning');
        const warningText = document.getElementById('deleteWarningText');
        
        if (wargaCount > 0 || pembayaranCount > 0) {
            warningDiv.style.display = 'block';
            warningText.innerHTML = `RT ini memiliki <strong>${wargaCount} warga</strong> dan <strong>${pembayaranCount} transaksi</strong>.<br>Pastikan data tersebut sudah dipindahkan atau dihapus terlebih dahulu.`;
        } else {
            warningDiv.style.display = 'none';
        }
        
        document.getElementById('modalDelete').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.remove('show');
        document.body.style.overflow = 'auto';
    }

    // =====================
    // MODAL DETAIL
    // =====================
    
    function showDetail(button) {
        const name = button.getAttribute('data-name');
        const username = button.getAttribute('data-username');
        const email = button.getAttribute('data-email');
        const warga = button.getAttribute('data-warga');
        const pembayaran = button.getAttribute('data-pembayaran');
        const created = button.getAttribute('data-created');
        
        document.getElementById('detailName').textContent = name;
        document.getElementById('detailUsername').textContent = username;
        document.getElementById('detailEmail').textContent = email;
        document.getElementById('detailWarga').textContent = warga + ' Warga';
        document.getElementById('detailPembayaran').textContent = pembayaran + ' Transaksi';
        document.getElementById('detailCreated').textContent = created;
        
        document.getElementById('modalDetail').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDetailModal() {
        document.getElementById('modalDetail').classList.remove('show');
        document.body.style.overflow = 'auto';
    }

    // =====================
    // UTILITIES
    // =====================
    
    // Clear Errors
    function clearErrors() {
        document.querySelectorAll('.form-control').forEach(input => {
            input.classList.remove('error');
        });
        document.querySelectorAll('.error-message').forEach(msg => {
            msg.classList.remove('show');
            msg.textContent = '';
        });
    }

    // Validate Password Match
    document.getElementById('password_confirmation').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirm = this.value;
        
        if (confirm && password !== confirm) {
            this.classList.add('error');
            document.getElementById('error-password_confirmation').textContent = 'Password tidak cocok';
            document.getElementById('error-password_confirmation').classList.add('show');
        } else {
            this.classList.remove('error');
            document.getElementById('error-password_confirmation').classList.remove('show');
        }
    });

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modalRT = document.getElementById('modalRT');
        const modalDelete = document.getElementById('modalDelete');
        const modalDetail = document.getElementById('modalDetail');
        
        if (event.target === modalRT) {
            closeModal();
        }
        if (event.target === modalDelete) {
            closeDeleteModal();
        }
        if (event.target === modalDetail) {
            closeDetailModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closeDeleteModal();
            closeDetailModal();
        }
    });

    // Form Submit Handler (Add/Edit)
    document.getElementById('formRT').addEventListener('submit', function(e) {
        const btnSubmit = document.getElementById('btnSubmit');
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    });

    // Form Submit Handler (Delete)
    document.getElementById('formDelete').addEventListener('submit', function(e) {
        const btnDelete = this.querySelector('.btn-submit');
        btnDelete.disabled = true;
        btnDelete.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
    });

    // Show Laravel validation errors
    @if($errors->any())
        openModal();
        @foreach($errors->all() as $error)
            alert('{{ $error }}');
        @endforeach
    @endif

    // Auto dismiss alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        });
    }, 5000);
</script>
@endpush
