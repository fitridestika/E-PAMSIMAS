@extends('layouts.admin.main')
@section('title', 'Admin Warga')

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

    .table-card-header h4 {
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
    }

    .sort-link:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .sort-link i.fa-sort-up,
    .sort-link i.fa-sort-down {
        color: #ffd700;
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
       BADGES
    ===================== */
    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .status-badge.aktif {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .status-badge.nonaktif {
        background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
        color: white;
    }

    .status-badge.pending {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        color: #212529;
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
    }

    .pagination-links .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }

    /* =====================
       MODAL STYLES
    ===================== */
    .modal-warga {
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
    }

    .modal-warga.show {
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal-content-warga {
        background: white;
        border-radius: 16px;
        max-width: 800px;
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

    .modal-header-warga {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header-warga h4 {
        margin: 0;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .close-modal-warga {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .close-modal-warga:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body-warga {
        padding: 24px;
        max-height: calc(90vh - 160px);
        overflow-y: auto;
    }

    .modal-body-warga::-webkit-scrollbar {
        width: 8px;
    }

    .modal-body-warga::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #667eea, #764ba2);
        border-radius: 10px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 16px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group label .required {
        color: #dc3545;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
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
        margin-top: 4px;
        display: none;
    }

    .error-message.show {
        display: block;
    }

    .form-help {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
    }

    .radio-group {
        display: flex;
        gap: 20px;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .radio-option input[type="radio"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .modal-footer-warga {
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
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #dee2e6;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 600;
        display: flex;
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
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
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

        .modal-content-warga {
            margin: 10px;
        }

        .modal-footer-warga {
            flex-direction: column;
        }

        .btn-cancel, .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="main-content">
    <section class="section">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-users"></i>
                Data Warga
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <span>Data Warga</span>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="action-bar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" 
                       id="searchInput" 
                       placeholder="Cari nama, alamat, atau no HP..."
                       value="{{ request('search') }}">
            </div>
            <button onclick="openModal()" class="btn-add">
                <i class="fas fa-plus"></i>
                Tambah Warga
            </button>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-card-header">
                <h4>
                    <i class="fas fa-table"></i>
                    Daftar Warga Terdaftar
                </h4>
            </div>
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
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
                            
                            <th>
                                <a href="?sortfield=nama_lengkap&sortorder={{ (request('sortfield') == 'nama_lengkap' && request('sortorder') == 'asc') ? 'desc' : 'asc' }}&search={{ request('search') }}" 
                                class="sort-link">
                                    <span>Nama Lengkap</span>
                                    @if(request('sortfield') == 'nama_lengkap')
                                        <i class="fas fa-sort-{{ request('sortorder') == 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            
                            <th>RT</th>
                            <th>No HP</th>
                            <th>Gender</th>
                            <th>Status</th>
                            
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
                        @forelse ($data as $index => $item)
                            <tr>
                                <td>{{ $data->firstItem() + $index }}</td>
                                <td>{{ $item->nama_lengkap }}</td>
                                <td>{{ $item->rt->name ?? '-' }}</td>
                                <td>{{ $item->no_hp }}</td>
                                <td>
                                    @if($item->jenis_kelamin == 'L')
                                        <i class="fas fa-mars text-primary"></i> Laki-laki
                                    @else
                                        <i class="fas fa-venus text-danger"></i> Perempuan
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 'aktif')
                                        <span class="status-badge aktif">
                                            <i class="fas fa-check-circle"></i> Aktif
                                        </span>
                                    @elseif($item->status == 'nonaktif')
                                        <span class="status-badge nonaktif">
                                            <i class="fas fa-times-circle"></i> Nonaktif
                                        </span>
                                    @else
                                        <span class="status-badge pending">
                                            <i class="fas fa-hourglass-half"></i> Pending
                                        </span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        {{-- ✅ METODE TERBAIK: Base64 encoding --}}
                                        <button 
                                            class="btn-action btn-detail" 
                                            data-warga-encoded="{{ base64_encode(json_encode([
                                                'id' => $item->id,
                                                'nomor' => $item->nomor_pendaftaran,
                                                'nama' => $item->nama_lengkap,
                                                'rt' => $item->rt->name ?? '-',
                                                'alamat' => $item->alamat,
                                                'hp' => $item->no_hp,
                                                'gender' => $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                                                'tgl' => $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d M Y') : '-',
                                                'status' => $item->status,
                                                'created' => \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i')
                                            ])) }}"
                                            onclick="showDetail(this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <button 
                                            class="btn-action btn-edit"
                                            data-warga-encoded="{{ base64_encode(json_encode([
                                                'id' => $item->id,
                                                'rt_id' => $item->rt_id,
                                                'nama' => $item->nama_lengkap,
                                                'alamat' => $item->alamat,
                                                'hp' => $item->no_hp,
                                                'gender' => $item->jenis_kelamin,
                                                'tgl_raw' => $item->tanggal_lahir ?? ''
                                            ])) }}"
                                            onclick="editWarga(this)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        
                                        <button 
                                            class="btn-action btn-delete"
                                            data-warga-encoded="{{ base64_encode(json_encode([
                                                'id' => $item->id,
                                                'nama' => $item->nama_lengkap
                                            ])) }}"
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
                                        <i class="fas fa-users-slash"></i>
                                        <h5>Tidak Ada Data</h5>
                                        <p>Belum ada data warga yang terdaftar. Klik tombol "Tambah Warga" untuk menambahkan data.</p>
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
    </section>
</div>

<!-- Modal Add/Edit Warga -->
<div id="modalWarga" class="modal-warga">
    <div class="modal-content-warga">
        <div class="modal-header-warga">
            <h4>
                <i class="fas fa-user-plus"></i>
                <span id="modalTitle">Tambah Warga Baru</span>
            </h4>
            <button class="close-modal-warga" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="formWarga" method="POST" action="{{ route('admin.warga.store') }}">
            @csrf
            <input type="hidden" id="methodField" name="_method" value="POST">
            <input type="hidden" id="wargaId" name="warga_id" value="">
            
            <div class="modal-body-warga">
                <!-- RT -->
                <div class="form-group">
                    <label>RT <span class="required">*</span></label>
                    <select class="form-control" id="rt_id" name="rt_id" required>
                        <option value="">Pilih RT</option>
                        @foreach($rts as $rt)
                            <option value="{{ $rt->id }}">{{ $rt->name }}</option>
                        @endforeach
                    </select>
                    <small class="error-message" id="error-rt_id"></small>
                </div>

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama lengkap warga" required>
                    <small class="error-message" id="error-nama_lengkap"></small>
                </div>

                <!-- Alamat -->
                <div class="form-group">
                    <label>Alamat <span class="required">*</span></label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap warga" required></textarea>
                    <small class="error-message" id="error-alamat"></small>
                </div>

                <!-- Row 2: No HP & Tanggal Lahir -->
                <div class="form-row">
                    <div class="form-group">
                        <label>No HP <span class="required">*</span></label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="no_hp" 
                            name="no_hp" 
                            placeholder="08XXXXXXXXXX" 
                            maxlength="13"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            required>
                        <small class="form-help">Format: 08XXXXXXXXXX (10-13 digit)</small>
                        <small class="error-message" id="error-no_hp"></small>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir">
                        <small class="error-message" id="error-tanggal_lahir"></small>
                    </div>
                </div>

                <!-- Jenis Kelamin -->
                <div class="form-group">
                    <label>Jenis Kelamin <span class="required">*</span></label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="gender_l" name="jenis_kelamin" value="L" required checked>
                            <label for="gender_l" style="margin: 0; cursor: pointer;">
                                <i class="fas fa-mars text-primary"></i> Laki-laki
                            </label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="gender_p" name="jenis_kelamin" value="P" required>
                            <label for="gender_p" style="margin: 0; cursor: pointer;">
                                <i class="fas fa-venus text-danger"></i> Perempuan
                            </label>
                        </div>
                    </div>
                    <small class="error-message" id="error-jenis_kelamin"></small>
                </div>

                <!-- Info Auto-Generate -->
                <div style="background: #e7f3ff; border: 2px solid #2196F3; border-radius: 8px; padding: 12px; margin-top: 16px;">
                    <p style="margin: 0; font-size: 13px; color: #1976D2;">
                        <i class="fas fa-info-circle"></i> <strong>Info:</strong> 
                        Nomor pendaftaran dan kode akses akan digenerate otomatis. Status warga akan di-set <strong>AKTIF</strong>.
                    </p>
                </div>
            </div>

            <div class="modal-footer-warga">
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

<!-- Modal Detail Warga -->
<div id="modalDetail" class="modal-warga">
    <div class="modal-content-warga" style="max-width: 700px;">
        <div class="modal-header-warga" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
            <h4>
                <i class="fas fa-user-circle"></i>
                <span>Detail Data Warga</span>
            </h4>
            <button class="close-modal-warga" onclick="closeDetailModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body-warga" style="padding: 30px 24px;">
            <!-- Warga Info -->
            <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                <h5 style="margin: 0 0 16px 0; color: #2c3e50; font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-user" style="color: #17a2b8;"></i>
                    <span id="detailNama"></span>
                </h5>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">No Pendaftaran</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-barcode" style="color: #17a2b8; margin-right: 8px;"></i>
                            <span id="detailNomor"></span>
                        </p>
                    </div>
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">RT</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-building" style="color: #17a2b8; margin-right: 8px;"></i>
                            <span id="detailRt"></span>
                        </p>
                    </div>
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">No HP</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-phone" style="color: #17a2b8; margin-right: 8px;"></i>
                            <span id="detailHp"></span>
                        </p>
                    </div>
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">Gender</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;" id="detailGender"></p>
                    </div>
                    <div>
                        <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">Tanggal Lahir</label>
                        <p style="margin: 4px 0 0 0; font-size: 14px; color: #2c3e50; font-weight: 600;">
                            <i class="fas fa-birthday-cake" style="color: #17a2b8; margin-right: 8px;"></i>
                            <span id="detailTgl"></span>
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

            <!-- Alamat -->
            <div style="margin-bottom: 20px;">
                <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">Alamat Lengkap</label>
                <p style="margin: 8px 0 0 0; font-size: 14px; color: #2c3e50; padding: 12px; background: #f8f9fa; border-radius: 8px; border: 1px solid #dee2e6;" id="detailAlamat"></p>
            </div>

            <!-- Status -->
            <div style="margin-bottom: 20px;">
                <label style="font-size: 12px; color: #6c757d; font-weight: 600; text-transform: uppercase;">Status</label>
                <div style="margin-top: 8px;" id="detailStatus"></div>
            </div>

            <!-- Download Formulir Section -->
            <div style="background: linear-gradient(135deg, #fff3cd 0%, #ffe8a1 100%); border: 2px solid #ffc107; border-radius: 12px; padding: 20px; margin-top: 20px;">
                <h6 style="margin: 0 0 12px 0; color: #856404; font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-file-download"></i>
                    Unduh Formulir
                </h6>
                <p style="margin: 0 0 16px 0; font-size: 13px; color: #856404; line-height: 1.6;">
                    Klik tombol di bawah ini untuk mengunduh formulir pendaftaran dalam format PDF. File ini berisi data lengkap warga beserta informasi login.
                </p>
                <a id="btnDownloadPdf" 
                   href="#" 
                   target="_blank"
                   style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; display: inline-flex; align-items: center; gap: 10px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);"
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220, 53, 69, 0.4)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(220, 53, 69, 0.3)';">
                    <i class="fas fa-file-pdf" style="font-size: 18px;"></i>
                    Unduh PDF
                </a>
            </div>
        </div>

        <div class="modal-footer-warga">
            <button type="button" class="btn-cancel" onclick="closeDetailModal()">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Delete Confirmation -->
<div id="modalDelete" class="modal-warga">
    <div class="modal-content-warga" style="max-width: 500px;">
        <div class="modal-header-warga" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
            <h4>
                <i class="fas fa-exclamation-triangle"></i>
                <span>Konfirmasi Hapus</span>
            </h4>
            <button class="close-modal-warga" onclick="closeDeleteModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body-warga" style="text-align: center; padding: 30px 24px;">
            <div style="font-size: 64px; color: #dc3545; margin-bottom: 20px;">
                <i class="fas fa-user-times"></i>
            </div>
            <h5 style="font-size: 18px; font-weight: 700; color: #2c3e50; margin-bottom: 12px;">
                Yakin ingin menghapus data warga ini?
            </h5>
            <p style="color: #6c757d; margin-bottom: 20px; font-size: 14px;">
                <strong id="deleteWargaName" style="color: #dc3545;"></strong>
            </p>
            
            <p style="color: #6c757d; font-size: 13px;">
                Data yang dihapus tidak dapat dikembalikan!
            </p>
        </div>

        <div class="modal-footer-warga">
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
    // HELPER: Decode Base64 JSON
    // =====================
    function decodeWargaData(button) {
        try {
            const encoded = button.getAttribute('data-warga-encoded');
            if (!encoded) {
                throw new Error('Data tidak ditemukan');
            }
            const decoded = atob(encoded); // Base64 decode
            return JSON.parse(decoded);
        } catch (error) {
            console.error('Error decoding warga data:', error);
            alert('Terjadi kesalahan saat memuat data warga');
            return null;
        }
    }

    // =====================
    // MODAL ADD/EDIT WARGA
    // =====================
    
    // Open Modal (Add)
    function openModal() {
        document.getElementById('modalTitle').textContent = 'Tambah Warga Baru';
        document.getElementById('formWarga').action = '{{ route("admin.warga.store") }}';
        document.getElementById('methodField').value = 'POST';
        document.getElementById('wargaId').value = '';
        document.getElementById('btnText').textContent = 'Simpan';
        
        // Reset form
        document.getElementById('formWarga').reset();
        document.getElementById('rt_id').value = '';
        document.getElementById('nama_lengkap').value = '';
        document.getElementById('alamat').value = '';
        document.getElementById('no_hp').value = '';
        document.getElementById('tanggal_lahir').value = '';
        document.getElementById('gender_l').checked = true;
        
        clearErrors();
        document.getElementById('modalWarga').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // ✅ FIXED: Edit Warga dengan Base64 decoding
    function editWarga(button) {
        const warga = decodeWargaData(button);
        if (!warga) return;
        
        document.getElementById('modalTitle').textContent = 'Edit Data Warga';
        document.getElementById('formWarga').action = '{{ url("admin/warga") }}/' + warga.id;
        document.getElementById('methodField').value = 'PUT';
        document.getElementById('wargaId').value = warga.id;
        document.getElementById('btnText').textContent = 'Update';
        
        // Isi form dengan data
        document.getElementById('rt_id').value = warga.rt_id || '';
        document.getElementById('nama_lengkap').value = warga.nama || '';
        document.getElementById('alamat').value = warga.alamat || '';
        document.getElementById('no_hp').value = warga.hp || '';
        document.getElementById('tanggal_lahir').value = warga.tgl_raw || '';
        
        // Set gender
        if (warga.gender === 'L') {
            document.getElementById('gender_l').checked = true;
        } else {
            document.getElementById('gender_p').checked = true;
        }
        
        clearErrors();
        document.getElementById('modalWarga').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // Close Modal Add/Edit
    function closeModal() {
        document.getElementById('modalWarga').classList.remove('show');
        document.body.style.overflow = 'auto';
        
        // Reset form
        document.getElementById('formWarga').reset();
        clearErrors();
    }

    // =====================
    // MODAL DETAIL
    // =====================
    
    // ✅ FIXED: Show Detail dengan Base64 decoding
    function showDetail(button) {
        const warga = decodeWargaData(button);
        if (!warga) return;
        
        document.getElementById('detailNomor').textContent = warga.nomor;
        document.getElementById('detailNama').textContent = warga.nama;
        document.getElementById('detailRt').textContent = warga.rt;
        document.getElementById('detailAlamat').textContent = warga.alamat;
        document.getElementById('detailHp').textContent = warga.hp;
        document.getElementById('detailTgl').textContent = warga.tgl;
        document.getElementById('detailCreated').textContent = warga.created;
        
        // Gender with icon
        const genderHtml = warga.gender === 'Laki-laki' 
            ? '<i class="fas fa-mars text-primary" style="margin-right: 8px;"></i>' + warga.gender
            : '<i class="fas fa-venus text-danger" style="margin-right: 8px;"></i>' + warga.gender;
        document.getElementById('detailGender').innerHTML = genderHtml;
        
        // Status badge
        let statusBadge = '';
        if (warga.status === 'aktif') {
            statusBadge = '<span class="status-badge aktif"><i class="fas fa-check-circle"></i> Aktif</span>';
        } else if (warga.status === 'nonaktif') {
            statusBadge = '<span class="status-badge nonaktif"><i class="fas fa-times-circle"></i> Nonaktif</span>';
        } else {
            statusBadge = '<span class="status-badge pending"><i class="fas fa-hourglass-half"></i> Pending</span>';
        }
        document.getElementById('detailStatus').innerHTML = statusBadge;
        
        // Set URL download PDF
        document.getElementById('btnDownloadPdf').href = '{{ url("admin/warga") }}/' + warga.id + '/formulir';
        
        document.getElementById('modalDetail').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDetailModal() {
        document.getElementById('modalDetail').classList.remove('show');
        document.body.style.overflow = 'auto';
    }

    // =====================
    // DELETE CONFIRMATION
    // =====================
    
    // ✅ FIXED: Confirm Delete dengan Base64 decoding
    function confirmDelete(button) {
        const warga = decodeWargaData(button);
        if (!warga) return;
        
        document.getElementById('deleteWargaName').textContent = warga.nama;
        document.getElementById('formDelete').action = '{{ url("admin/warga") }}/' + warga.id;
        
        document.getElementById('modalDelete').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.remove('show');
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

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modalWarga = document.getElementById('modalWarga');
        const modalDetail = document.getElementById('modalDetail');
        const modalDelete = document.getElementById('modalDelete');
        
        if (event.target === modalWarga) {
            closeModal();
        }
        if (event.target === modalDetail) {
            closeDetailModal();
        }
        if (event.target === modalDelete) {
            closeDeleteModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closeDetailModal();
            closeDeleteModal();
        }
    });

    // Form Submit Handler (Add/Edit)
    document.getElementById('formWarga').addEventListener('submit', function(e) {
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
        @if(session('errors'))
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                html: '<ul style="text-align: left; padding-left: 20px;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#667eea'
            });
        @endif
    @endif
</script>
@endpush
