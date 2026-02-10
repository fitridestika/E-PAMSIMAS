<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\WargaController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\RtController as AdminRtController;
use App\Http\Controllers\Admin\PemberitahuanController;
use App\Http\Controllers\Admin\PemasanganBaruController;
use App\Http\Controllers\Admin\PengaduanWargaController;
use App\Http\Controllers\Admin\LaporanKeuanganController;
use App\Http\Controllers\Rt\RtController;
use App\Http\Controllers\Rt\WargaController as RtWargaController;
use App\Http\Controllers\RT\PembayaranController;
use App\Http\Controllers\Auth\RTLoginController;

// =====================
// Guest Routes
// =====================
Route::group(['middleware' => 'guest'], function () {
    Route::get('/', function () {
        return view('welcome');
    });
    
    Route::post('/post-login', [AuthController::class, 'login'])->name('post.login');
});

// =====================
// Admin Routes
// =====================
Route::group(['middleware' => 'admin'], function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin-logout', [AuthController::class, 'admin_logout'])->name('admin.logout');

    //ganti password
    Route::post('/admin/change-password', [AdminController::class, 'changePassword'])->name('admin.change.password');

    // Warga Routes 
    Route::get('/admin/warga', [WargaController::class, 'index'])->name('admin.warga.index');
    Route::get('/admin/warga/create', [WargaController::class, 'create'])->name('admin.warga.create'); // ✅ Specific route DULUAN
    Route::post('/admin/warga', [WargaController::class, 'store'])->name('admin.warga.store');

    Route::get('/admin/warga/{id}/formulir', [WargaController::class, 'downloadPdf'])->name('admin.warga.formulir'); // ✅ Ganti nama juga
    Route::get('/admin/warga/{id}/edit', [WargaController::class, 'edit'])->name('admin.warga.edit');
    
    Route::get('/admin/warga/{id}', [WargaController::class, 'show'])->name('admin.warga.show');
    Route::put('/admin/warga/{id}', [WargaController::class, 'update'])->name('admin.warga.update');
    Route::delete('/admin/warga/{id}', [WargaController::class, 'destroy'])->name('admin.warga.destroy'); // ✅ Sekarang tidak bentrok

    // Pembayaran
    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('admin.pembayaran.index');
    Route::get('/admin/pembayaran/riwayat/{warga_id}', [AdminPembayaranController::class, 'riwayat'])->name('admin.pembayaran.riwayat');

    // Route untuk Data RT
    Route::get('/admin/rt', [AdminRtController::class, 'index'])->name('admin.rt.index');
    Route::post('/admin/rt', [AdminRtController::class, 'store'])->name('admin.rt.store');
    Route::put('/admin/rt/{id}', [AdminRtController::class, 'update'])->name('admin.rt.update');
    Route::delete('/admin/rt/{id}', [AdminRtController::class, 'destroy'])->name('admin.rt.destroy');

     // Route Laporan dan Surat Peringatan 
    Route::get('/admin/pembayaran/laporan', [AdminPembayaranController::class, 'generateLaporan'])->name('admin.pembayaran.laporan');
    
    // Surat peringatan links (PDF per warga, download satuan)
    Route::get('/admin/pembayaran/peringatan-links', [AdminPembayaranController::class, 'generateSuratPeringatanLinks'])->name('admin.pembayaran.peringatan-links');


    // Download file PDF satu per satu hasil generate
    Route::get('/admin/pembayaran/download-peringatan/{filename}', function ($filename) {
        $path = storage_path('app/public/surat-peringatan/' . $filename);
        if (file_exists($path)) {
            return response()->download($path);
        }
        abort(404);
    })->name('admin.pembayaran.download-peringatan');

    // Pemberitahuan
    Route::get('/admin/pemberitahuan', [PemberitahuanController::class, 'index'])->name('admin.pemberitahuan.index');
    Route::post('/admin/pemberitahuan', [PemberitahuanController::class, 'store'])->name('admin.pemberitahuan.store');
    Route::get('/admin/pemberitahuan/{id}', [PemberitahuanController::class, 'show'])->name('admin.pemberitahuan.show');
    Route::put('/admin/pemberitahuan/{id}', [PemberitahuanController::class, 'update'])->name('admin.pemberitahuan.update');
    Route::delete('/admin/pemberitahuan/{id}', [PemberitahuanController::class, 'destroy'])->name('admin.pemberitahuan.destroy');
    Route::get('/admin/pemberitahuan/{id}/statistik', [PemberitahuanController::class, 'statistik'])->name('admin.pemberitahuan.statistik');
    // Route manual untuk trigger cronjob/jatuh tempo dari admin
    Route::post('/admin/pemberitahuan/generate-jatuh-tempo', [PemberitahuanController::class, 'generateJatuhTempo'])
    ->name('admin.pemberitahuan.generate-jatuh-tempo');


     // pemasangan baru
    Route::get('/admin/pemasangan-baru', [PemasanganBaruController::class, 'index'])->name('admin.pemasangan-baru.index');
    Route::get('/admin/pemasangan-baru/{id}', [PemasanganBaruController::class, 'show'])->name('admin.pemasangan-baru.show');
    Route::post('/admin/pemasangan-baru/{id}/verifikasi', [PemasanganBaruController::class, 'verifikasi'])->name('admin.pemasangan-baru.verifikasi');
    Route::delete('/admin/pemasangan-baru/{id}', [PemasanganBaruController::class, 'destroy'])
    ->name('admin.pemasangan-baru.destroy');
    
    // Route Pengaduan Warga
    Route::get('pengaduan-warga', [PengaduanWargaController::class, 'index'])
        ->name('admin.pengaduan-warga.index');
    
    Route::get('pengaduan-warga/{id}', [PengaduanWargaController::class, 'show'])
        ->name('admin.pengaduan-warga.show');
    
    Route::post('pengaduan-warga/{id}/tanggapi', [PengaduanWargaController::class, 'tanggapi'])
        ->name('admin.pengaduan-warga.tanggapi');
    
    Route::delete('pengaduan-warga/{id}', [PengaduanWargaController::class, 'destroy'])
        ->name('admin.pengaduan-warga.destroy');

    // =====================
    // Laporan Keuangan Routes
    // =====================
        // Halaman Laporan Keuangan
        Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])
            ->name('admin.laporan-keuangan');
        
        // Export Laporan       
        Route::get('/laporan-keuangan/export-pdf', [LaporanKeuanganController::class, 'exportPdf'])->name('admin.laporan-keuangan.export-pdf');
        
        Route::get('/laporan-keuangan/export-csv', [LaporanKeuanganController::class, 'exportCsv'])
        ->name('admin.laporan-keuangan.export-csv');

        // Tambah Pengeluaran
        Route::post('/pengeluaran', [LaporanKeuanganController::class, 'storePengeluaran'])
            ->name('admin.pengeluaran.store');
        
        // Update Pengeluaran
        Route::put('/pengeluaran/{id}', [LaporanKeuanganController::class, 'updatePengeluaran'])
            ->name('admin.pengeluaran.update');
        
        // Hapus Pengeluaran
        Route::delete('/pengeluaran/{id}', [LaporanKeuanganController::class, 'destroyPengeluaran'])
            ->name('admin.pengeluaran.destroy');

    // =====================
    // BACKUP DATABASE ROUTES 
    // =====================
    
    // Route BUAT backup manual
    Route::get('/admin/backup', function() {
        try {
            \Artisan::call('backup:run', ['--only-db' => true]);
            return redirect()->back()->with('success', 'Backup database berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Backup gagal: ' . $e->getMessage());
        }
    })->name('admin.backup.create');
    
   // Route DOWNLOAD backup
Route::get('/admin/backup/download', function() {
    try {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = \Storage::disk('local');
        $backupName = config('backup.backup.name');
        $files = $disk->files($backupName);
        
        if (empty($files)) {
            return redirect()->back()->with('error', 'Belum ada file backup. Silakan buat backup terlebih dahulu.');
        }
        
        // Ambil file backup terbaru
        $latestFile = collect($files)->sortByDesc(function($file) use ($disk) {
            return $disk->lastModified($file);
        })->first();
        
        return $disk->download($latestFile);
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Download gagal: ' . $e->getMessage());
    }
})->name('admin.backup.download');


    });

    // =========
    // RT Routes 
    // =========

    // RT Login (Guest - tanpa middleware)
    Route::get('/rt-login', [RTLoginController::class, 'showLoginForm'])->name('rt.login');
    Route::post('/rt-post-login', [RTLoginController::class, 'login'])->name('rt.login.post');

    // RT Protected Routes (dengan middleware auth:rt)
    Route::group(['middleware' => 'auth:rt'], function () {
        // Logout
    Route::get('/rt-logout', [RTLoginController::class, 'logout'])->name('rt.logout');
    
    // Dashboard
    Route::get('/rt/dashboard', [RtController::class, 'dashboard'])->name('rt.dashboard');

    // Warga
    Route::get('/rt/warga', [RtWargaController::class, 'index'])->name('rt.warga.index');
    Route::get('/rt/warga/{id}', [PembayaranController::class, 'show'])->name('rt.warga.show');

    // Pembayaran
    Route::get('/rt/pembayaran', [PembayaranController::class, 'index'])->name('rt.pembayaran.index');
    Route::post('/rt/pembayaran/store', [PembayaranController::class, 'store'])->name('rt.pembayaran.store');
    Route::post('/rt/pembayaran/update-status', [PembayaranController::class, 'updateStatus'])->name('rt.pembayaran.update-status');
    Route::get('/rt/pembayaran/riwayat/{warga_id}', [PembayaranController::class, 'riwayat'])->name('rt.pembayaran.riwayat');
    Route::get('/pembayaran/belum-lunas', [PembayaranController::class, 'getBelumLunas'])->name('rt.pembayaran.belum-lunas');
    Route::get('/rt/warga/lunas', [PembayaranController::class, 'getLunas'])->name('rt.warga.lunas');
    Route::post('/rt/pembayaran/cancel', [PembayaranController::class, 'cancelPembayaran'])->name('rt.pembayaran.cancel');

    
});