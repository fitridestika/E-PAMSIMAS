@extends('layouts.admin.main')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    /* =====================
       SUMMARY CARD
    ===================== */
    .summary-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 30px;
        color: white;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .summary-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 15s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-10%, -10%) scale(1.1); }
    }

    /* HEADER: TITLE KIRI - FILTER KANAN */
    .summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        position: relative;
        z-index: 2;
        flex-wrap: wrap;
        gap: 15px;
    }

    .summary-title {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .summary-title i {
        font-size: 28px;
    }

    /* FILTER PERIODE COMPACT - AUTO SUBMIT (1 IKON SAJA) */
    .period-filter-compact {
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
    }

    .period-input-wrapper {
        position: relative;
        width: 100%;
    }

    .period-input-auto {
        background: transparent;
        border: none;
        color: white;
        padding: 10px 45px 10px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        outline: none;
        transition: all 0.3s ease;
        min-width: 180px;
        width: 100%;
    }

    .period-input-auto:hover,
    .period-input-auto:focus {
        background: rgba(255, 255, 255, 0.1);
    }

    .period-input-auto::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .period-calendar-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: white;
        pointer-events: none;
        font-size: 16px;
        opacity: 0.9;
    }

    /* GRID STATS - CENTER PERFECT */
    .summary-stats {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        position: relative;
        z-index: 2;
        max-width: 1240px;
        margin: 0 auto;
    }

    /* =====================
       STAT ITEM - IMPROVED
    ===================== */
    .stat-item {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        gap: 15px;
        width: calc(25% - 20px);
        min-width: 240px;
        max-width: 280px;
    }

    .stat-item:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .stat-header {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-icon-large {
        font-size: 36px;
        opacity: 0.9;
        flex-shrink: 0;
    }

    .stat-label-group {
        flex: 1;
        min-width: 0;
    }

    .stat-label {
        font-size: 13px;
        opacity: 0.9;
        margin-bottom: 5px;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        line-height: 1;
    }

    .stat-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* BADGE SUCCESS - HIJAU TERANG & KONTRAS TINGGI */
    .badge-success {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border: 1px solid #6ee7b7;
        font-weight: 700;
        text-shadow: 0 1px 2px rgba(255, 255, 255, 0.3);
    }

    .badge-danger {
        background: rgba(248, 113, 113, 0.2);
        color: #f87171;
    }

    .badge-neutral {
        background: rgba(255, 255, 255, 0.2);
        color: rgba(255, 255, 255, 0.9);
    }

    .badge-info {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .stat-desc {
        font-size: 12px;
        opacity: 0.8;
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
       CHART CARD STYLING
    ===================== */
    .chart-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        transition: all 0.3s ease;
        position: relative;
    }

    .chart-card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        transform: translateY(-3px);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .chart-title {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chart-title i {
        font-size: 22px;
        color: #046FD3;
    }

    .chart-subtitle {
        font-size: 13px;
        color: #7f8c8d;
        margin-top: 5px;
    }

    /* =====================
       BUTTON ACTIONS (DOWNLOAD + EXPAND)
    ===================== */
    .chart-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .download-btn {
        background: linear-gradient(135deg, #28a745 0%, #20893b 100%);
        border: none;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
    }

    .download-btn:hover {
        background: linear-gradient(135deg, #20893b 0%, #1e7e34 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(40, 167, 69, 0.4);
    }

    .expand-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
    }

    .expand-btn:hover {
        background: linear-gradient(135deg, #5568d3 0%, #63408d 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
    }

    .expand-btn i, .download-btn i {
        font-size: 14px;
    }

    /* =====================
       FULLSCREEN MODAL
    ===================== */
    .chart-fullscreen {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 9999;
        padding: 20px;
        animation: fadeIn 0.3s ease;
    }

    .chart-fullscreen.active {
        display: flex;
        flex-direction: column;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .fullscreen-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px 12px 0 0;
        margin-bottom: 20px;
    }

    .fullscreen-title {
        font-size: 24px;
        font-weight: 700;
        color: white;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .close-fullscreen {
        background: rgba(220, 53, 69, 0.8);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .close-fullscreen:hover {
        background: #dc3545;
        transform: scale(1.05);
    }

    .fullscreen-content {
        flex: 1;
        background: white;
        border-radius: 12px;
        padding: 30px;
        position: relative;
    }

    .fullscreen-chart-container {
        width: 100%;
        height: calc(100vh - 200px);
    }

    .chart-container {
        position: relative;
        height: 350px;
    }

    .chart-legend {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 15px;
        flex-wrap: wrap;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #5a6c7d;
        font-weight: 600;
    }

    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 4px;
    }

    /* =====================
       TOP 10 WARGA RAJIN
    ===================== */
    .top-warga-container {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .top-warga-container:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        transform: translateY(-3px);
    }

    .top-warga-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .top-warga-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 10px;
        border: 2px solid #ecf0f1;
        transition: all 0.3s ease;
    }

    .top-warga-item:hover {
        border-color: #667eea;
        background: linear-gradient(135deg, #f0f3ff 0%, #ffffff 100%);
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    }

    .rank {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 20px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .rank-medal {
        font-size: 32px;
        background: transparent;
        border: none;
    }

    .rank-normal {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        font-size: 18px;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }

    .warga-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .warga-info strong {
        font-size: 16px;
        color: #2c3e50;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .warga-info span {
        font-size: 13px;
        color: #7f8c8d;
        font-weight: 500;
    }

    .warga-stat .badge-success {
        font-size: 13px;
        padding: 8px 16px;
        white-space: nowrap;
    }

    /* =====================
       LOADING OVERLAY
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
       MAIN CONTENT TRANSITION
    ===================== */
    .main-content {
        transition: margin-left 0.3s ease, width 0.3s ease;
    }

    /* =====================
       RESPONSIVE
    ===================== */
    @media (max-width: 1200px) {
        .stat-item {
            width: calc(50% - 20px);
        }
    }

    @media (max-width: 768px) {
        .summary-title {
            font-size: 20px;
        }

        .summary-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .period-filter-compact {
            width: 100%;
        }

        .period-input-auto {
            font-size: 12px;
        }

        .stat-item {
            width: calc(50% - 10px);
            min-width: 150px;
            padding: 15px;
        }

        .stat-value {
            font-size: 24px;
        }

        .stat-icon-large {
            font-size: 28px;
        }

        .chart-container {
            height: 280px;
        }
        
        .chart-title {
            font-size: 16px;
        }

        .expand-btn, .download-btn {
            padding: 6px 12px;
            font-size: 12px;
        }

        .fullscreen-title {
            font-size: 18px;
        }

        .top-warga-item {
            padding: 12px;
            gap: 10px;
        }
        
        .rank {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }
        
        .rank-medal {
            font-size: 28px;
        }
        
        .warga-info strong {
            font-size: 14px;
        }
        
        .warga-info span {
            font-size: 12px;
        }
        
        .warga-stat .badge-success {
            font-size: 11px;
            padding: 6px 12px;
        }
    }

    @media (max-width: 576px) {
        .summary-stats {
            flex-direction: column;
            align-items: center;
        }

        .stat-item {
            width: 100%;
            max-width: 400px;
        }

        .stat-header {
            gap: 10px;
        }

        .stat-icon-large {
            font-size: 24px;
        }

        .stat-value {
            font-size: 20px;
        }

        .chart-actions {
            flex-direction: column;
            width: 100%;
        }

        .download-btn, .expand-btn {
            width: 100%;
            justify-content: center;
        }
    }
        @media (max-width: 576px) {
        .summary-stats {
            flex-direction: column;
            align-items: center;
        }

        .stat-item {
            width: 100%;
            max-width: 400px;
        }

        .stat-header {
            gap: 10px;
        }

        .stat-icon-large {
            font-size: 24px;
        }

        .stat-value {
            font-size: 20px;
        }

        .chart-actions {
            flex-direction: column;
            width: 100%;
        }

        .download-btn, .expand-btn {
            width: 100%;
            justify-content: center;
        }
    }
    
    /* =====================
       ALIGN CHARTS SEJAJAR (TAMBAHKAN INI)
    ===================== */
    .row.mt-4 {
        display: flex;
        align-items: stretch;
    }
    
    .row.mt-4 > [class*='col-'] {
        display: flex;
        flex-direction: column;
    }
    
    .row.mt-4 .chart-card {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .row.mt-4 .chart-card .chart-header {
        flex-shrink: 0;
    }
    
    .row.mt-4 .chart-card .chart-container {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 350px;
    }
    
    .row.mt-4 .chart-card .chart-legend {
        flex-shrink: 0;
        margin-top: auto;
    }
    
    /* ✅ RESPONSIVE - DI MOBILE JADI STACK */
    @media (max-width: 768px) {
        .row.mt-4 {
            flex-direction: column;
        }
        
        .row.mt-4 .chart-card {
            margin-bottom: 20px;
        }
    }
/* =====================
   TROPHY WITH NUMBER (POSITIONING UP MORE)
===================== */
.rank-medal {
    background: transparent;
    border: none;
    box-shadow: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.trophy-container {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
}

.trophy-container i {
    font-size: 36px;
    position: relative;
    z-index: 1;
}

/* ✅ POSISI ANGKA DINAIKKAN LAGI (top: 47% dari 50%) */
.trophy-container .trophy-number {
    position: absolute;
    top: 47%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 13px;
    font-weight: 900;
    z-index: 2;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    line-height: 1;
}

/* ✅ GOLD TROPHY */
.trophy-gold i {
    color: #FFB800;
    filter: drop-shadow(0 2px 4px rgba(255, 184, 0, 0.4));
}

.trophy-gold .trophy-number {
    color: #8B5A00;
}

/* ✅ SILVER TROPHY */
.trophy-silver i {
    color: #B8B8B8;
    filter: drop-shadow(0 2px 4px rgba(184, 184, 184, 0.4));
}

.trophy-silver .trophy-number {
    color: #4A4A4A;
}

/* ✅ BRONZE TROPHY */
.trophy-bronze i {
    color: #CD7F32;
    filter: drop-shadow(0 2px 4px rgba(205, 127, 50, 0.4));
}

.trophy-bronze .trophy-number {
    color: #5C3A1A;
}

/* =====================
   RESPONSIVE TROPHY
===================== */
@media (max-width: 768px) {
    .trophy-container i {
        font-size: 32px;
    }
    
    .trophy-container .trophy-number {
        font-size: 12px;
    }
}

@media (max-width: 576px) {
    .trophy-container {
        width: 40px;
        height: 40px;
    }
    
    .trophy-container i {
        font-size: 28px;
    }
    
    .trophy-container .trophy-number {
        font-size: 11px;
    }
}


</style>
<div class="main-content">
    <section class="section">
        <div class="section-header text-center">
            <h1>Beranda Admin</h1>
        </div>

        <!-- =====================
             SUMMARY CARD
        ===================== -->
        <div class="row">
            <div class="col-12">
                <div class="summary-card">
                    <!-- HEADER: TITLE KIRI - FILTER KANAN -->
                    <div class="summary-header">
                        <div class="summary-title">
                            <i class="fas fa-chart-line"></i>
                            Ringkasan Data Keseluruhan
                        </div>
                        
                        <!-- FILTER PERIODE AUTO SUBMIT (1 IKON KALENDER KANAN) -->
                        <form action="{{ route('admin.dashboard') }}" method="GET" id="periodeForm" style="margin: 0;">
                            <div class="period-filter-compact">
                                <input type="hidden" name="periode" id="periodeHidden" value="{{ $selectedPeriode }}">
                                <div class="period-input-wrapper">
                                    <input type="text" 
                                           id="periodeInput"
                                           class="period-input-auto"
                                           placeholder="Pilih Periode"
                                           readonly>
                                    <i class="fas fa-calendar-alt period-calendar-icon"></i>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- GRID STATS - CENTER -->
                    <div class="summary-stats">
                        <!-- Total Warga -->
                        <div class="stat-item">
                            <div class="stat-header">
                                <i class="fas fa-users stat-icon-large"></i>
                                <div class="stat-label-group">
                                    <div class="stat-label">Total Warga</div>
                                    <div class="stat-value">{{ number_format($totalWarga) }}</div>
                                </div>
                            </div>
                            <div class="stat-footer">
                                <span class="stat-badge badge-info">
                                    <i class="fas fa-user-check"></i>
                                    Warga Terdaftar
                                </span>
                            </div>
                        </div>

                        <!-- Total Tagihan -->
                        <div class="stat-item">
                            <div class="stat-header">
                                <i class="fas fa-file-invoice stat-icon-large"></i>
                                <div class="stat-label-group">
                                    <div class="stat-label">Total Tagihan</div>
                                    <div class="stat-value">{{ number_format($totalTagihan) }}</div>
                                </div>
                            </div>
                            <div class="stat-footer">
                                <span class="stat-badge badge-success">
                                    <i class="fas fa-check-double"></i>
                                    Terbayar: {{ number_format($tagihanBulanIni) }} orang
                                </span>
                            </div>
                        </div>

                        <!-- Pembayaran Lunas -->
                        <div class="stat-item">
                            <div class="stat-header">
                                <i class="fas fa-check-circle stat-icon-large"></i>
                                <div class="stat-label-group">
                                    <div class="stat-label">Total Lunas</div>
                                    <div class="stat-value">{{ number_format($totalPembayaran) }}</div>
                                </div>
                            </div>
                            <div class="stat-footer">
                                <span class="stat-badge badge-success">
                                    <i class="fas fa-percentage"></i>
                                    Tingkat Lunas: {{ $tingkatLunas }}%
                                </span>
                            </div>
                        </div>

                        <!-- Total RT -->
                        <div class="stat-item">
                            <div class="stat-header">
                                <i class="fas fa-home stat-icon-large"></i>
                                <div class="stat-label-group">
                                    <div class="stat-label">Total RT</div>
                                    <div class="stat-value">{{ number_format($totalRt) }}</div>
                                </div>
                            </div>
                            <div class="stat-footer">
                                <span class="stat-badge badge-info">
                                    <i class="fas fa-info-circle"></i>
                                    RT Terdaftar
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================
             GRID CHART
        ===================== -->
        <div class="row mt-4">

            <!-- Chart 1: Pembayaran vs Tunggakan -->
            <div class="col-lg-8 col-md-12 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">
                                <i class="fas fa-chart-line"></i>
                                Pembayaran vs Tunggakan per Periode
                            </div>
                            <div class="chart-subtitle">Data pembayaran dan tunggakan 6 bulan terakhir</div>
                        </div>
                        {{-- ✅ DOWNLOAD + EXPAND BUTTONS --}}
                        <div class="chart-actions">
                            <button class="download-btn" onclick="downloadChart('payment')">
                                <i class="fas fa-download"></i>
                                <span>Download</span>
                            </button>
                            <button class="expand-btn" onclick="expandChart('payment')">
                                <i class="fas fa-expand"></i>
                                <span>Perluas</span>
                            </button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="paymentChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Warga berdasarkan Gender -->
            <div class="col-lg-4 col-md-12 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">
                                <i class="fas fa-chart-pie"></i>
                                Warga berdasarkan Gender
                            </div>
                            <div class="chart-subtitle">Distribusi warga laki-laki dan perempuan</div>
                        </div>
                        {{-- ✅ DOWNLOAD + EXPAND BUTTONS --}}
                        <div class="chart-actions">
                            <button class="download-btn" onclick="downloadChart('gender')">
                                <i class="fas fa-download"></i>
                                <span>Download</span>
                            </button>
                            <button class="expand-btn" onclick="expandChart('gender')">
                                <i class="fas fa-expand"></i>
                                <span>Perluas</span>
                            </button>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="genderChart"></canvas>
                    </div>
                    <div class="chart-legend">
                        <div class="legend-item">
                            <div class="legend-color" style="background: #3498db;"></div>
                            <span>Laki-laki: {{ $totalLakiLaki }}</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #e74c3c;"></div>
                            <span>Perempuan: {{ $totalPerempuan }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart 3: Statistik per RT -->
            <div class="col-lg-12 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">
                                <i class="fas fa-home"></i>
                                Statistik per RT
                            </div>
                            <div class="chart-subtitle">Data warga, pembayaran, dan tunggakan periode {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedPeriode)->translatedFormat('F Y') }}</div>
                        </div>
                        {{-- ✅ DOWNLOAD + EXPAND BUTTONS --}}
                        <div class="chart-actions">
                            <button class="download-btn" onclick="downloadChart('rtStats')">
                                <i class="fas fa-download"></i>
                                <span>Download</span>
                            </button>
                            <button class="expand-btn" onclick="expandChart('rtStats')">
                                <i class="fas fa-expand"></i>
                                <span>Perluas</span>
                            </button>
                        </div>
                    </div>
                    <div class="chart-container" style="height: 400px;">
                        <canvas id="rtStatsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- ✅ CHART 4: TOP 10 WARGA RAJIN (TROPHY WITH NUMBER - NO BLUR) -->
            <div class="col-lg-12 mb-4">
                <div class="top-warga-container">
                    <div class="chart-header">
                        <div>
                            <div class="chart-title">
                                <i class="fas fa-trophy"></i>
                                Top 10 Warga Paling Rajin Bayar
                            </div>
                            <div class="chart-subtitle">Warga dengan pembayaran paling konsisten sepanjang waktu</div>
                        </div>
                    </div>
                    
                    <div class="top-warga-list">
                        @forelse($topWarga as $index => $warga)
                        <div class="top-warga-item">
                            <div class="rank {{ $index + 1 <= 3 ? 'rank-medal' : 'rank-normal' }}">
                                @if($index + 1 === 1)
                                    <div class="trophy-container trophy-gold">
                                        <i class="fas fa-trophy"></i>
                                        <span class="trophy-number">1</span>
                                    </div>
                                @elseif($index + 1 === 2)
                                    <div class="trophy-container trophy-silver">
                                        <i class="fas fa-trophy"></i>
                                        <span class="trophy-number">2</span>
                                    </div>
                                @elseif($index + 1 === 3)
                                    <div class="trophy-container trophy-bronze">
                                        <i class="fas fa-trophy"></i>
                                        <span class="trophy-number">3</span>
                                    </div>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            <div class="warga-info">
                                <strong>{{ $warga->nama_lengkap }}</strong>
                                <span>{{ $warga->alamat }} - {{ $warga->rt_name }}</span>
                            </div>
                            <div class="warga-stat">
                                <span class="badge-success">
                                    <i class="fas fa-check-circle"></i>
                                    {{ $warga->total_lunas }} bulan lunas
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state" style="padding: 40px; text-align: center;">
                            <i class="fas fa-inbox" style="font-size: 48px; color: #ddd; margin-bottom: 15px;"></i>
                            <p style="color: #7f8c8d;">Belum ada data pembayaran</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- =====================
     FULLSCREEN MODALS
===================== -->
<!-- Payment Chart Fullscreen -->
<div id="paymentFullscreen" class="chart-fullscreen">
    <div class="fullscreen-header">
        <div class="fullscreen-title">
            <i class="fas fa-chart-line"></i>
            Pembayaran vs Tunggakan per Periode
        </div>
        <button class="close-fullscreen" onclick="closeFullscreen('payment')">
            <i class="fas fa-times"></i>
            Tutup
        </button>
    </div>
    <div class="fullscreen-content">
        <div class="fullscreen-chart-container">
            <canvas id="paymentChartFull"></canvas>
        </div>
    </div>
</div>

<!-- Gender Chart Fullscreen -->
<div id="genderFullscreen" class="chart-fullscreen">
    <div class="fullscreen-header">
        <div class="fullscreen-title">
            <i class="fas fa-chart-pie"></i>
            Warga berdasarkan Gender
        </div>
        <button class="close-fullscreen" onclick="closeFullscreen('gender')">
            <i class="fas fa-times"></i>
            Tutup
        </button>
    </div>
    <div class="fullscreen-content">
        <div class="fullscreen-chart-container">
            <canvas id="genderChartFull"></canvas>
        </div>
    </div>
</div>

<!-- RT Stats Chart Fullscreen -->
<div id="rtStatsFullscreen" class="chart-fullscreen">
    <div class="fullscreen-header">
        <div class="fullscreen-title">
            <i class="fas fa-home"></i>
            Statistik per RT
        </div>
        <button class="close-fullscreen" onclick="closeFullscreen('rtStats')">
            <i class="fas fa-times"></i>
            Tutup
        </button>
    </div>
    <div class="fullscreen-content">
        <div class="fullscreen-chart-container">
            <canvas id="rtStatsChartFull"></canvas>
        </div>
    </div>
</div>

<!-- ✅ LOADING OVERLAY -->
<div id="loadingOverlay" class="loading-overlay" style="display: none;">
    <div class="spinner">
        <i class="fas fa-circle-notch"></i>
        <h3>Memuat Data...</h3>
        <p>Mohon tunggu sebentar</p>
    </div>
</div>
<!-- Flatpickr CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // =============================================
    // LOADING FUNCTIONS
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

    // =============================================
    // TOAST NOTIFICATION
    // =============================================
    function showToastNotification(message, type = 'success') {
        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed;
            top: 80px;
            right: 20px;
            background: ${type === 'success' ? 'linear-gradient(135deg, #28a745, #20893b)' : 'linear-gradient(135deg, #dc3545, #c82333)'};
            color: white;
            padding: 16px 24px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
            animation: slideInRight 0.3s ease;
        `;
        
        toast.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}" style="font-size: 20px;"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }

    // Toast animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
// =============================================
// DOWNLOAD CHART - FINAL PERFECT VERSION
// =============================================
function downloadChart(chartType) {
    let chart, filename, title, subtitle, legendData = [];
    
    // Pilih chart yang mau didownload
    if (chartType === 'payment') {
        chart = paymentChart;
        filename = 'Pembayaran-vs-Tunggakan';
        title = 'Pembayaran vs Tunggakan per Periode';
        subtitle = 'Data pembayaran dan tunggakan 6 bulan terakhir';
        
        legendData = [
            { 
                color: '#28a745', 
                label: 'Total Pembayaran', 
                value: 'Rp ' + paymentData.reduce((sum, item) => sum + item.payment, 0).toLocaleString('id-ID') 
            },
            { 
                color: '#dc3545', 
                label: 'Total Tunggakan', 
                value: 'Rp ' + paymentData.reduce((sum, item) => sum + item.debt, 0).toLocaleString('id-ID') 
            }
        ];
        
    } else if (chartType === 'gender') {
        chart = genderChart;
        filename = 'Distribusi-Gender-Warga';
        title = 'Warga berdasarkan Gender';
        subtitle = 'Distribusi warga laki-laki dan perempuan';
        
        const totalWarga = genderData.male + genderData.female;
        const malePercent = ((genderData.male / totalWarga) * 100).toFixed(1);
        const femalePercent = ((genderData.female / totalWarga) * 100).toFixed(1);
        
        legendData = [
            { 
                color: '#3498db', 
                label: 'Laki-laki', 
                value: genderData.male + ' orang (' + malePercent + '%)' 
            },
            { 
                color: '#e74c3c', 
                label: 'Perempuan', 
                value: genderData.female + ' orang (' + femalePercent + '%)' 
            },
            { 
                color: '#666666', 
                label: 'Total Warga', 
                value: totalWarga + ' orang', 
                isBold: true 
            }
        ];
        
    } else if (chartType === 'rtStats') {
        chart = rtStatsChart;
        filename = 'Statistik-Per-RT';
        title = 'Statistik per RT';
        subtitle = 'Data warga, pembayaran, dan tunggakan periode {{ \Carbon\Carbon::createFromFormat("Y-m", $selectedPeriode)->translatedFormat("F Y") }}';
        
        const totalWarga = rtStatsData.reduce((sum, item) => sum + item.total_warga, 0);
        const totalPembayaran = rtStatsData.reduce((sum, item) => sum + item.total_pembayaran, 0);
        const totalTunggakan = rtStatsData.reduce((sum, item) => sum + item.total_tunggakan, 0);
        
        legendData = [
            { 
                color: '#3498db', 
                label: 'Total Warga', 
                value: totalWarga + ' orang' 
            },
            { 
                color: '#28a745', 
                label: 'Total Pembayaran', 
                value: 'Rp ' + totalPembayaran.toLocaleString('id-ID') 
            },
            { 
                color: '#dc3545', 
                label: 'Total Tunggakan', 
                value: 'Rp ' + totalTunggakan.toLocaleString('id-ID') 
            }
        ];
    }
    
    if (!chart) {
        showToastNotification('Chart belum ter-load!', 'error');
        return;
    }
    
    // Ambil chart sebagai base64
    const chartImage = chart.toBase64Image();
    
    // Buat canvas baru
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    
    // ✅ UKURAN CANVAS - DIPERBAIKI
    const chartWidth = chart.width;
    const chartHeight = chart.height;
    const headerHeight = 150;
    const chartTopPadding = 40; // ✅ Padding atas chart (jarak dari header)
    const legendHeight = (legendData.length * 32) + 60; // ✅ Ditambah dari 50 → 60
    const footerHeight = 110; // ✅ Ditambah dari 100 → 110
    const horizontalPadding = 80;
    
    const minWidth = 1000;
    const calculatedWidth = chartWidth + (horizontalPadding * 2);
    canvas.width = Math.max(minWidth, calculatedWidth);
    
    // ✅ Total height dengan padding tambahan
    canvas.height = headerHeight + chartTopPadding + chartHeight + legendHeight + footerHeight;
    
    // Background putih
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    
    // ==================== HEADER ====================
    const gradient = ctx.createLinearGradient(0, 0, canvas.width, headerHeight);
    gradient.addColorStop(0, '#667eea');
    gradient.addColorStop(1, '#764ba2');
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, canvas.width, headerHeight);
    
    // Logo/Icon
    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 52px Arial';
    ctx.fillText('📊', 50, 75);
    
    // Title
    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 36px Arial';
    ctx.textAlign = 'left';
    const maxTitleWidth = canvas.width - 180;
    ctx.fillText(title, 130, 65, maxTitleWidth);
    
    // Subtitle
    ctx.font = '19px Arial';
    ctx.fillStyle = 'rgba(255, 255, 255, 0.95)';
    ctx.fillText(subtitle, 130, 95, maxTitleWidth);
    
    // Tanggal generate
    const now = new Date();
    const dateString = now.toLocaleDateString('id-ID', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    ctx.font = '17px Arial';
    ctx.fillStyle = 'rgba(255, 255, 255, 0.88)';
    ctx.fillText('Digenerate: ' + dateString, 130, 125);
    
    // ==================== CHART IMAGE ====================
    const img = new Image();
    img.onload = function() {
        // ✅ Chart di center dengan padding dari header
        const chartX = (canvas.width - chartWidth) / 2;
        const chartY = headerHeight + chartTopPadding; // ✅ Ada jarak dari header
        ctx.drawImage(img, chartX, chartY, chartWidth, chartHeight);
        
        // ==================== LEGEND SECTION ====================
        const legendStartY = chartY + chartHeight + 40; // ✅ Jarak dari chart
        
        // Judul Legend
        ctx.fillStyle = '#2c3e50';
        ctx.font = 'bold 18px Arial';
        ctx.textAlign = 'left';
        ctx.fillText('Keterangan:', 80, legendStartY);
        
        // Hitung lebar maksimal label untuk posisi value
        let maxLabelWidth = 0;
        legendData.forEach(item => {
            ctx.font = item.isBold ? 'bold 16px Arial' : '15px Arial';
            const labelWidth = ctx.measureText(item.label).width;
            if (labelWidth > maxLabelWidth) {
                maxLabelWidth = labelWidth;
            }
        });
        
        const valueXPosition = 80 + 40 + maxLabelWidth + 50;
        
        // Gambar setiap legend item
        legendData.forEach((item, index) => {
            const yPos = legendStartY + 35 + (index * 32);
            const leftMargin = 80;
            
            // Color box
            ctx.fillStyle = item.color;
            ctx.fillRect(leftMargin, yPos - 14, 24, 24);
            
            // Border box
            ctx.strokeStyle = '#adb5bd';
            ctx.lineWidth = 1.5;
            ctx.strokeRect(leftMargin, yPos - 14, 24, 24);
            
            // Label
            ctx.fillStyle = item.isBold ? '#212529' : '#495057';
            ctx.font = item.isBold ? 'bold 16px Arial' : '15px Arial';
            ctx.textAlign = 'left';
            ctx.fillText(item.label, leftMargin + 40, yPos + 5);
            
            // Value dekat ke label
            ctx.fillStyle = item.isBold ? '#212529' : '#343a40';
            ctx.font = item.isBold ? 'bold 16px Arial' : 'bold 15px Arial';
            ctx.textAlign = 'left';
            ctx.fillText(item.value, valueXPosition, yPos + 5);
        });
        
        // ==================== FOOTER ====================
        const footerStartY = legendStartY + legendHeight - 10;
        
        // Garis pemisah
        ctx.strokeStyle = '#dee2e6';
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(80, footerStartY);
        ctx.lineTo(canvas.width - 80, footerStartY);
        ctx.stroke();
        
        // Footer text
        ctx.fillStyle = '#495057';
        ctx.font = 'bold 16px Arial';
        ctx.textAlign = 'left';
        ctx.fillText('E-PAMSIMAS - Sistem Layanan Air Bersih Masyarakat', 80, footerStartY + 35);
        
        ctx.font = '14px Arial';
        ctx.fillStyle = '#6c757d';
        ctx.fillText('PAMSIMAS Desa Bagan Melibur, RW 03, Dusun 03', 80, footerStartY + 60);
        
        // Watermark kanan bawah
        ctx.font = 'italic 13px Arial';
        ctx.fillStyle = '#adb5bd';
        ctx.textAlign = 'right';
        ctx.fillText('Generated by E-PAMSIMAS Dashboard', canvas.width - 80, footerStartY + 60);
        
        // ==================== DOWNLOAD ====================
        const timestamp = now.toISOString().slice(0, 10);
        const link = document.createElement('a');
        link.download = `${filename}_${timestamp}.png`;
        link.href = canvas.toDataURL('image/png', 1.0);
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showToastNotification('Chart berhasil didownload!', 'success');
    };
    
    img.onerror = function() {
        showToastNotification('Gagal membuat chart!', 'error');
    };
    
    img.src = chartImage;
}


    // =============================================
    // INISIALISASI FLATPICKR + LOADING
    // =============================================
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
                // ✅ TAMPILKAN LOADING
                showLoading();
                
                // Update hidden input
                document.getElementById('periodeHidden').value = dateStr;
                
                // Format tampilan
                const date = new Date(dateStr + '-01');
                const options = { year: 'numeric', month: 'long' };
                instance.input.value = date.toLocaleDateString('id-ID', options);
                
                // AUTO SUBMIT FORM
                document.getElementById('periodeForm').submit();
            },
            onReady: function(selectedDates, dateStr, instance) {
                const date = new Date(dateStr + '-01');
                const options = { year: 'numeric', month: 'long' };
                instance.input.value = date.toLocaleDateString('id-ID', options);
            }
        });
    });

    // =============================================
    // DATA DARI CONTROLLER
    // =============================================
    const paymentData = @json($chartPaymentData);
    const genderData = {
        male: {{ $totalLakiLaki }},
        female: {{ $totalPerempuan }}
    };
    const rtStatsData = @json($rtStats);

    // Store chart instances
    let paymentChart, genderChart, rtStatsChart;
    let paymentChartFull, genderChartFull, rtStatsChartFull;

    // =============================================
    // CHART CONFIGURATIONS
    // =============================================
    const paymentChartConfig = {
        type: 'line',
        data: {
            labels: paymentData.map(item => item.period),
            datasets: [
                {
                    label: 'Total Pembayaran',
                    data: paymentData.map(item => item.payment),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#28a745',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                },
                {
                    label: 'Total Tunggakan',
                    data: paymentData.map(item => item.debt),
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#dc3545',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                        font: {
                            size: 13,
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(context.parsed.y);
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) {
                                return 'Rp ' + (value / 1000000) + 'jt';
                            }
                            return 'Rp ' + (value / 1000) + 'rb';
                        },
                        font: {
                            size: 12
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            }
        }
    };

    const genderChartConfig = {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [genderData.male, genderData.female],
                backgroundColor: [
                    '#3498db',
                    '#e74c3c'
                ],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed + ' orang (' + percentage + '%)';
                        }
                    }
                }
            },
            cutout: '65%'
        }
    };

    const rtStatsChartConfig = {
        type: 'bar',
        data: {
            labels: rtStatsData.map(item => item.name),
            datasets: [
                {
                    label: 'Total Warga',
                    data: rtStatsData.map(item => item.total_warga),
                    backgroundColor: 'rgba(52, 152, 219, 0.8)',
                    borderColor: '#3498db',
                    borderWidth: 2,
                    borderRadius: 8,
                    barPercentage: 0.7
                },
                {
                    label: 'Total Pembayaran',
                    data: rtStatsData.map(item => item.total_pembayaran / 1000),
                    backgroundColor: 'rgba(40, 167, 69, 0.8)',
                    borderColor: '#28a745',
                    borderWidth: 2,
                    borderRadius: 8,
                    barPercentage: 0.7
                },
                {
                    label: 'Total Tunggakan',
                    data: rtStatsData.map(item => item.total_tunggakan / 1000),
                    backgroundColor: 'rgba(220, 53, 69, 0.8)',
                    borderColor: '#dc3545',
                    borderWidth: 2,
                    borderRadius: 8,
                    barPercentage: 0.7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                        font: {
                            size: 13,
                            weight: '600'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (label.includes('Warga')) {
                                label += context.parsed.y + ' orang';
                            } else {
                                const value = context.parsed.y * 1000;
                                label += new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0
                                }).format(value);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        font: {
                            size: 12
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                }
            }
        }
    };

    // =============================================
    // INITIALIZE CHARTS
    // =============================================
    document.addEventListener('DOMContentLoaded', function() {
        // Normal charts
        paymentChart = new Chart(document.getElementById('paymentChart').getContext('2d'), paymentChartConfig);
        genderChart = new Chart(document.getElementById('genderChart').getContext('2d'), genderChartConfig);
        rtStatsChart = new Chart(document.getElementById('rtStatsChart').getContext('2d'), rtStatsChartConfig);
    });

    // =============================================
    // FULLSCREEN FUNCTIONS
    // =============================================
    function expandChart(chartType) {
        const fullscreenId = chartType + 'Fullscreen';
        const canvasId = chartType + 'ChartFull';
        
        document.getElementById(fullscreenId).classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Initialize fullscreen chart
        setTimeout(() => {
            if (chartType === 'payment') {
                paymentChartFull = new Chart(document.getElementById(canvasId).getContext('2d'), paymentChartConfig);
            } else if (chartType === 'gender') {
                genderChartFull = new Chart(document.getElementById(canvasId).getContext('2d'), genderChartConfig);
            } else if (chartType === 'rtStats') {
                rtStatsChartFull = new Chart(document.getElementById(canvasId).getContext('2d'), rtStatsChartConfig);
            }
        }, 100);
    }

    function closeFullscreen(chartType) {
        const fullscreenId = chartType + 'Fullscreen';
        
        document.getElementById(fullscreenId).classList.remove('active');
        document.body.style.overflow = 'auto';
        
        // Destroy fullscreen chart
        if (chartType === 'payment' && paymentChartFull) {
            paymentChartFull.destroy();
        } else if (chartType === 'gender' && genderChartFull) {
            genderChartFull.destroy();
        } else if (chartType === 'rtStats' && rtStatsChartFull) {
            rtStatsChartFull.destroy();
        }
    }

    // Close fullscreen with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.chart-fullscreen.active').forEach(function(el) {
                const chartType = el.id.replace('Fullscreen', '');
                closeFullscreen(chartType);
            });
        }
    });
</script>
@endsection
