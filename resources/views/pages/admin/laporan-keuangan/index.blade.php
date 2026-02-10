{{-- resources/views/pages/admin/laporan-keuangan/index.blade.php --}}
@extends('layouts.admin.main')
@section('title', 'Laporan Keuangan')

@section('content')

<!-- FLATPICKR CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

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
       ✅ ACTION BAR (TOMBOL + FILTER DALAM 1 BARIS)
    ===================== */
    .action-bar {
        background: white;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    /* ✅ CONTAINER TOMBOL KIRI */
    .action-buttons-inline {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn-action {
        padding: 11px 20px;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 14px;
        white-space: nowrap;
    }

    .btn-pengeluaran {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .btn-pengeluaran:hover {
        background: linear-gradient(135deg, #5568d3, #63408d);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-pdf {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
    }

    .btn-pdf:hover {
        background: linear-gradient(135deg, #c82333, #bd2130);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        color: white;
    }

    .btn-csv {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
    }

    .btn-csv:hover {
        background: linear-gradient(135deg, #20c997, #17a2b8);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        color: white;
    }

    /* ✅ FILTER PERIODE DI KANAN */
    .filter-periode-inline {
        position: relative;
        min-width: 220px;
        max-width: 280px;
    }

    .filter-periode-inline input {
        width: 100%;
        padding: 11px 42px 11px 16px;
        border: 2px solid #e9ecef;
        border-radius: 25px;
        font-size: 14px;
        background: white;
        color: #2c3e50;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .filter-periode-inline input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .filter-periode-inline input:hover {
        border-color: #667eea;
    }

    .filter-periode-inline i {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        pointer-events: none;
        font-size: 16px;
    }

    /* =====================
       FLATPICKR CUSTOM STYLING
    ===================== */
    .flatpickr-calendar {
        border-radius: 12px !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2) !important;
        border: none !important;
    }

    .flatpickr-months {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        border-radius: 12px 12px 0 0 !important;
    }

    .flatpickr-current-month .flatpickr-monthDropdown-months,
    .flatpickr-current-month .numInputWrapper {
        color: white !important;
        font-weight: 700 !important;
    }

    .flatpickr-current-month .flatpickr-monthDropdown-months {
        background: rgba(255, 255, 255, 0.2) !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
    }

    .flatpickr-prev-month svg,
    .flatpickr-next-month svg {
        fill: white !important;
    }

    .flatpickr-day.selected,
    .flatpickr-day.startRange,
    .flatpickr-day.endRange {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        border-color: #667eea !important;
    }

    .flatpickr-day:hover {
        background: rgba(102, 126, 234, 0.1) !important;
        border-color: #667eea !important;
    }

    /* =====================
       INFO BOX
    ===================== */
    .info-box {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
        border-left: 4px solid #667eea;
    }

    .info-box strong {
        color: #667eea;
        font-weight: 700;
    }

    /* =====================
       TABLE - BORDER SUPER JELAS
    ===================== */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        border: 2px solid #dee2e6;
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        text-align: center;
        padding: 16px 12px;
        font-size: 13px;
        text-transform: uppercase;
        border: 2px solid #5568d3;
        vertical-align: middle;
        letter-spacing: 0.5px;
    }

    .modern-table thead th:nth-child(1) { width: 120px; }
    .modern-table thead th:nth-child(2) { width: 30%; }
    .modern-table thead th:nth-child(3) { width: 18%; }
    .modern-table thead th:nth-child(4) { width: 27%; }
    .modern-table thead th:nth-child(5) { width: 15%; }

    .modern-table tbody tr {
        transition: all 0.2s ease;
        border: 2px solid #dee2e6;
    }

    .modern-table tbody tr:hover {
        background: linear-gradient(to right, #f0f3ff, #ffffff);
        box-shadow: 0 3px 10px rgba(102, 126, 234, 0.2);
        transform: translateY(-1px);
    }

    .modern-table tbody td {
        padding: 16px 12px;
        vertical-align: top;
        font-size: 14px;
        border: 2px solid #dee2e6;
    }

    .modern-table tbody tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    .modern-table tbody td:nth-child(1) {
        text-align: center;
        background: #e9ecef;
        font-weight: 600;
    }

    .modern-table tbody td:nth-child(3),
    .modern-table tbody td:nth-child(5) {
        text-align: right;
    }

    .text-end {
        text-align: right;
    }

    .text-success {
        color: #155724 !important;
        font-weight: 700;
    }

    .text-danger {
        color: #721c24 !important;
        font-weight: 700;
    }

    .modern-table tfoot {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .modern-table tfoot th {
        padding: 20px 12px;
        border: 2px solid #5568d3;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 64px;
        color: #e9ecef;
        margin-bottom: 16px;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .modern-table tbody td span[style*="color: #999"] {
        display: block;
        text-align: center !important;
        font-size: 32px !important;
        font-weight: 400 !important;
        color: #6c757d !important;
        line-height: 1 !important;
    }

    /* =====================
       MODAL STYLING
    ===================== */
    .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 16px 16px 0 0;
        border-bottom: none;
        padding: 20px 24px;
    }

    .modal-title {
        font-weight: 700;
        font-size: 18px;
    }

    .modal-body {
        padding: 24px;
        max-height: 70vh;
        overflow-y: auto;
    }

    .form-group label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        border: 2px solid #ecf0f1;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .table-pengeluaran {
        width: 100%;
        margin-top: 10px;
    }

    .table-pengeluaran thead th {
        background: #f8f9fa;
        padding: 10px;
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 700;
        color: #2c3e50;
    }

    .table-pengeluaran tbody td {
        padding: 10px;
        font-size: 13px;
        border-bottom: 1px solid #ecf0f1;
    }

    .btn-edit-mini, .btn-delete-mini {
        padding: 6px 12px;
        border-radius: 6px;
        border: none;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-edit-mini {
        background: linear-gradient(135deg, #ffc107, #ffb300);
        color: #212529;
    }

    .btn-edit-mini:hover {
        background: linear-gradient(135deg, #ffb300, #ffa000);
        transform: translateY(-1px);
    }

    .btn-delete-mini {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
    }

    .btn-delete-mini:hover {
        background: linear-gradient(135deg, #c82333, #bd2130);
        transform: translateY(-1px);
    }

    .alert {
        border-radius: 12px;
        border: none;
        padding: 16px 20px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        color: #155724;
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 992px) {
        .action-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .action-buttons-inline {
            width: 100%;
            justify-content: center;
        }

        .filter-periode-inline {
            max-width: 100%;
            width: 100%;
        }
    }
    /* =====================
       ✅ LOADING OVERLAY
    ===================== */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        animation: fadeIn 0.3s ease;
    }

    .spinner {
        text-align: center;
        color: white;
    }

    .spinner i {
        font-size: 64px;
        margin-bottom: 20px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .spinner h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .spinner p {
        font-size: 14px;
        opacity: 0.9;
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 768px) {
        .action-buttons-inline {
            flex-direction: column;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }

        .modern-table {
            font-size: 12px;
        }
        
        .modern-table thead th,
        .modern-table tbody td {
            padding: 10px 8px;
        }
    }
</style>

<!-- ✅ LOADING OVERLAY -->
<div id="loadingOverlay" class="loading-overlay" style="display: none;">
    <div class="spinner">
        <i class="fas fa-circle-notch"></i>
        <h3>Memuat Data...</h3>
        <p>Mohon tunggu sebentar</p>
    </div>
</div>

<div class="main-content">

    <section class="section">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-file-invoice-dollar"></i>
                Laporan Keuangan
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <span>Laporan Keuangan</span>
            </div>
        </div>

        <!-- ✅ ACTION BAR: 3 TOMBOL (KIRI) + FILTER PERIODE (KANAN) -->
        <div class="action-bar">
            <!-- Tombol Aksi -->
            <div class="action-buttons-inline">
                <button class="btn-action btn-pengeluaran" data-toggle="modal" data-target="#modalPengeluaran">
                    <i class="fas fa-money-bill-alt"></i> Kelola Pengeluaran
                </button>
                <a href="{{ route('admin.laporan-keuangan.export-pdf', ['periode' => $periode]) }}" 
                   class="btn-action btn-pdf" target="_blank">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
                <a href="{{ route('admin.laporan-keuangan.export-csv', ['periode' => $periode]) }}" 
                   class="btn-action btn-csv">
                    <i class="fas fa-file-csv"></i> Export CSV
                </a>
            </div>

            <!-- Filter Periode -->
            <div class="filter-periode-inline">
                <input type="text" 
                       id="periodeInput"
                       placeholder="Pilih Bulan & Tahun"
                       readonly>
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <div style="text-align: center;">
                <i class="fas fa-calendar-check" style="font-size: 20px; margin-right: 8px;"></i>
                <strong>Periode Laporan:</strong> 
                <span style="font-size: 18px; color: #667eea;">
                    {{ \Carbon\Carbon::parse($periode.'-01')->locale('id')->translatedFormat('F Y') }}
                </span>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="100">Tanggal</th>
                            <th>Pemasukan</th>
                            <th>Pengeluaran</th>
                            <th>Keterangan</th>
                            <th width="150">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $item)
                            <tr>
                                <td style="text-align: center;">
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
                                        <i class="fas fa-calendar" style="color: #667eea;"></i>
                                        @if($item['tipe'] == 'pemasukan')
                                            <span style="font-weight: 600; color: #28a745;">
                                                {{ \Carbon\Carbon::parse($item['tanggal'])->locale('id')->translatedFormat('F Y') }}
                                            </span>
                                            <small style="font-size: 11px; color: #6c757d;">Pemasukan Bulan</small>
                                        @else
                                            <span style="font-weight: 600;">{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if(!empty($item['pemasukan']))
                                        <div style="padding: 12px; background: linear-gradient(135deg, #f0f8ff, #e6f7ff); border-radius: 10px; border-left: 4px solid #667eea;">
                                            @foreach($item['pemasukan'] as $index => $bayar)
                                                <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 8px 0; {{ $index > 0 ? 'border-top: 1px dashed #d0e7f9; padding-top: 12px; margin-top: 8px;' : '' }}">
                                                    <div style="flex: 1;">
                                                        <strong style="color: #667eea; font-size: 14px;">{{ $bayar['rt_name'] }}</strong>
                                                        <div style="color: #6c757d; font-size: 12px; margin-top: 4px; line-height: 1.6;">
                                                            <i class="fas fa-check-circle" style="color: #28a745;"></i> <strong style="color: #28a745;">{{ $bayar['jumlah_warga_lunas'] }} lunas</strong>
                                                            @if($bayar['jumlah_warga_belum_lunas'] > 0)
                                                                <br><i class="fas fa-times-circle" style="color: #dc3545;"></i> <strong style="color: #dc3545;">{{ $bayar['jumlah_warga_belum_lunas'] }} belum</strong>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div style="text-align: right;">
                                                        <div style="font-size: 14px; color: #28a745; font-weight: 600;">
                                                            Rp {{ number_format($bayar['total'], 0, ',', '.') }}
                                                        </div>
                                                        @if($bayar['jumlah_warga_belum_lunas'] > 0)
                                                            <div style="font-size: 11px; color: #dc3545; border-top: 1px solid #e9ecef; padding-top: 4px; margin-top: 4px;">
                                                                <i class="fas fa-minus-circle" style="font-size: 9px;"></i> Rp {{ number_format($bayar['iuran_belum_bayar'], 0, ',', '.') }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div style="margin-top: 12px; padding: 12px; background: linear-gradient(135deg, #d4edda, #c3e6cb); border-radius: 10px; text-align: right;">
                                            <strong style="color: #155724; font-size: 16px;">
                                                <i class="fas fa-coins"></i> Total Pemasukan: Rp {{ number_format($item['total_pemasukan'], 0, ',', '.') }}
                                            </strong>
                                        </div>
                                    @else
                                        <span style="color: #999;">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if(!empty($item['pengeluaran']))
                                        @foreach($item['pengeluaran'] as $keluar)
                                            <div style="margin-bottom: 6px; padding: 8px 12px; background: #fff5f5; border-radius: 8px; border-left: 3px solid #dc3545;">
                                                <strong style="color: #dc3545; font-size: 15px;">
                                                    Rp {{ number_format($keluar['jumlah'], 0, ',', '.') }}
                                                </strong>
                                            </div>
                                        @endforeach
                                        @if(count($item['pengeluaran']) > 1)
                                        <div style="border-top: 2px solid #dc3545; padding-top: 8px; margin-top: 8px;">
                                            <strong style="color: #dc3545; font-size: 15px;">
                                                Total: Rp {{ number_format($item['total_pengeluaran'], 0, ',', '.') }}
                                            </strong>
                                        </div>
                                        @endif
                                    @else
                                        <span style="color: #999;">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($item['pengeluaran']))
                                        @foreach($item['pengeluaran'] as $keluar)
                                            <div style="margin-bottom: 8px; padding: 10px; background: #f8f9fa; border-radius: 8px; border-left: 3px solid #667eea;">
                                                <strong style="color: #2c3e50;">{{ $keluar['keterangan'] }}</strong>
                                                @if($keluar['catatan'])
                                                    <br><small style="color: #6c757d; font-style: italic; margin-top: 4px; display: block;">
                                                        <i class="fas fa-sticky-note"></i> {{ $keluar['catatan'] }}
                                                    </small>
                                                @endif
                                            </div>
                                        @endforeach
                                    @elseif($item['tipe'] == 'pemasukan')
                                        <div style="padding: 10px; background: #e7f9ef; border-radius: 8px; border-left: 3px solid #28a745;">
                                            <strong style="color: #28a745;">
                                                <i class="fas fa-water"></i> Pembayaran Iuran Air Bersih
                                            </strong>
                                            <div style="font-size: 12px; color: #6c757d; margin-top: 4px;">
                                                Periode: {{ \Carbon\Carbon::parse($periode.'-01')->locale('id')->translatedFormat('F Y') }}
                                            </div>
                                        </div>
                                    @else
                                        <span style="color: #999;">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div style="padding: 12px; background: {{ $item['saldo'] < 0 ? 'linear-gradient(135deg, #f8d7da, #f5c6cb)' : 'linear-gradient(135deg, #d4edda, #c3e6cb)' }}; border-radius: 10px;">
                                        <strong class="{{ $item['saldo'] < 0 ? 'text-danger' : 'text-success' }}" style="font-size: 17px;">
                                            <i class="fas fa-wallet"></i><br>
                                            Rp {{ number_format($item['saldo'], 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h5 style="color: #6c757d;">Tidak Ada Transaksi</h5>
                                        <p>Belum ada data transaksi untuk periode ini</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(!empty($laporan))
                    <tfoot style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <tr>
                            <th colspan="5" style="padding: 20px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                                    <div style="text-align: left; flex: 1; min-width: 150px;">
                                        <div style="font-size: 11px; opacity: 0.9; margin-bottom: 4px;">
                                            <i class="fas fa-arrow-down"></i> TOTAL PEMASUKAN
                                        </div>
                                        <div style="font-size: 17px; font-weight: 700;">
                                            Rp {{ number_format($totalPemasukanBulan, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    
                                    <div style="text-align: center; flex: 1; min-width: 150px;">
                                        <div style="font-size: 11px; opacity: 0.9; margin-bottom: 4px;">
                                            <i class="fas fa-arrow-up"></i> TOTAL PENGELUARAN
                                        </div>
                                        <div style="font-size: 17px; font-weight: 700;">
                                            Rp {{ number_format($totalPengeluaranBulan, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    
                                    <div style="text-align: center; flex: 1; min-width: 150px; padding: 10px 15px; background: rgba(220, 53, 69, 0.25); border-radius: 10px; border: 1px solid rgba(255,255,255,0.3);">
                                        <div style="font-size: 10px; opacity: 0.9; margin-bottom: 4px;">
                                            <i class="fas fa-exclamation-triangle"></i> BELUM LUNAS
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700;">
                                            {{ $totalWargaBelumLunasSemuaRT }} orang
                                        </div>
                                        <div style="font-size: 12px; margin-top: 3px; opacity: 0.95;">
                                            Rp {{ number_format($totalIuranBelumBayar, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    
                                    <div style="text-align: right; flex: 1; min-width: 180px; padding: 10px 15px; background: rgba(255,255,255,0.2); border-radius: 10px;">
                                        <div style="font-size: 12px; opacity: 0.9; margin-bottom: 4px;">
                                            <i class="fas fa-wallet"></i> SISA KAS BULAN INI
                                        </div>
                                        <div style="font-size: 20px; font-weight: 700;">
                                            Rp {{ number_format($sisaKas, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Modal Kelola Pengeluaran -->
<div class="modal fade" id="modalPengeluaran" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-money-bill-alt"></i> 
                    Kelola Pengeluaran - {{ \Carbon\Carbon::parse($periode.'-01')->locale('id')->translatedFormat('F Y') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 1;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form Tambah Pengeluaran -->
                <div style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                    <h6 style="font-weight: 700; color: #2c3e50; margin-bottom: 16px;">
                        <i class="fas fa-plus-circle"></i> Tambah Pengeluaran Baru
                    </h6>
                    <form id="formTambahPengeluaran" action="{{ route('admin.pengeluaran.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="periode" value="{{ $periode }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Jumlah (Rp)</label>
                                    <input type="number" name="jumlah" class="form-control" placeholder="50000" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Pembelian Material" required>
                        </div>
                        <div class="form-group">
                            <label>Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-save"></i> Simpan Pengeluaran
                        </button>
                    </form>
                </div>

                <!-- List Pengeluaran -->
                <h6 style="font-weight: 700; color: #2c3e50; margin-bottom: 12px;">
                    <i class="fas fa-list"></i> Daftar Pengeluaran Periode Ini
                </h6>
                
                @if($pengeluaranList->isNotEmpty())
                <div class="table-responsive">
                    <table class="table-pengeluaran">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th width="100">Tanggal</th>
                                <th>Keterangan</th>
                                <th width="120">Jumlah</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengeluaranList as $index => $item)
                            <tr>
                                <td style="text-align: center; font-weight: 600;">{{ $index + 1 }}</td>
                                <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    <strong>{{ $item->keterangan }}</strong>
                                    @if($item->catatan)
                                    <br><small style="color: #6c757d; font-style: italic;">{{ $item->catatan }}</small>
                                    @endif
                                </td>
                                <td style="text-align: right; font-weight: 700; color: #dc3545;">
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </td>
                                <td style="text-align: center;">
                                    <button class="btn-edit-mini" data-toggle="modal" data-target="#modalEdit{{ $item->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn-delete-mini" onclick="deletePengeluaran({{ $item->id }}, '{{ $item->keterangan }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fas fa-edit"></i> Edit Pengeluaran
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 1;">
                                                <span>&times;</span>
                                            </button>
                                        </div>
                                        <form id="formEdit{{ $item->id }}" action="{{ route('admin.pengeluaran.update', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="periode" value="{{ $item->periode }}">
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Tanggal</label>
                                                    <input type="date" name="tanggal" class="form-control" value="{{ $item->tanggal->format('Y-m-d') }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Keterangan</label>
                                                    <input type="text" name="keterangan" class="form-control" value="{{ $item->keterangan }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Jumlah (Rp)</label>
                                                    <input type="number" name="jumlah" class="form-control" value="{{ $item->jumlah }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Catatan</label>
                                                    <textarea name="catatan" class="form-control" rows="3">{{ $item->catatan }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save"></i> Update
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #f8f9fa;">
                            <tr>
                                <th colspan="3" style="text-align: right; padding: 12px;">TOTAL:</th>
                                <th style="text-align: right; padding: 12px; color: #dc3545; font-size: 15px;">
                                    Rp {{ number_format($pengeluaranList->sum('jumlah'), 0, ',', '.') }}
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @else
                <div style="text-align: center; padding: 40px; color: #6c757d;">
                    <i class="fas fa-inbox" style="font-size: 48px; color: #e9ecef; margin-bottom: 12px;"></i>
                    <p style="margin: 0;">Belum ada pengeluaran untuk periode ini</p>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- FLATPICKR JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// =============================================
// ✅ LOADING FUNCTIONS
// =============================================
function showLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.style.display = 'flex';
    }
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

// ✅ FLATPICKR AUTO-SUBMIT + LOADING
document.addEventListener('DOMContentLoaded', function() {

    flatpickr("#periodeInput", {
        plugins: [
            new monthSelectPlugin({
                shorthand: false,
                dateFormat: "Y-m",
                altFormat: "F Y"
            })
        ],
        locale: "id",
        dateFormat: "Y-m",
        defaultDate: "{{ $periode }}",
        minDate: "2020-01",
        maxDate: "2030-12",
        disableMobile: true,
            onChange: function(selectedDates, dateStr, instance) {
            showLoading(); // ✅ Tampilkan loading
            const url = new URL(window.location.href);
            url.searchParams.set('periode', dateStr);
            window.location.href = url.toString();
        },

        onReady: function(selectedDates, dateStr, instance) {
            const date = new Date(dateStr + '-01');
            const options = { year: 'numeric', month: 'long' };
            instance.input.value = date.toLocaleDateString('id-ID', options);
        }
    });
});

// ✅ Alert Success
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
@endif

// ✅ Alert Error
@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        showConfirmButton: true
    });
@endif

// ✅ Tambah Pengeluaran
document.getElementById('formTambahPengeluaran').addEventListener('submit', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Simpan Pengeluaran?',
        text: "Data pengeluaran akan ditambahkan",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-check"></i> Ya, Simpan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});

// ✅ Edit Pengeluaran
@foreach($pengeluaranList as $item)
document.getElementById('formEdit{{ $item->id }}').addEventListener('submit', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Update Pengeluaran?',
        text: "Perubahan akan disimpan",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-save"></i> Ya, Update!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
@endforeach

// ✅ Delete Pengeluaran
function deletePengeluaran(id, keterangan) {
    Swal.fire({
        title: 'Hapus Pengeluaran?',
        html: `<p>Yakin ingin menghapus pengeluaran</p><strong>${keterangan}</strong>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.pengeluaran.destroy", ":id") }}'.replace(':id', id);
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            form.appendChild(csrfInput);
            form.appendChild(methodInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush
@endsection
