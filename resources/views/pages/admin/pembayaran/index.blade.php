{{-- resources/views/pages/admin/pembayaran/index.blade.php --}}
@extends('layouts.admin.main')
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
       ✅ ACTION BAR (SEARCH + FILTER)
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

    .search-box {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 400px;
    }

    .search-box input {
        width: 100%;
        padding: 11px 16px 11px 42px;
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
       TAB NAVIGATION
    ===================== */
    .tab-navigation {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .tab-navigation-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .nav-tabs {
        border: none;
        gap: 8px;
        flex-wrap: wrap;
        display: flex;
        margin: 0;
    }

    .nav-tabs .nav-link {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 14px 24px;
        color: #6c757d;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        cursor: pointer;
    }

    .nav-tabs .nav-link:hover {
        border-color: #a78bfa;
        color: #7c3aed;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.2);
    }

    .nav-tabs .nav-link.active {
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
        border-color: #7c3aed;
        color: white;
        box-shadow: 0 4px 12px rgba(167, 139, 250, 0.4);
    }

    .rt-badge {
        background: rgba(255, 255, 255, 0.25);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .nav-tabs .nav-link:not(.active) .rt-badge {
        background: #f8f9fa;
        color: #6c757d;
    }

    .total-pembayaran-tab {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
        transition: all 0.3s ease;
    }

    .total-pembayaran-tab:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(40, 167, 69, 0.4);
    }

    .total-pembayaran-tab i {
        font-size: 24px;
        opacity: 0.9;
    }

    .total-pembayaran-content h6 {
        font-size: 10px;
        margin: 0 0 3px 0;
        text-transform: uppercase;
        font-weight: 600;
        opacity: 0.9;
        letter-spacing: 0.5px;
    }

    .total-pembayaran-content .value {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        line-height: 1;
        transition: opacity 0.3s ease;
    }

    /* =====================
       TAB CONTENT
    ===================== */
    .tab-pane {
        display: none;
    }

    .tab-pane.show.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =====================
       ACTION BUTTONS INLINE
    ===================== */
    .action-buttons-inline {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        align-items: center;
    }

    .btn-laporan,
    .btn-peringatan {
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-laporan {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
    }

    .btn-laporan:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        color: white;
    }

    .btn-peringatan {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
    }

    .btn-peringatan:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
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
        padding: 16px 20px;
        border-bottom: 2px solid #dee2e6;
    }

    .table-card-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* =====================
       ✅ MODERN TABLE - GARIS LEBIH JELAS
    ===================== */
    .modern-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        text-align: center;
        padding: 14px 10px;
        font-size: 13px;
        text-transform: uppercase;
        border: 2px solid #5568d3;
        vertical-align: middle;
    }

    .modern-table thead th:first-child {
        border-left: 2px solid #5568d3;
    }

    .modern-table thead th:last-child {
        border-right: 2px solid #5568d3;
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
       ✅ TABLE BODY - GARIS LEBIH JELAS
    ===================== */
    .modern-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 2px solid #e9ecef;
    }

    .modern-table tbody tr:hover {
        background: linear-gradient(to right, #f8f9ff, #ffffff);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }

    .modern-table tbody tr:last-child {
        border-bottom: none;
    }

    .modern-table tbody td {
        padding: 12px 10px;
        vertical-align: middle;
        font-size: 14px;
        border-left: 2px solid #e9ecef;
        border-right: 2px solid #e9ecef;
    }

    .modern-table tbody td:first-child {
        border-left: 2px solid #dee2e6;
    }

    .modern-table tbody td:last-child {
        border-right: 2px solid #dee2e6;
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
        padding: 18px 20px;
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
        padding: 50px 20px;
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
       MODAL RIWAYAT
    ===================== */
    .modal-riwayat {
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

    .modal-riwayat.show {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content-riwayat {
        background: white;
        border-radius: 16px;
        max-width: 900px;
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

    .modal-header-riwayat {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header-riwayat h4 {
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
    }

    .close-modal:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .modal-body-riwayat {
        padding: 24px;
        max-height: calc(90vh - 80px);
        overflow-y: auto;
    }

    /* =====================
       FLATPICKR CUSTOM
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

    .flatpickr-day.selected {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        border-color: #667eea !important;
    }

    .flatpickr-day:hover {
        background: rgba(102, 126, 234, 0.1) !important;
        border-color: #667eea !important;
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
    @media (max-width: 1200px) {

        .cell-warga span {
            font-size: 13px;
        }
        
        .cell-keterangan .keterangan-text {
            font-size: 12px;
        }

        .tab-navigation-wrapper {
            flex-direction: column;
            align-items: stretch;
        }

        .total-pembayaran-tab {
            width: 100%;
            justify-content: center;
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
        .page-header h1 {
            font-size: 22px;
        }

        .action-bar {
            flex-direction: column;
            align-items: stretch;
            padding: 14px 16px;
        }

        .search-box,
        .filter-periode-inline {
            max-width: 100%;
        }

        .action-buttons-inline {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-laporan,
        .btn-peringatan {
            width: 100%;
            justify-content: center;
        }

        .nav-tabs {
            flex-direction: column;
        }

        .nav-tabs .nav-link {
            width: 100%;
            justify-content: center;
        }

        .total-pembayaran-tab {
            width: 100%;
            justify-content: center;
        }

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
                <i class="fas fa-money-bill-wave"></i>
                Data Pembayaran Warga
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <span>Pembayaran</span>
            </div>
        </div>

        <!-- ✅ ACTION BAR: SEARCH (KIRI) + FILTER (KANAN) -->
        <div class="action-bar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" 
                       id="searchInput" 
                       placeholder="Cari nama warga atau status..."
                       value="{{ request('search') }}">
            </div>

            <div class="filter-periode-inline">
                <input type="text" 
                       id="periodeInput"
                       placeholder="Pilih Bulan & Tahun"
                       readonly>
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>

        <!-- Tab Navigation with Total Pembayaran -->
        <div class="tab-navigation">
            <div class="tab-navigation-wrapper">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" onclick="showTab('rt1', this)" type="button">
                            <i class="fas fa-home"></i>
                            RT 01
                            <span class="rt-badge">{{ $rt1Count }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" onclick="showTab('rt2', this)" type="button">
                            <i class="fas fa-home"></i>
                            RT 02
                            <span class="rt-badge">{{ $rt2Count }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" onclick="showTab('rt3', this)" type="button">
                            <i class="fas fa-home"></i>
                            RT 03
                            <span class="rt-badge">{{ $rt3Count }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" onclick="showTab('semua', this)" type="button">
                            <i class="fas fa-list"></i>
                            Semua RT
                            <span class="rt-badge">{{ $semuaCount }}</span>
                        </button>
                    </li>
                </ul>

                <!-- Total Pembayaran di samping Tab - Dynamic -->
                <div class="total-pembayaran-tab">
                    <i class="fas fa-money-bill-wave"></i>
                    <div class="total-pembayaran-content">
                        <h6>Total Pembayaran</h6>
                        <div class="value" id="totalPembayaranValue">Rp {{ number_format($rt1Total, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- RT 01 -->
            <div class="tab-pane fade show active" id="rt1" role="tabpanel">
                <div class="action-buttons-inline">
                    <a href="{{ route('admin.pembayaran.laporan', ['rt' => 1, 'periode' => $selectedPeriode]) }}" class="btn-laporan" target="_blank">
                        <i class="fas fa-file-pdf"></i> Laporan RT 01
                    </a>
                    <a href="#" class="btn-peringatan" onclick="openSuratPeringatanModal(1, '{{ $selectedPeriode }}')">
                        <i class="fas fa-exclamation-triangle"></i> Surat Peringatan RT 01
                    </a>
                </div>
                @include('pages.admin.pembayaran.partials.table', ['data' => $rt1Data, 'rt' => 'RT 01'])
            </div>

            <!-- RT 02 -->
            <div class="tab-pane fade" id="rt2" role="tabpanel">
                <div class="action-buttons-inline">
                    <a href="{{ route('admin.pembayaran.laporan', ['rt' => 2, 'periode' => $selectedPeriode]) }}" class="btn-laporan" target="_blank">
                        <i class="fas fa-file-pdf"></i> Laporan RT 02
                    </a>
                    <a href="#" class="btn-peringatan" onclick="openSuratPeringatanModal(2, '{{ $selectedPeriode }}')">
                        <i class="fas fa-exclamation-triangle"></i> Surat Peringatan RT 02
                    </a>
                </div>
                @include('pages.admin.pembayaran.partials.table', ['data' => $rt2Data, 'rt' => 'RT 02'])
            </div>

            <!-- RT 03 -->
            <div class="tab-pane fade" id="rt3" role="tabpanel">
                <div class="action-buttons-inline">
                    <a href="{{ route('admin.pembayaran.laporan', ['rt' => 3, 'periode' => $selectedPeriode]) }}" class="btn-laporan" target="_blank">
                        <i class="fas fa-file-pdf"></i> Laporan RT 03
                    </a>
                    <a href="#" class="btn-peringatan" onclick="openSuratPeringatanModal(3, '{{ $selectedPeriode }}')">
                        <i class="fas fa-exclamation-triangle"></i> Surat Peringatan RT 03
                    </a>
                </div>
                @include('pages.admin.pembayaran.partials.table', ['data' => $rt3Data, 'rt' => 'RT 03'])
            </div>

            <!-- Semua RT -->
            <div class="tab-pane fade" id="semua" role="tabpanel">
                <div class="action-buttons-inline">
                    <a href="{{ route('admin.pembayaran.laporan', ['periode' => $selectedPeriode]) }}" class="btn-laporan" target="_blank">
                        <i class="fas fa-file-pdf"></i> Laporan Semua RT
                    </a>
                    <a href="#" class="btn-peringatan" onclick="openSuratPeringatanModal(null, '{{ $selectedPeriode }}')">
                        <i class="fas fa-exclamation-triangle"></i> Surat Peringatan Semua RT
                    </a>
                </div>
                @include('pages.admin.pembayaran.partials.table', ['data' => $semuaData, 'rt' => 'Semua RT'])
            </div>
        </div>
    </section>
</div>

<!-- Modal Surat Peringatan -->
<div class="modal fade" id="modalSuratPeringatan" tabindex="-1" aria-labelledby="modalSuratPeringatanLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header" style="background:linear-gradient(135deg,#dc3545,#c82333);color:white;">
            <h4 class="modal-title" id="modalSuratPeringatanLabel">
                <i class="fas fa-exclamation-triangle"></i> Daftar Surat Peringatan <span id="rtModalSurat"></span>
            </h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" style="background:#fff;"></button>
        </div>
        <div class="modal-body" id="modalSuratPeringatanBody">
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-2x"></i><br>
                Memuat daftar surat ...
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <i class="fas fa-arrow-left"></i> Tutup
            </button>
        </div>
    </div>
  </div>
</div>

<!-- Modal Riwayat Pembayaran -->
<div id="riwayatModal" class="modal-riwayat">
    <div class="modal-content-riwayat">
        <div class="modal-header-riwayat">
            <h4>
                <i class="fas fa-history"></i>
                Riwayat Pembayaran - <span id="namaWarga"></span>
            </h4>
            <button class="close-modal" onclick="closeRiwayatModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body-riwayat" id="riwayatContent">
            <div class="loading-spinner" style="text-align: center; padding: 40px; color: #6c757d;">
                <i class="fas fa-spinner fa-spin" style="font-size: 48px; margin-bottom: 16px;"></i>
                <p>Memuat data...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- FLATPICKR JS LIBRARY -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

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
            defaultDate: "{{ $selectedPeriode }}",
            minDate: "2020-01",
            maxDate: "2030-12",
            disableMobile: true,
                  onChange: function(selectedDates, dateStr, instance) {
            // ✅ Tampilkan loading
            showLoading();
            
            // AUTO-SUBMIT saat periode dipilih
            const url = new URL(window.location.href);
            url.searchParams.set('periode', dateStr);
            
            // Maintain search query
            const searchValue = document.getElementById('searchInput').value;
            if (searchValue) {
                url.searchParams.set('search', searchValue);
            }
            
            window.location.href = url.toString();
        },
            onReady: function(selectedDates, dateStr, instance) {
                // ✅ FORMAT INDONESIA
                const date = new Date(dateStr + '-01');
                const options = { year: 'numeric', month: 'long' };
                instance.input.value = date.toLocaleDateString('id-ID', options);
            }
        });
    });

    // Tab switching function with dynamic total
    function showTab(tabId, button) {
        document.querySelectorAll('.nav-link').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show', 'active'));
        
        button.classList.add('active');
        document.getElementById(tabId).classList.add('show', 'active');
        
        // Update total pembayaran berdasarkan tab aktif
        updateTotalPembayaran(tabId);
    }

    // Function untuk update total pembayaran
    function updateTotalPembayaran(tabId) {
        const totalElement = document.getElementById('totalPembayaranValue');
        
        const totals = {
            'rt1': 'Rp {{ number_format($rt1Total, 0, ',', '.') }}',
            'rt2': 'Rp {{ number_format($rt2Total, 0, ',', '.') }}',
            'rt3': 'Rp {{ number_format($rt3Total, 0, ',', '.') }}',
            'semua': 'Rp {{ number_format($semuaTotal, 0, ',', '.') }}'
        };
        
        if (totalElement && totals[tabId]) {
            // Animasi fade
            totalElement.style.opacity = '0';
            setTimeout(() => {
                totalElement.textContent = totals[tabId];
                totalElement.style.opacity = '1';
            }, 150);
        }
    }

    // Live Search dengan maintain periode
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const url = new URL(window.location.href);
                url.searchParams.set('search', this.value);
                url.searchParams.set('periode', '{{ $selectedPeriode }}');
                window.location.href = url.toString();
            }, 500);
        });
    }

    // Open Surat Peringatan Modal
    function openSuratPeringatanModal(rt, periode) {
        let url = "{{ route('admin.pembayaran.peringatan-links') }}";
        
        let params = [];
        if (rt !== undefined && rt !== null) {
            params.push("rt=" + rt);
        }
        if (periode) {
            params.push("periode=" + periode);
        }
        
        if (params.length > 0) {
            url += "?" + params.join("&");
        }
        
        console.log('🔍 Loading URL:', url);
        
        $('#modalSuratPeringatan').modal('show');
        
        let rtLabel = rt ? 'RT ' + rt.toString().padStart(2, '0') : 'Semua RT';
        $('#rtModalSurat').text(rtLabel);
        
        $('#modalSuratPeringatanBody').html(
            '<div class="text-center py-5">' +
            '<i class="fas fa-spinner fa-spin fa-3x text-primary mb-3"></i><br>' +
            '<p class="text-muted">Memuat daftar surat peringatan...</p>' +
            '</div>'
        );
        
        $.ajax({
            url: url,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            success: function(response) {
                console.log('✅ Response received successfully');
                $('#modalSuratPeringatanBody').html(response);
            },
            error: function(xhr, status, error) {
                console.error('❌ AJAX Error:', error);
                
                let errorMessage = 'Gagal memuat data surat peringatan.';
                
                if (xhr.status === 404) {
                    errorMessage = 'Halaman tidak ditemukan (404).';
                } else if (xhr.status === 500) {
                    errorMessage = 'Server error (500).';
                }
                
                $('#modalSuratPeringatanBody').html(
                    '<div class="alert alert-danger m-3">' +
                    '<i class="fas fa-exclamation-circle"></i> ' +
                    '<strong>Error:</strong> ' + errorMessage +
                    '</div>'
                );
            }
        });
    }

    // Close modal functions
    function closeSuratPeringatanModal() {
        $('#modalSuratPeringatan').modal('hide');
    }

    // Show Riwayat Modal
    function showRiwayat(wargaId, namaWarga) {
        document.getElementById('namaWarga').textContent = namaWarga;
        document.getElementById('riwayatModal').classList.add('show');
        document.body.style.overflow = 'hidden';
        
        fetch(`/admin/pembayaran/riwayat/${wargaId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayRiwayat(data);
                } else {
                    document.getElementById('riwayatContent').innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h5>Gagal Memuat Data</h5>
                            <p>${data.message || 'Terjadi kesalahan'}</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                document.getElementById('riwayatContent').innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h5>Gagal Memuat Data</h5>
                        <p>Terjadi kesalahan saat memuat riwayat</p>
                    </div>
                `;
            });
    }

 // ✅ Display Riwayat - PERIODE + TANGGAL BAHASA INDONESIA (DIPERBAIKI)
function displayRiwayat(data) {
    // ✅ FORMAT TANGGAL TERDAFTAR KE BAHASA INDONESIA
    const terdaftarDate = new Date(data.statistik.terdaftar_sejak);
    const terdaftarFormatted = terdaftarDate.toLocaleDateString('id-ID', { 
        day: '2-digit', 
        month: 'long', 
        year: 'numeric' 
    });

    let html = `
        <div style="background: #f8f9fa; padding: 16px; border-radius: 12px; margin-bottom: 20px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                <div><i class="fas fa-user"></i> ${data.warga.nama_lengkap}</div>
                <div><i class="fas fa-id-card"></i> ${data.warga.nomor_pendaftaran}</div>
                <div><i class="fas fa-map-marker-alt"></i> ${data.warga.alamat}</div>
                <div><i class="fas fa-calendar-check"></i> Terdaftar: ${terdaftarFormatted}</div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
            <div style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: 2px solid #28a745; border-radius: 12px; padding: 16px; text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #28a745;">Rp ${parseInt(data.statistik.total_pembayaran).toLocaleString('id-ID')}</div>
                <div style="font-size: 12px; color: #6c757d; margin-top: 4px;">Total Lunas (${data.statistik.bulan_lunas} bulan)</div>
            </div>
            <div style="background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); border: 2px solid #dc3545; border-radius: 12px; padding: 16px; text-align: center;">
                <div style="font-size: 24px; font-weight: bold; color: #dc3545;">Rp ${parseInt(data.statistik.total_tunggakan).toLocaleString('id-ID')}</div>
                <div style="font-size: 12px; color: #6c757d; margin-top: 4px;">Total Tunggakan (${data.statistik.bulan_belum_lunas} bulan)</div>
            </div>
        </div>
    `;

    if (data.statistik.bulan_belum_lunas > 0) {
        html += `
            <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 16px; margin-bottom: 20px; border-radius: 8px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; color: #856404;">
                    <i class="fas fa-exclamation-circle" style="font-size: 18px;"></i>
                    <strong>Periode Belum Dibayar</strong>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    ${data.statistik.periode_belum_bayar_formatted.map(periode => 
                        `<span style="background: white; color: #856404; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid #ffc107;">${periode}</span>`
                    ).join('')}
                </div>
            </div>
        `;
    }

    html += `<h5 style="margin-top: 24px; margin-bottom: 16px;"><i class="fas fa-history"></i> Riwayat Pembayaran</h5>`;

    if (data.riwayat.length > 0) {
        data.riwayat.forEach(item => {
            const statusClass = item.status === 'lunas' ? 'success' : 'warning';
            const statusIcon = item.status === 'lunas' ? 'check-circle' : 'clock';

            // ✅ FORMAT PERIODE KE BAHASA INDONESIA
            const periodeDate = new Date(item.periode + '-01');
            const periodeFormatted = periodeDate.toLocaleDateString('id-ID', { 
                month: 'long', 
                year: 'numeric' 
            });

            // ✅ PERBAIKAN TANGGAL - TAMBAHKAN PENGECEKAN NULL
            const tanggal = item.tanggal 
                ? new Date(item.tanggal).toLocaleDateString('id-ID', { 
                    day: '2-digit', 
                    month: 'long', 
                    year: 'numeric' 
                })
                : '-';

            html += `
                <div style="background: ${item.status === 'lunas' ? '#f8f9fa' : '#fff3cd'}; border-left: 4px solid ${item.status === 'lunas' ? '#667eea' : '#ffc107'}; padding: 16px; margin-bottom: 12px; border-radius: 8px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-weight: 700; color: #2c3e50;"><i class="fas fa-calendar"></i> ${periodeFormatted}</span>
                        <span style="font-weight: 700; color: #28a745; font-size: 16px;">Rp ${parseInt(item.jumlah).toLocaleString('id-ID')}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; color: #6c757d;">
                        <span><i class="fas fa-${statusIcon} text-${statusClass}"></i> ${item.status.toUpperCase()}</span>
                        <span><i class="fas fa-clock"></i> ${tanggal}</span>
                    </div>
                </div>
            `;
        });
    } else {
        html += `
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h5>Belum Ada Riwayat</h5>
                <p>Warga ini belum pernah melakukan pembayaran</p>
            </div>
        `;
    }

    document.getElementById('riwayatContent').innerHTML = html;
}


    // Close Modal
    function closeRiwayatModal() {
        document.getElementById('riwayatModal').classList.remove('show');
        document.body.style.overflow = 'auto';
    }

    document.addEventListener('click', e => {
        if (e.target.id === 'riwayatModal') closeRiwayatModal();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeRiwayatModal();
    });

    // Event listeners
    $(document).ready(function() {
        $(document).on('click', '#modalSuratPeringatan .btn-close, #modalSuratPeringatan .btn-secondary', function() {
            closeSuratPeringatanModal();
        });
        
        $(document).on('keydown', function(e) {
            if (e.key === "Escape" && $('#modalSuratPeringatan').hasClass('show')) {
                closeSuratPeringatanModal();
            }
        });
        
        console.log('✅ Modal script loaded successfully');
    });

    // Auto switch tab based on URL hash
    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash;
        if (hash) {
            const tabId = hash.substring(1);
            const button = document.querySelector(`[onclick*="${tabId}"]`);
            if (button) showTab(tabId, button);
        }
    });
</script>
@endpush
