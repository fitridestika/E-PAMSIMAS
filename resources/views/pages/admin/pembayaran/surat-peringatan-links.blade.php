@extends('layouts.admin.main')
@section('title', 'Download Surat Peringatan')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="page-header">
            <h1>
                <i class="fas fa-exclamation-triangle"></i>
                Daftar Surat Peringatan {{ $rt }}
            </h1>
            <div class="breadcrumb-custom">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <span>/</span>
                <a href="{{ route('admin.pembayaran.index') }}">Pembayaran</a>
                <span>/</span>
                <span>Unduh Surat Peringatan</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Include fragment untuk konten --}}
        @include('pages.admin.pembayaran.partials.surat-peringatan-table', [
            'rt' => $rt,
            'listSurat' => $listSurat
        ])

        <div class="mt-4">
            <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Data Pembayaran
            </a>
        </div>
    </section>
</div>

<style>
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-top: 25px;
    }
    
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
    }
    
    .modern-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .modern-table tbody tr:hover {
        background: linear-gradient(to right, #f8f9ff, #ffffff);
    }
    
    .modern-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 14px;
        border: none;
    }
    
    .cell-no {
        font-weight: 600;
        color: #6c757d;
        text-align: center;
    }
    
    .cell-rt {
        text-align: center;
    }
    
    @media print {
        .modern-table, tbody, tr, td, thead, th {
            page-break-inside: avoid !important;
            page-break-after: auto !important;
        }
        body {
            margin: 10mm 10mm 10mm 10mm;
            font-size: 12pt;
            line-height: 1.4;
        }
        .btn, a {
            display: none !important;
        }
        .breadcrumb-custom, .page-header, .action-bar {
            display: none !important;
        }
    }
</style>

@endsection