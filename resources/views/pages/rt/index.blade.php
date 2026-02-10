{{-- resources/views/rt/index.blade.php --}}
@extends('layouts.rt.main')

@section('title', 'Kelola Pembayaran Warga')

@section('content')

@php
    use Carbon\Carbon;
    $totalLunas = $totalLunas ?? 0;
    $totalBelumLunas = $totalBelumLunas ?? 0;
    $totalWarga = $totalWarga ?? 0;
    $wargaList = $wargaList ?? collect([]);
    $selectedPeriode = $selectedPeriode ?? Carbon::now()->format('Y-m');
@endphp
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<!--  TAMBAHKAN INI (FLATPICKR CDN) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
<!-- AKHIR TAMBAHAN -->


<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        -webkit-tap-highlight-color: transparent;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        background: #f5f6fa !important;
        min-height: 100vh;
        padding-bottom: 20px;
        overflow-x: hidden;
    }

    body > .wrapper, 
    body > .content-wrapper {
        background: #f5f6fa !important;
        min-height: 100vh;
    }

    footer, .footer, [class*="footer"], [class*="copyright"] {
        display: none !important;
    }

    nav:not(.custom-nav):not(.modern-appbar), 
    .navbar:not(.custom-nav):not(.modern-appbar), 
    .main-sidebar, 
    aside.main-sidebar {
        display: none !important;
    }

    .content-wrapper, .main-content, .content, main {
        margin-left: 0 !important;
        padding-left: 0 !important;
        width: 100% !important;
        background: #f5f6fa !important;
    }

    body, .wrapper, .content-wrapper {
        transition: none !important;
    }

    /* ================================
    MODERN APPBAR - UPDATED
    ================================ */
    .modern-appbar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 6px 24px rgba(102, 126, 234, 0.35); 
        position: sticky;
        top: 0;
        z-index: 100;
        width: 100%;
    }

    .appbar-container {
        padding: 16px 20px; 
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .appbar-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* ================================
    RT ICON - UPDATED
    ================================ */
    .rt-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px; 
        background: rgba(255,255,255,0.95);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 800;
        color: #667eea;
        box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        transition: all 0.3s ease; 
    }

    .rt-icon:hover {
        transform: scale(1.05);
    }

    /* ================================
    APPBAR TITLE - UPDATED
    ================================ */
    .appbar-title {
        display: flex;
        flex-direction: column;
        gap: 4px; 
    }

    .appbar-title h1 {
        font-size: 18px; 
        color: white;
        margin: 0;
        font-weight: 700; 
        text-shadow: 0 2px 6px rgba(0,0,0,0.15); 
        line-height: 1.3; 
    }

    .appbar-title p {
        font-size: 14px; 
        color: rgba(255,255,255,0.95); 
        margin: 0;
        font-weight: 500; 
        text-shadow: 0 1px 3px rgba(0,0,0,0.1); 
    }

    /* ================================
    APPBAR RIGHT BUTTONS - UPDATED
    ================================ */
    .appbar-right {
        display: flex;
        align-items: center;
        gap: 10px; 
    }

    .icon-btn {
        width: 48px; 
        height: 48px;
        border-radius: 12px;
        background: rgba(255,255,255,0.25);
        border: 2px solid rgba(255,255,255,0.4); 
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease; 
        font-size: 20px; 
    }

    .icon-btn:hover {
        background: rgba(255,255,255,0.35);
        transform: scale(1.08); 
        box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
    }

    .icon-btn:active {
        transform: scale(0.95);
    }

    /* ================================
    LOGOUT BUTTON - UPDATED
    ================================ */
    .logout-btn {
        background: rgba(231, 76, 60, 0.95); 
        border: 2px solid rgba(231, 76, 60, 1); 
        font-weight: 700; 
    }

    .logout-btn:hover {
        background: rgba(231, 76, 60, 1);
        box-shadow: 0 6px 16px rgba(231, 76, 60, 0.5); 
        transform: scale(1.08); 
    }

    /* ================================
    CONTAINER - UPDATED
    ================================ */
    .container {
        padding: 16px;
        max-width: 100%;
        position: relative;
        z-index: 1;
        background: transparent;
    }

    /* ================================
    PERIODE FILTER - UPDATED
    ================================ */
    .periode-filter {
        background: white;
        border-radius: 14px; 
        padding: 18px;
        margin-bottom: 16px; 
        box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    }

    .periode-filter h4 {
        font-size: 16px; 
        margin-bottom: 12px; 
        font-weight: 700; 
        display: flex;
        align-items: center;
        gap: 8px; 
    }

    .periode-filter h4 i {
        font-size: 18px;
        color: #667eea;
    }

    /* ================================
    PERIODE INPUTS - UPDATED
    ================================ */
    .periode-inputs {
        display: flex;
        gap: 10px; 
        flex-wrap: wrap; 
    }

    .periode-inputs input[type="month"],
    .periode-inputs select {
        flex: 1;
        padding: 14px 16px; 
        border: 2px solid #ecf0f1;
        border-radius: 10px; 
        font-size: 15px;
        background: white;
        color: #2c3e50;
        cursor: pointer;
        font-weight: 600; 
        transition: all 0.3s ease; 
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        min-width: 160px; 
        min-height: 48px;
    }

    .periode-inputs select {
        padding-right: 44px; 
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E"); /* ✅ DIPERBESAR dari 12px */
        background-repeat: no-repeat;
        background-position: right 14px center; 
        background-size: 14px; 
    }

    .periode-inputs input:focus,
    .periode-inputs select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15); 
        transform: scale(1.02); 
    }

    .periode-inputs input:hover,
    .periode-inputs select:hover {
        border-color: #667eea; 
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }

    .btn-filter-periode {
        padding: 14px 20px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
    }

    .btn-filter-periode:hover {
        background: linear-gradient(135deg, #5568d3, #63408d);
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5);
        transform: translateY(-2px);
    }

    .btn-filter-periode:active {
        transform: scale(0.98);
    }

    /* ================================
    RESPONSIVE APPBAR - UPDATED
    ================================ */
    @media (max-width: 768px) {
        .appbar-container {
            padding: 14px 16px; 
        }
        
        .rt-icon {
            width: 52px; 
            height: 52px;
            font-size: 20px;
        }
        
        .appbar-title h1 {
            font-size: 16px; 
        }
        
        .appbar-title p {
            font-size: 13px; 
        }
        
        .icon-btn {
            width: 44px; 
            height: 44px;
            font-size: 18px;
        }
        
        .periode-inputs {
            flex-direction: column; 
        }
        
        .periode-inputs input[type="month"],
        .periode-inputs select {
            width: 100%;
            min-height: 52px; 
        }
    }

    @media (max-width: 480px) {
        .appbar-left {
            gap: 10px;
        }
        
        .appbar-title h1 {
            font-size: 15px;
        }
        
        .appbar-title p {
            font-size: 12px;
        }
        
        .appbar-right {
            gap: 8px;
        }
    }
/* Empty State untuk Filter */
.empty-filter-state {
    text-align: center;
    padding: 60px 16px;
    background: white;
    border-radius: 12px;
    margin: 20px 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.empty-filter-state i {
    font-size: 72px;
    color: #dfe6e9;
    margin-bottom: 20px;
    display: block;
}

.empty-filter-state h4 {
    font-size: 18px;
    color: #2c3e50;
    margin-bottom: 10px;
    font-weight: 600;
}

.empty-filter-state p {
    color: #7f8c8d;
    font-size: 14px;
    margin: 0;
}

   .btn-filter {
    padding: 14px 24px; 
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 10px; 
    font-size: 16px; 
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease; 
    white-space: nowrap;
    box-shadow: 0 3px 10px rgba(102, 126, 234, 0.35); 
    display: inline-flex;
    align-items: center; 
    gap: 8px; 
    min-height: 48px; 
    }

    .btn-filter:hover {
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5); 
        transform: translateY(-2px); 
        background: linear-gradient(135deg, #5568d3, #63408d); 
    }

    .btn-filter:active {
        transform: scale(0.98);
        box-shadow: 0 2px 6px rgba(102, 126, 234, 0.3); 
    }

    .btn-filter.active {
        background: linear-gradient(135deg, #4c51bf, #553c9a);
        box-shadow: 0 4px 14px rgba(102, 126, 234, 0.6);
        transform: scale(1.05);
        border: 3px solid white;
    }
    .control-bar {
        background: white;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .total-warga-badge {
        padding: 8px 14px;
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: #f8f9fa;
        border-radius: 8px;
        flex: 1;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #667eea;
    }

    .checkbox-wrapper label {
        font-size: 13px;
        font-weight: 600;
        color: #2c3e50;
        cursor: pointer;
        margin: 0;
    }

    .btn-save {
        padding: 10px 20px;
        background: linear-gradient(135deg, #27ae60, #229954);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
    }

    .btn-save:hover:not(:disabled) {
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
        transform: translateY(-1px);
    }

    .btn-save:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-save:active:not(:disabled) {
        transform: scale(0.98);
    }
    .btn-cancel {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(231, 76, 60, 0.3);
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #c0392b, #a93226);
        box-shadow: 0 4px 10px rgba(231, 76, 60, 0.5);
        transform: translateY(-2px);
    }

    .btn-cancel:active {
        transform: translateY(0);
        box-shadow: 0 2px 4px rgba(231, 76, 60, 0.3);
    }

    .search-box {
        background: white;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .search-box input {
        width: 100%;
        padding: 10px 12px 10px 36px;
        border: 2px solid #ecf0f1;
        border-radius: 8px;
        font-size: 13px;
        transition: all 0.2s;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%237f8c8d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'%3E%3C/circle%3E%3Cpath d='m21 21-4.35-4.35'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 12px center;
    }

    .search-box input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .filter-chips {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 5px;
        margin-bottom: 12px;
        -webkit-overflow-scrolling: touch;
    }

    .filter-chips::-webkit-scrollbar {
        display: none;
    }

    .chip {
        padding: 8px 16px;
        border-radius: 20px;
        background: white;
        color: #7f8c8d;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        flex-shrink: 0;
        border: 2px solid transparent;
    }

    .chip.active {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .warga-card {
        background: white;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-left: 4px solid #ddd;
        display: flex;
        gap: 14px;
        align-items: flex-start;
        transition: all 0.2s;
    }

    .warga-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }

    .warga-card.checked {
        border-left-color: #27ae60;
        background: linear-gradient(to right, #f0fdf4 0%, white 100%);
        box-shadow: 0 2px 12px rgba(39, 174, 96, 0.15);
    }

    .warga-checkbox {
        width: 24px;
        height: 24px;
        cursor: pointer;
        accent-color: #27ae60;
        flex-shrink: 0;
        margin-top: 2px;
        min-width: 24px;
    }
    .warga-checkbox {
    padding: 8px; 
    }

    .warga-content {
        flex: 1;
    }

    .warga-info h5 {
        font-size: 18px;
        color: #2c3e50;
        margin-bottom: 8px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .warga-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        margin-bottom: 10px;
    }

    .warga-info p {
        font-size: 14px;
        color: #7f8c8d;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .warga-info i {
        width: 14px;
        color: #667eea;
    }

    .warga-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .warga-badge.lunas {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        color: #27ae60;
    }

    .warga-badge.belum {
        background: linear-gradient(135deg, #fff3cd, #ffeaa7);
        color: #f39c12;
    }

  .warga-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); /* ✅ Dinamis & Responsif */
    gap: 8px;
    margin-top: 12px;
}

.btn {
    padding: 10px 12px; 
    border: none;
    border-radius: 8px;
    font-size: 12px; 
    font-weight: 700; 
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px; 
    min-height: 42px; 
    white-space: nowrap; 
}

.btn i {
    font-size: 11px;
}

    .btn-lunas {
        background: linear-gradient(135deg, #27ae60, #229954);
        color: white;
        box-shadow: 0 2px 6px rgba(39, 174, 96, 0.3);
    }

    .btn-lunas:hover:not(:disabled) {
        box-shadow: 0 4px 10px rgba(39, 174, 96, 0.4);
        transform: translateY(-1px);
    }

    .btn-lunas:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background: linear-gradient(135deg, #95a5a6, #7f8c8d);
    }

    .btn-detail {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        box-shadow: 0 2px 6px rgba(52, 152, 219, 0.3);
    }

    .btn-detail:hover {
        box-shadow: 0 4px 10px rgba(52, 152, 219, 0.4);
        transform: translateY(-1px);
    }

    .btn-history {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
        color: white;
        box-shadow: 0 2px 6px rgba(155, 89, 182, 0.3);
    }
/* TOMBOL WHATSAPP */
.btn-whatsapp {
    background: linear-gradient(135deg, #25d366, #128c7e);
    color: white;
    box-shadow: 0 2px 6px rgba(37, 211, 102, 0.3);
    text-decoration: none;
}

.btn-whatsapp:hover {
    background: linear-gradient(135deg, #128c7e, #075e54);
    box-shadow: 0 4px 10px rgba(37, 211, 102, 0.4);
    transform: translateY(-1px);
    color: white;
    text-decoration: none;
}

    .btn-history:hover {
        box-shadow: 0 4px 10px rgba(155, 89, 182, 0.4);
        transform: translateY(-1px);
    }

    .btn:active {
        transform: scale(0.98);
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        animation: fadeIn 0.2s;
    }

    .modal.show {
        display: flex;
        align-items: flex-end;
    }

    #logoutModal.show, #confirmSaveModal.show, #confirmPembayaranModal.show {
        align-items: center !important;
        justify-content: center !important;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from { transform: translateY(100%); }
        to { transform: translateY(0); }
    }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.85); }
        to { opacity: 1; transform: scale(1); }
    }

    .modal-content {
        background: white;
        width: 100%;
        max-height: 85vh;
        border-radius: 16px 16px 0 0;
        overflow-y: auto;
        animation: slideUp 0.3s;
    }

    .modal-header {
        padding: 16px;
        border-bottom: 1px solid #ecf0f1;
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        font-size: 16px;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .close-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #ecf0f1;
        border: none;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .close-btn:hover {
        background: #ddd;
    }

    .modal-body {
        padding: 16px;
    }

    .info-table {
        width: 100%;
        margin-bottom: 12px;
    }

    .info-table tr {
        border-bottom: 1px solid #ecf0f1;
    }

    .info-table td {
        padding: 10px 0;
        font-size: 13px;
    }

    .info-table td:first-child {
        color: #7f8c8d;
        width: 40%;
    }

    .info-table td:last-child {
        color: #2c3e50;
        font-weight: 500;
    }

    .empty-state {
        text-align: center;
        padding: 40px 16px;
    }

    .empty-state i {
        font-size: 56px;
        color: #ecf0f1;
        margin-bottom: 16px;
    }

    .empty-state p {
        color: #7f8c8d;
        font-size: 14px;
    }

    .toast {
        position: fixed;
        top: 70px;
        left: 50%;
        transform: translateX(-50%);
        background: white;
        color: #2c3e50;
        padding: 14px 22px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        z-index: 2000;
        display: none;
        font-size: 13px;
        max-width: 90%;
    }

    .toast.show {
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideDown 0.3s;
    }

    .toast.success {
        border-left: 4px solid #27ae60;
    }

    .toast.error {
        border-left: 4px solid #e74c3c;
    }

    .toast.info {
        border-left: 4px solid #3498db;
    }

    @keyframes slideDown {
        from { transform: translateX(-50%) translateY(-100%); }
        to { transform: translateX(-50%) translateY(0); }
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

   @media (max-width: 768px) {
    .control-bar {
        flex-wrap: wrap;
    }
    .btn-save {
        width: 100%;
    }
    .warga-info-grid {
        grid-template-columns: 1fr;
    }
    
    /* ✅ Tombol jadi 2 kolom di mobile */
    .warga-actions {
        grid-template-columns: 1fr 1fr;
        gap: 6px;
    }
    
    /* ✅ Font lebih kecil di mobile */
    .btn {
        font-size: 11px;
        padding: 9px 10px;
        min-height: 38px;
    }
    
    .btn i {
        font-size: 10px;
    }
}

/* Untuk layar sangat kecil */
@media (max-width: 360px) {
    .periode-inputs {
        flex-direction: column;
    }
    
    .warga-actions {
        grid-template-columns: 1fr 1fr; /* Tetap 2 kolom */
        gap: 5px;
    }
    
    .btn {
        font-size: 10px;
        padding: 8px 6px;
        gap: 3px;
    }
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

    .flatpickr-day.selected {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        border-color: #667eea !important;
    }

    .flatpickr-day:hover {
        background: rgba(102, 126, 234, 0.1) !important;
        border-color: #667eea !important;
    }

</style>
<div class="toast" id="toast">
    <i class="fas fa-check-circle"></i>
    <span id="toastText">Berhasil!</span>
</div>

<!-- Modern AppBar -->
<nav class="modern-appbar custom-nav">
    <div class="appbar-container">
        <div class="appbar-left">
            <div class="rt-icon">RT</div>
            <div class="appbar-title">
                <h1><i class="fas fa-wallet"></i> Kelola Pembayaran</h1>
                <p>{{ Auth::guard('rt')->user()->name ?? 'Admin RT' }} • {{ Carbon::parse($selectedPeriode)->locale('id')->isoFormat('MMMM YYYY') }}</p>
            </div>
        </div>
        <div class="appbar-right">
            <button class="icon-btn logout-btn" onclick="confirmLogout()" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Filter Periode -->
    <div class="periode-filter">
        <h4><i class="fas fa-calendar-alt"></i> Filter Periode Pembayaran</h4>
        <form method="GET" action="{{ route('rt.pembayaran.index') }}" id="filterForm">
            <div class="periode-inputs">
                {{-- Hidden input untuk submit --}}
                <input type="hidden" name="periode" id="periodeHidden" value="{{ $selectedPeriode }}">
                
                {{-- Input dengan kalender Flatpickr --}}
                <div style="position: relative; flex: 1; min-width: 200px;">
                    <input type="text" 
                           id="periodeInput"
                           placeholder="Pilih Bulan & Tahun"
                           readonly
                           style="width: 100%; padding: 14px 40px 14px 16px; border: 2px solid #ecf0f1; border-radius: 10px; font-size: 15px; background: white; color: #2c3e50; cursor: pointer; font-weight: 600; transition: all 0.3s ease; min-height: 48px;">
                    <i class="fas fa-calendar-alt" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); color: #667eea; pointer-events: none; font-size: 18px;"></i>
                </div>
                
                <button type="submit" class="btn-filter-periode">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>

    <!-- Control Bar -->
    <div class="control-bar">
        <span class="total-warga-badge">
            <i class="fas fa-users"></i> {{ $totalWarga }} Warga
        </span>
        <div class="checkbox-wrapper">
            <input type="checkbox" id="checkAll" onchange="toggleAll(this)">
            <label for="checkAll">Pilih Semua Lunas</label>
        </div>
        <button class="btn-save" onclick="confirmSimpan()" id="btnSimpan" disabled>
            <i class="fas fa-save"></i> Simpan (<span id="countSelected">0</span>)
        </button>
    </div>

    <!-- Search -->
    <div class="search-box">
        <input type="text" id="searchWarga" placeholder="Cari nama warga...">
    </div>

    <!-- Filter Chips -->
    <div class="filter-chips">
        <div class="chip active" data-status="all">Semua</div>
        <div class="chip" data-status="lunas">Lunas</div>
        <div class="chip" data-status="belum-lunas">Belum Lunas</div>
    </div>

    <!-- Warga List -->
    <div id="wargaList">
        @forelse($wargaList as $index => $warga)
        <div class="warga-card {{ $warga->current_status === 'lunas' ? 'checked' : '' }}" 
             data-id="{{ $warga->id }}" 
             data-status="{{ $warga->current_status ?? 'belum-lunas' }}" 
             data-name="{{ strtolower($warga->nama_lengkap ?? '') }}">
            
            <!-- NOMOR URUT -->
            <div style="display: flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: 8px; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                {{ $index + 1 }}
            </div>
            
            <input type="checkbox" 
                   class="warga-checkbox" 
                   data-id="{{ $warga->id }}"
                   {{ $warga->current_status === 'lunas' ? 'checked' : '' }}
                   onchange="updateCheckbox(this)">
            
            <div class="warga-content">
                <div class="warga-info">
                    <h5 style="margin-bottom: 10px;">
                        {{ $warga->nama_lengkap ?? 'Tidak ada nama' }}
                        <span class="warga-badge {{ $warga->current_status === 'lunas' ? 'lunas' : 'belum' }}">
                            {{ $warga->current_status === 'lunas' ? 'Lunas' : 'Belum' }}
                        </span>
                    </h5>
                    
                    <!-- Info Cards Mini -->
                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <!-- Card Alamat -->
                        <div style="flex: 2; background: linear-gradient(135deg, #667eea15, #764ba215); padding: 12px; border-radius: 10px; border: 1px solid #667eea30;">
                            <div style="font-size: 11px; color: #667eea; font-weight: 600; margin-bottom: 4px;">
                                <i class="fas fa-map-marker-alt"></i> ALAMAT
                            </div>
                            <div style="font-size: 13px; color: #2c3e50; font-weight: 500;">
                                {{ $warga->alamat ?? '-' }}
                            </div>
                        </div>
                        
                        <!-- Card No HP -->
                        <div style="flex: 1; background: linear-gradient(135deg, #27ae6015, #22995415); padding: 12px; border-radius: 10px; border: 1px solid #27ae6030;">
                            <div style="font-size: 11px; color: #27ae60; font-weight: 600; margin-bottom: 4px;">
                                <i class="fas fa-phone"></i> TELEPON
                            </div>
                            <div style="font-size: 13px; color: #2c3e50; font-weight: 600;">
                                {{ $warga->no_hp ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="warga-actions">
                    {{-- ✅ FIXED: TOMBOL LUNAS dengan Base64 --}}
                    @if($warga->current_status == 'belum-lunas')
                        <button class="btn btn-lunas" 
                                data-warga="{{ base64_encode(json_encode(['id' => $warga->id, 'nama' => $warga->nama_lengkap, 'periode' => $selectedPeriode])) }}"
                                onclick="konfirmasiLunas(this)">
                            <i class="fas fa-check-circle"></i> Lunas
                        </button>
                    @endif

                    {{-- ✅ FIXED: TOMBOL BATAL dengan Base64 --}}
                    @if($warga->current_status == 'lunas')
                        <button class="btn btn-cancel" 
                                data-warga="{{ base64_encode(json_encode(['id' => $warga->id, 'nama' => $warga->nama_lengkap, 'periode' => $selectedPeriode])) }}"
                                onclick="konfirmasiBatalkanLunas(this)">
                            <i class="fas fa-times-circle"></i> Batal
                        </button>
                    @endif
                    
                    <!-- Tombol Detail & Riwayat -->
                    <button class="btn btn-detail" 
                            onclick="lihatDetail('{{ $warga->id }}')"
                            title="Lihat informasi lengkap warga">
                        <i class="fas fa-eye"></i> Detail
                    </button>

                    <button class="btn btn-history" 
                            onclick="lihatRiwayat('{{ $warga->id }}')"
                            title="Lihat riwayat pembayaran bulan lalu">
                        <i class="fas fa-history"></i> Riwayat
                    </button>

                    {{-- TOMBOL WHATSAPP --}}
                    @if($warga->current_status == 'belum-lunas')
                        @php
                            $sapaan = ($warga->jenis_kelamin == 'L') ? 'Bapak' : 'Ibu';
                            $periodeTeks = \Carbon\Carbon::parse($selectedPeriode . '-01')->locale('id')->translatedFormat('F Y');
                            $rtUser = Auth::guard('rt')->user();
                            $namaRT = $rtUser->nama_rt ?? 'RT';
                            $namaKetuaRT = $rtUser->name ?? $rtUser->username ?? 'Ketua RT';
                            
                            $pesan = "*PEMBERITAHUAN PEMBAYARAN IURAN AIR PAMSIMAS DESA BAGAN MELIBUR*\n";
                            $pesan .= "━━━━━━━━━━━━━━━━━━━━━━━\n\n";
                            $pesan .= "Kepada Yth.\n";
                            $pesan .= "*{$sapaan} {$warga->nama_lengkap}*\n";
                            $pesan .= "{$warga->alamat}\n\n";
                            $pesan .= "Dengan hormat,\n\n";
                            $pesan .= "Berdasarkan catatan sistem kami, pembayaran iuran air PAMSIMAS untuk periode *{$periodeTeks}* belum kami terima.\n\n";
                            $pesan .= "*Informasi Pembayaran:*\n";
                            $pesan .= "• Periode: {$periodeTeks}\n";
                            $pesan .= "• Jumlah: Rp 30.000\n";
                            $pesan .= "• Status: Belum Lunas\n\n";
                            $pesan .= "Kami mohon kesediaan {$sapaan} untuk segera menyelesaikan pembayaran agar layanan air bersih dapat terus berjalan dengan lancar.\n\n";
                            $pesan .= "Jika pembayaran telah dilakukan, harap abaikan pesan ini atau konfirmasikan kepada petugas RT.\n\n";
                            $pesan .= "Terima kasih atas perhatian dan kerjasamanya.\n\n";
                            $pesan .= "Hormat kami,\n";
                            $pesan .= "*Tim E-PAMSIMAS*\n";
                            $pesan .= "_Sistem Layanan Air Bersih Masyarakat_";
                            
                            $nomorWA = preg_replace('/^0/', '62', $warga->no_hp);
                        @endphp

                        <a href="https://wa.me/{{ $nomorWA }}?text={{ urlencode($pesan) }}" 
                           class="btn btn-whatsapp" 
                           target="_blank"
                           title="Kirim reminder pembayaran via WhatsApp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <p>Tidak ada data warga</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal Konfirmasi Pembayaran Lunas -->
<div class="modal" id="confirmPembayaranModal">
    <div class="modal-content" style="max-height: auto; border-radius: 16px; max-width: 400px; margin: 20px; animation: scaleIn 0.3s ease-out;">
        <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
            <h3><i class="fas fa-money-bill-wave"></i> Konfirmasi Pembayaran</h3>
            <button class="close-btn" onclick="closeModal('confirmPembayaranModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding-top: 0;">
            <div style="text-align: center; padding: 20px 0;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #27ae60, #229954); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);">
                    <i class="fas fa-check-circle" style="font-size: 32px; color: white;"></i>
                </div>
                <h4 id="confirmWargaNama" style="font-size: 16px; color: #2c3e50; margin-bottom: 8px; font-weight: 600;">-</h4>
                <p id="confirmMessage" style="font-size: 13px; color: #7f8c8d; margin-bottom: 8px;">
                    Tandai sebagai lunas?
                </p>
                <p id="confirmPeriodText" style="font-size: 12px; color: #667eea; font-weight: 600;">
                    Periode: -
                </p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button onclick="closeModal('confirmPembayaranModal')" style="padding: 12px; border: 2px solid #ecf0f1; background: white; color: #7f8c8d; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button onclick="simpanPembayaranIndividu()" style="padding: 12px; border: none; background: linear-gradient(135deg, #27ae60, #229954); color: white; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);">
                    <i class="fas fa-save"></i> Ya, Lunas
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Simpan Massal -->
<div class="modal" id="confirmSaveModal">
    <div class="modal-content" style="max-height: auto; border-radius: 16px; max-width: 400px; margin: 20px; animation: scaleIn 0.3s ease-out;">
        <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
            <h3><i class="fas fa-save"></i> Konfirmasi Simpan</h3>
            <button class="close-btn" onclick="closeModal('confirmSaveModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding-top: 0;">
            <div style="text-align: center; padding: 20px 0;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #27ae60, #229954); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);">
                    <i class="fas fa-question-circle" style="font-size: 32px; color: white;"></i>
                </div>
                <h4 style="font-size: 16px; color: #2c3e50; margin-bottom: 8px; font-weight: 600;">Simpan Pembayaran?</h4>
                <p style="font-size: 13px; color: #7f8c8d; margin-bottom: 8px;" id="confirmMessage">
                    Anda akan menyimpan pembayaran lunas
                </p>
                <p style="font-size: 12px; color: #667eea; font-weight: 600;" id="confirmPeriod">
                    Periode: {{ Carbon::parse($selectedPeriode)->locale('id')->isoFormat('MMMM YYYY') }}
                </p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button onclick="closeModal('confirmSaveModal')" style="padding: 12px; border: 2px solid #ecf0f1; background: white; color: #7f8c8d; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button onclick="simpanPembayaran()" style="padding: 12px; border: none; background: linear-gradient(135deg, #27ae60, #229954); color: white; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);">
                    <i class="fas fa-save"></i> Ya, Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal" id="detailModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-user-circle"></i> Detail Warga</h3>
            <button class="close-btn" onclick="closeModal('detailModal')">&times;</button>
        </div>
        <div class="modal-body" id="detailContent"></div>
    </div>
</div>

<!-- Modal Riwayat -->
<div class="modal" id="riwayatModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-history"></i> Riwayat Pembayaran</h3>
            <button class="close-btn" onclick="closeModal('riwayatModal')">&times;</button>
        </div>
        <div class="modal-body" id="riwayatContent"></div>
    </div>
</div>

<!-- Modal Logout -->
<div class="modal" id="logoutModal">
    <div class="modal-content" style="max-height: auto; border-radius: 16px; max-width: 400px; margin: 20px; animation: scaleIn 0.3s ease-out;">
        <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
            <h3><i class="fas fa-sign-out-alt"></i> Konfirmasi Keluar</h3>
            <button class="close-btn" onclick="closeModal('logoutModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding-top: 0;">
            <div style="text-align: center; padding: 20px 0;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #e74c3c, #c0392b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);">
                    <i class="fas fa-exclamation-triangle" style="font-size: 32px; color: white;"></i>
                </div>
                <h4 style="font-size: 16px; color: #2c3e50; margin-bottom: 8px; font-weight: 600;">Apakah Anda yakin?</h4>
                <p style="font-size: 13px; color: #7f8c8d; margin-bottom: 20px;">
                    Anda akan keluar dari aplikasi E-PAMSIMAS
                </p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button onclick="closeModal('logoutModal')" style="padding: 12px; border: 2px solid #ecf0f1; background: white; color: #7f8c8d; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button onclick="logout()" style="padding: 12px; border: none; background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);">
                    <i class="fas fa-sign-out-alt"></i> Ya, Keluar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

<script>
    // ==================== VARIABLE GLOBAL ====================
    let currentWargaForPayment = null;

 // ==================== FLATPICKR KALENDER BULAN & TAHUN ====================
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
            document.getElementById('periodeHidden').value = dateStr;
            const date = new Date(dateStr + '-01');
            const options = { year: 'numeric', month: 'long' };
            instance.input.value = date.toLocaleDateString('id-ID', options);
        },
        onReady: function(selectedDates, dateStr, instance) {
            const date = new Date(dateStr + '-01');
            const options = { year: 'numeric', month: 'long' };
            instance.input.value = date.toLocaleDateString('id-ID', options);
        }
    });

    // ✅ LOADING DI TOMBOL SUBMIT FILTER (PINDAHKAN KE DALAM SINI!)
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            const btn = this.querySelector('.btn-filter-periode');
            if (btn) {
                // Disable button & show loading
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Memuat...';
                btn.style.opacity = '0.8';
                btn.style.cursor = 'not-allowed';
            }
        });
    }
}); // ← TUTUP DOMContentLoaded DI SINI!


// ==================== CHECKBOX ====================
function toggleAll(checkbox) {
    const checkboxes = document.querySelectorAll('.warga-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = checkbox.checked;
        updateCardStyle(cb);
    });
    updateCount();
}

function updateCheckbox(checkbox) {
    updateCardStyle(checkbox);
    updateCount();
    
    const total = document.querySelectorAll('.warga-checkbox').length;
    const checked = document.querySelectorAll('.warga-checkbox:checked').length;
    const checkAll = document.getElementById('checkAll');
    if (checkAll) {
        checkAll.checked = (checked === total && total > 0);
    }
}

function updateCardStyle(checkbox) {
    const card = checkbox.closest('.warga-card');
    if (checkbox.checked) {
        card.classList.add('checked');
    } else {
        card.classList.remove('checked');
    }
}

function updateCount() {
    const count = document.querySelectorAll('.warga-checkbox:checked').length;
    document.getElementById('countSelected').textContent = count;
    document.getElementById('btnSimpan').disabled = (count === 0);
}

    // ==================== ✅ FIXED: KONFIRMASI PEMBAYARAN INDIVIDUAL ====================
    function konfirmasiLunas(button) {
        try {
            const encoded = button.getAttribute('data-warga');
            const data = JSON.parse(atob(encoded));
            
            currentWargaForPayment = {
                id: data.id,
                nama: data.nama,
                periode: data.periode
            };
            
            document.getElementById('confirmWargaNama').textContent = data.nama;
            document.getElementById('confirmPeriodText').textContent = `Periode: ${data.periode}`;
            
            openModal('confirmPembayaranModal');
        } catch (error) {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat memuat data', 'error');
        }
    }

    function simpanPembayaranIndividu() {
        if (!currentWargaForPayment) return;
        
        closeModal('confirmPembayaranModal');
        showToast('Menyimpan pembayaran...', 'info');

        fetch('{{ route("rt.pembayaran.update-status") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                warga_ids: [currentWargaForPayment.id],
                periode: currentWargaForPayment.periode,
                status: 'lunas'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const btn = document.querySelector(`button[onclick*="konfirmasiLunas(${currentWargaForPayment.id}"]`);
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-check-circle"></i> Sudah Lunas';
                }
                
                showToast('Pembayaran berhasil disimpan!', 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showToast('❌ ' + (data.message || 'Gagal menyimpan pembayaran'), 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('❌ Error: ' + error.message, 'error');
        });
    }

    // ==================== KONFIRMASI SIMPAN MASSAL ====================
    function confirmSimpan() {
        const count = document.querySelectorAll('.warga-checkbox:checked').length;
        if (count === 0) {
            showToast('Pilih minimal 1 warga', 'error');
            return;
        }
        
        const periodeText = '{{ Carbon::parse($selectedPeriode)->locale("id")->isoFormat("MMMM YYYY") }}';
        document.getElementById('confirmMessage').textContent = `Anda akan menyimpan ${count} pembayaran lunas`;
        document.getElementById('confirmPeriod').textContent = `Periode: ${periodeText}`;
        
        openModal('confirmSaveModal');
    }

    function simpanPembayaran() {
        closeModal('confirmSaveModal');
        
        const checked = document.querySelectorAll('.warga-checkbox:checked');
        const wargaIds = Array.from(checked).map(cb => cb.dataset.id);
        const periode = '{{ $selectedPeriode }}';
        
        document.getElementById('btnSimpan').disabled = true;
        showToast('Menyimpan ke database...', 'info');
        
        fetch('{{ route("rt.pembayaran.update-status") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                warga_ids: wargaIds,
                periode: periode,
                status: 'lunas'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showToast('❌ ' + (data.message || 'Gagal menyimpan'), 'error');
                document.getElementById('btnSimpan').disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('❌ Error: ' + error.message, 'error');
            document.getElementById('btnSimpan').disabled = false;
        });
    }

    // ==================== ✅ FIXED: KONFIRMASI BATALKAN PEMBAYARAN ====================
    function konfirmasiBatalkanLunas(button) {
        try {
            const encoded = button.getAttribute('data-warga');
            const data = JSON.parse(atob(encoded));
            
            Swal.fire({
                title: 'Batalkan Pembayaran?',
                html: `<div style="text-align: center; padding: 10px;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #e74c3c, #c0392b); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);">
                        <i class="fas fa-exclamation-triangle" style="font-size: 36px; color: white;"></i>
                    </div>
                    <h4 style="font-size: 18px; margin-bottom: 10px; font-weight: 700; color: #2c3e50;">${data.nama}</h4>
                    <div style="background: #ffeaa7; padding: 12px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #e74c3c;">
                        <p style="font-size: 14px; color: #2d3436; margin: 0; font-weight: 600;">
                            <i class="fas fa-info-circle"></i> Status akan berubah kembali menjadi <strong style="color: #e74c3c;">Belum Lunas</strong>
                        </p>
                    </div>
                    <p style="font-size: 13px; color: #7f8c8d; margin: 10px 0 5px;">Periode Pembayaran</p>
                    <p style="font-size: 16px; color: #e74c3c; font-weight: 700; margin: 0;">${data.periode}</p>
                    <p style="font-size: 12px; color: #95a5a6; margin-top: 15px; font-style: italic;">
                        ⚠️ Data pembayaran akan dihapus dari database dan riwayat
                    </p>
                </div>`,
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: '<i class="fas fa-times-circle"></i> Ya, Batalkan',
                cancelButtonText: '<i class="fas fa-arrow-left"></i> Tidak, Kembali',
                reverseButtons: true,
                customClass: {
                    popup: 'swal-wide',
                    confirmButton: 'swal-btn-danger',
                    cancelButton: 'swal-btn-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    batalkanPembayaran(data.id, data.periode);
                }
            });
        } catch (error) {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat memuat data', 'error');
        }
    }

    // PROSES BATALKAN PEMBAYARAN (DELETE FROM DATABASE)
    function batalkanPembayaran(wargaId, periode) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        Toast.fire({
            icon: 'info',
            title: 'Membatalkan pembayaran...'
        });
        
        fetch(`{{ route('rt.pembayaran.cancel') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                'warga_id': wargaId,
                'periode': periode
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Dibatalkan!',
                    html: `<p style="font-size: 14px; color: #7f8c8d;">Pembayaran telah dihapus dari database dan riwayat</p>`,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message || 'Gagal membatalkan pembayaran',
                    confirmButtonColor: '#e74c3c'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan: ' + error.message,
                confirmButtonColor: '#e74c3c'
            });
        });
    }

    // ==================== FILTER ====================
    document.querySelectorAll('.chip').forEach(chip => {
        chip.addEventListener('click', function() {
            document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            filterWarga(this.dataset.status);
        });
    });

    const searchInput = document.getElementById('searchWarga');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterWarga();
        });
    }

    function filterWarga(chipStatus = null) {
        const searchInput = document.getElementById('searchWarga');
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const activeChip = document.querySelector('.chip.active');
        const activeStatus = chipStatus || (activeChip ? activeChip.dataset.status : 'all');

        const cards = document.querySelectorAll('.warga-card');
        let visibleCount = 0;
        
        cards.forEach(card => {
            const cardStatus = card.dataset.status;
            const cardName = card.dataset.name;
            
            let showStatus = activeStatus === 'all' || cardStatus === activeStatus;
            let showSearch = !searchTerm || cardName.includes(searchTerm);
            
            if (showStatus && showSearch) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        const oldEmptyState = document.getElementById('emptyFilterState');
        if (oldEmptyState) {
            oldEmptyState.remove();
        }
        
        if (visibleCount === 0) {
            const wargaList = document.getElementById('wargaList');
            
            let icon = 'fa-inbox';
            let title = 'Tidak Ada Data';
            let message = 'Tidak ada warga yang sesuai dengan filter';
            
            if (activeStatus === 'lunas') {
                icon = 'fa-check-circle';
                title = 'Belum Ada Warga Lunas';
                message = 'Belum ada warga yang menyelesaikan pembayaran';
            } else if (activeStatus === 'belum-lunas') {
                icon = 'fa-clock';
                title = 'Semua Warga Sudah Lunas';
                message = 'Tidak ada warga yang belum menyelesaikan pembayaran';
            }
            
            if (searchTerm) {
                icon = 'fa-search';
                title = 'Pencarian Tidak Ditemukan';
                message = `Tidak ada hasil untuk "${searchTerm}"`;
            }
            
            const emptyStateHTML = `
                <div id="emptyFilterState" class="empty-filter-state">
                    <i class="fas ${icon}"></i>
                    <h4>${title}</h4>
                    <p>${message}</p>
                </div>
            `;
            
            wargaList.insertAdjacentHTML('beforeend', emptyStateHTML);
        }
    }

    // ==================== MODAL ====================
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
    }

    function confirmLogout() {
        openModal('logoutModal');
    }

    function logout() {
        closeModal('logoutModal');
        const loadingOverlay = document.createElement('div');
        loadingOverlay.style.cssText = `position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; z-index: 9999;`;
        loadingOverlay.innerHTML = `<div style="text-align: center; color: white;"><i class="fas fa-circle-notch" style="font-size: 48px; animation: spin 1s linear infinite;"></i><h3 style="margin-top: 20px; font-size: 18px; font-weight: 600;">Logging out...</h3><p style="margin-top: 10px; opacity: 0.9; font-size: 13px;">Terima kasih telah menggunakan E-PAMSIMAS</p></div>`;
        document.body.appendChild(loadingOverlay);
        setTimeout(() => { window.location.href = '/rt-logout'; }, 1000);
    }

    // ==================== DETAIL ====================
    function lihatDetail(wargaId) {
        document.getElementById('detailContent').innerHTML = '<div style="text-align: center; padding: 20px;"><i class="fas fa-circle-notch fa-spin" style="font-size: 36px; color: #667eea;"></i><p style="margin-top: 12px; color: #7f8c8d;">Memuat...</p></div>';
        openModal('detailModal');
        
        fetch(`{{ url('/rt/warga') }}/${wargaId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const warga = result.data;
                    const content = `
                        <table class="info-table">
                            <tr><td>No. Pendaftaran</td><td>${warga.nomor_pendaftaran || '-'}</td></tr>
                            <tr><td>Nama Lengkap</td><td>${warga.nama_lengkap || '-'}</td></tr>
                            <tr><td>Alamat</td><td>${warga.alamat || '-'}</td></tr>
                            <tr><td>No. HP</td><td>${warga.no_hp || '-'}</td></tr>
                            <tr><td>Jenis Kelamin</td><td>${warga.jenis_kelamin === 'L' ? 'Laki-laki' : warga.jenis_kelamin === 'P' ? 'Perempuan' : '-'}</td></tr>
                            <tr><td>Tanggal Lahir</td><td>${warga.tanggal_lahir ? new Date(warga.tanggal_lahir).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '-'}</td></tr>
                            <tr><td>Status</td><td><span style="padding: 4px 8px; background: #d4edda; color: #27ae60; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase;">${warga.status || 'Aktif'}</span></td></tr>
                            <tr><td>Terdaftar Sejak</td><td>${warga.created_at ? new Date(warga.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '-'}</td></tr>
                        </table>
                    `;
                    document.getElementById('detailContent').innerHTML = content;
                } else {
                    showToast('Gagal memuat detail', 'error');
                    closeModal('detailModal');
                }
            })
            .catch(error => {
                showToast('Gagal memuat detail warga', 'error');
                closeModal('detailModal');
            });
    }

    // ==================== RIWAYAT ====================
    function lihatRiwayat(wargaId) {
        document.getElementById('riwayatContent').innerHTML = '<div style="text-align: center; padding: 20px;"><i class="fas fa-circle-notch fa-spin" style="font-size: 36px; color: #9b59b6;"></i><p style="margin-top: 12px; color: #7f8c8d;">Memuat...</p></div>';
        openModal('riwayatModal');
        
        fetch(`{{ url('/rt/pembayaran/riwayat') }}/${wargaId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    let content = `
                        <div style="margin-bottom: 16px; padding: 12px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 10px; color: white;">
                            <h4 style="font-size: 16px; margin-bottom: 4px;">${result.warga.nama_lengkap}</h4>
                            <p style="font-size: 12px; opacity: 0.9;">${result.warga.nomor_pendaftaran}</p>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 16px;">
                            <div style="text-align: center; padding: 12px; background: #d4edda; border-radius: 10px;">
                                <div style="font-size: 20px; font-weight: bold; color: #27ae60;">${result.statistik.bulan_lunas}</div>
                                <div style="font-size: 11px; color: #27ae60; margin-top: 4px;">Bulan Lunas</div>
                            </div>
                            <div style="text-align: center; padding: 12px; background: #fff3cd; border-radius: 10px;">
                                <div style="font-size: 20px; font-weight: bold; color: #f39c12;">${result.statistik.bulan_belum_lunas}</div>
                                <div style="font-size: 11px; color: #f39c12; margin-top: 4px;">Belum Lunas</div>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 16px;">
                            <div style="text-align: center; padding: 12px; background: #d1ecf1; border-radius: 10px;">
                                <div style="font-size: 18px; font-weight: bold; color: #17a2b8;">Rp ${parseInt(result.statistik.total_pembayaran).toLocaleString('id-ID')}</div>
                                <div style="font-size: 11px; color: #17a2b8; margin-top: 4px;">Total Dibayar</div>
                            </div>
                            <div style="text-align: center; padding: 12px; background: #f8d7da; border-radius: 10px;">
                                <div style="font-size: 18px; font-weight: bold; color: #e74c3c;">Rp ${parseInt(result.statistik.total_tunggakan).toLocaleString('id-ID')}</div>
                                <div style="font-size: 11px; color: #e74c3c; margin-top: 4px;">Total Tunggakan</div>
                            </div>
                        </div>
                    `;
                    
                    if (result.statistik.periode_belum_bayar_formatted && result.statistik.periode_belum_bayar_formatted.length > 0) {
                        content += `
                            <div style="background: linear-gradient(135deg, #fff3cd, #ffeaa7); border-left: 4px solid #f39c12; border-radius: 10px; padding: 14px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(243, 156, 18, 0.2);">
                                <h5 style="font-size: 13px; color: #856404; margin: 0 0 10px 0; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-exclamation-triangle"></i> Periode Belum Dibayar
                                </h5>
                        `;
                        
                        result.statistik.periode_belum_bayar_formatted.forEach(periode => {
                            content += `
                                <div style="background: white; padding: 8px 12px; border-radius: 6px; margin-bottom: 6px; font-size: 12px; color: #856404; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-calendar-times" style="color: #f39c12;"></i>
                                    ${periode}
                                </div>
                            `;
                        });
                        
                        content += `</div>`;
                    }
                    
                    content += `<h5 style="font-size: 14px; color: #2c3e50; margin: 16px 0 10px 0; font-weight: 700; display: flex; align-items: center; gap: 8px;"><i class="fas fa-history"></i> Riwayat Transaksi</h5>`;
                    
                    if (result.riwayat && result.riwayat.length > 0) {
                        result.riwayat.forEach(item => {
                            content += `
                                <div style="background: #f8f9fa; padding: 12px; border-radius: 8px; margin-bottom: 8px; border-left: 4px solid #27ae60;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <div style="font-size: 13px; font-weight: 600; color: #2c3e50;">${item.periode_formatted}</div>
                                            <div style="font-size: 11px; color: #7f8c8d; margin-top: 2px;">
                                                <i class="fas fa-calendar"></i> ${item.tanggal_bayar_formatted}
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-size: 14px; font-weight: 700; color: #27ae60;">Rp ${parseInt(item.jumlah_bayar).toLocaleString('id-ID')}</div>
                                            <span style="font-size: 10px; background: #d4edda; color: #27ae60; padding: 2px 6px; border-radius: 4px; font-weight: 600;">LUNAS</span>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    } else {
                        content += `
                            <div style="text-align: center; padding: 30px; color: #95a5a6;">
                                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 10px;"></i>
                                <p style="font-size: 13px;">Belum ada riwayat pembayaran</p>
                            </div>
                        `;
                    }
                    
                    document.getElementById('riwayatContent').innerHTML = content;
                } else {
                    showToast('Gagal memuat riwayat', 'error');
                    closeModal('riwayatModal');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Gagal memuat riwayat pembayaran', 'error');
                closeModal('riwayatModal');
            });
    }

   // ==================== TOAST NOTIFICATION ====================
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastText = document.getElementById('toastText');
    const icon = toast ? toast.querySelector('i') : null;
    
    if (!toast || !toastText) return;
    
    toastText.textContent = message;
    
    toast.className = `toast show ${type}`;
    
    if (icon) {
        if (type === 'success') {
            icon.className = 'fas fa-check-circle';
        } else if (type === 'error') {
            icon.className = 'fas fa-exclamation-circle';
        } else if (type === 'info') {
            icon.className = 'fas fa-info-circle';
        } else if (type === 'warning') {
            icon.className = 'fas fa-exclamation-triangle';
        }
    }
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 4000); 
}

    // Close modal when clicking outside
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeModal(this.id);
        });
    });

    // ✅ INITIALIZE - AUTO LOAD DATA PERTAMA KALI
    document.addEventListener('DOMContentLoaded', function() {
        // Cek apakah ada parameter periode di URL
        const urlParams = new URLSearchParams(window.location.search);
        const hasPeriodeParam = urlParams.has('periode');
        
        // Jika TIDAK ada parameter periode, auto-submit form
        if (!hasPeriodeParam) {
            console.log('Auto-loading data untuk periode: {{ $selectedPeriode }}');
            // Submit form untuk load data dengan periode default
            document.getElementById('filterForm').submit();
        }
        
        // Update count checkbox
        updateCount();
    });
</script>

@endsection