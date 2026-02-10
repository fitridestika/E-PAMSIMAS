<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanKeuanganController extends Controller
{
    /**
     * Halaman Index - Laporan Keuangan
     */
public function index(Request $request)
{
    $periode = $request->periode ?? date('Y-m');
    
    // ✅ Ambil SEMUA RT dari database
    $allRts = Rt::orderBy('id')->get();
    
    // ✅ Ambil data pembayaran LUNAS untuk periode ini
    $pembayaran = Pembayaran::with(['warga.rt'])
        ->where('periode', $periode)
        ->where('status', 'lunas')
        ->get();
    
    // ✅ Group pembayaran by RT ID
    $pembayaranByRT = $pembayaran->groupBy(function($item) {
        return $item->warga ? $item->warga->rt_id : null;
    });
    
    // ✅ Build data pemasukan per RT (SEMUA RT MUNCUL)
    $detailPemasukanPerRT = [];
    $totalPemasukanBulan = 0;
    $totalWargaBelumLunasSemuaRT = 0; // ✅ BARU
    $totalIuranBelumBayar = 0; // ✅ BARU
    $iuranPerWarga = 30000; // ✅ BARU
    
    foreach ($allRts as $rt) {
        $pembayaranRT = $pembayaranByRT->get($rt->id, collect());
        $jumlahWargaLunas = $pembayaranRT->count();
        $totalRT = $pembayaranRT->sum('jumlah');
        
        // ✅ Hitung total warga di RT ini
        $totalWargaRT = \App\Models\Warga::where('rt_id', $rt->id)->count();
        
        // ✅ Hitung warga yang belum lunas
        $jumlahWargaBelumLunas = $totalWargaRT - $jumlahWargaLunas;
        
        // ✅ Hitung total iuran yang belum dibayar per RT
        $iuranBelumBayarRT = $jumlahWargaBelumLunas * $iuranPerWarga;
        
        // ✅ TAMBAHKAN SEMUA RT, BAHKAN YANG BELUM BAYAR (Rp 0)
        $detailPemasukanPerRT[] = [
            'rt_id' => $rt->id,
            'rt_name' => $rt->name ?? "RT " . str_pad($rt->id, 2, '0', STR_PAD_LEFT),
            'jumlah_warga_lunas' => $jumlahWargaLunas,
            'jumlah_warga_belum_lunas' => $jumlahWargaBelumLunas, // ✅ BARU
            'iuran_belum_bayar' => $iuranBelumBayarRT, // ✅ BARU
            'total' => $totalRT
        ];
        
        $totalPemasukanBulan += $totalRT;
        $totalWargaBelumLunasSemuaRT += $jumlahWargaBelumLunas; // ✅ BARU
        $totalIuranBelumBayar += $iuranBelumBayarRT; // ✅ BARU
    }
    
    // Ambil data pengeluaran detail per tanggal
    $pengeluaran = Pengeluaran::where('periode', $periode)
        ->orderBy('tanggal', 'asc')
        ->get();
        
    $pengeluaranPerTanggal = $pengeluaran->groupBy(function($item) {
        return $item->tanggal->format('Y-m-d');
    });
    
    $totalPengeluaranBulan = $pengeluaran->sum('jumlah');
    
    // ✅ Build data laporan
    $laporan = [];
    $saldoBerjalan = 0;
    
    // ✅ BARIS PERTAMA: Total Pemasukan Bulan Ini (selalu tampil, bahkan 0)
    $saldoBerjalan = $totalPemasukanBulan;
    
    $laporan[] = [
        'tanggal' => $periode . '-01',
        'tipe' => 'pemasukan',
        'pemasukan' => $detailPemasukanPerRT,
        'total_pemasukan' => $totalPemasukanBulan,
        'pengeluaran' => [],
        'total_pengeluaran' => 0,
        'saldo' => $saldoBerjalan
    ];
    
    // ✅ BARIS BERIKUTNYA: Pengeluaran per tanggal
    foreach ($pengeluaranPerTanggal as $tanggal => $dataPengeluaran) {
        $detailPengeluaran = [];
        $totalPengeluaran = 0;
        
        foreach ($dataPengeluaran as $item) {
            $detailPengeluaran[] = [
                'keterangan' => $item->keterangan,
                'jumlah' => $item->jumlah,
                'catatan' => $item->catatan
            ];
            
            $totalPengeluaran += $item->jumlah;
        }
        
        $saldoBerjalan = $saldoBerjalan - $totalPengeluaran;
        
        $laporan[] = [
            'tanggal' => $tanggal,
            'tipe' => 'pengeluaran',
            'pemasukan' => [],
            'total_pemasukan' => 0,
            'pengeluaran' => $detailPengeluaran,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo' => $saldoBerjalan
        ];
    }
    
    // ✅ Data untuk view
    $sisaKas = $totalPemasukanBulan - $totalPengeluaranBulan;
    
    // ✅ Ambil data pengeluaran untuk modal
    $pengeluaranList = Pengeluaran::where('periode', $periode)
        ->orderBy('tanggal', 'desc')
        ->get();
    
    return view('pages.admin.laporan-keuangan.index', compact(
        'laporan', 
        'periode', 
        'pengeluaranList', 
        'totalPemasukanBulan', 
        'totalPengeluaranBulan', 
        'sisaKas',
        'totalWargaBelumLunasSemuaRT', // ✅ BARU
        'totalIuranBelumBayar' // ✅ BARU
    ));
}

    /**
     * Export ke PDF
     */
   public function exportPdf(Request $request)
{
    $periode = $request->periode ?? date('Y-m');
    
    // ✅ Ambil SEMUA RT dari database
    $allRts = Rt::orderBy('id')->get();
    
    // ✅ Ambil data pembayaran LUNAS untuk periode ini
    $pembayaran = Pembayaran::with(['warga.rt'])
        ->where('periode', $periode)
        ->where('status', 'lunas')
        ->get();
    
    // ✅ Group pembayaran by RT ID
    $pembayaranByRT = $pembayaran->groupBy(function($item) {
        return $item->warga ? $item->warga->rt_id : null;
    });
    
    // ✅ Build data pemasukan per RT (SEMUA RT MUNCUL)
    $detailPemasukanPerRT = [];
    $totalPemasukanBulan = 0;
    $totalWargaBelumLunasSemuaRT = 0; // ✅ BARU
    $totalIuranBelumBayar = 0; // ✅ BARU
    $iuranPerWarga = 30000; // ✅ BARU
    
    foreach ($allRts as $rt) {
        $pembayaranRT = $pembayaranByRT->get($rt->id, collect());
        $jumlahWargaLunas = $pembayaranRT->count();
        $totalRT = $pembayaranRT->sum('jumlah');
        
        // ✅ Hitung total warga di RT ini
        $totalWargaRT = \App\Models\Warga::where('rt_id', $rt->id)->count();
        
        // ✅ Hitung warga yang belum lunas
        $jumlahWargaBelumLunas = $totalWargaRT - $jumlahWargaLunas;
        
        // ✅ Hitung total iuran yang belum dibayar per RT
        $iuranBelumBayarRT = $jumlahWargaBelumLunas * $iuranPerWarga;
        
        // ✅ TAMBAHKAN SEMUA RT, BAHKAN YANG BELUM BAYAR (Rp 0)
        $detailPemasukanPerRT[] = [
            'rt_id' => $rt->id,
            'rt_name' => $rt->name ?? "RT " . str_pad($rt->id, 2, '0', STR_PAD_LEFT),
            'jumlah_warga_lunas' => $jumlahWargaLunas,
            'jumlah_warga_belum_lunas' => $jumlahWargaBelumLunas, // ✅ BARU
            'iuran_belum_bayar' => $iuranBelumBayarRT, // ✅ BARU
            'total' => $totalRT
        ];
        
        $totalPemasukanBulan += $totalRT;
        $totalWargaBelumLunasSemuaRT += $jumlahWargaBelumLunas; // ✅ BARU
        $totalIuranBelumBayar += $iuranBelumBayarRT; // ✅ BARU
    }
    
    // Ambil data pengeluaran detail per tanggal
    $pengeluaran = Pengeluaran::where('periode', $periode)
        ->orderBy('tanggal', 'asc')
        ->get();
        
    $pengeluaranPerTanggal = $pengeluaran->groupBy(function($item) {
        return $item->tanggal->format('Y-m-d');
    });
    
    $totalPengeluaranBulan = $pengeluaran->sum('jumlah');
    
    // ✅ Build data laporan
    $laporan = [];
    $saldoBerjalan = 0;
    
    // ✅ BARIS PERTAMA: Total Pemasukan Bulan Ini (selalu tampil)
    $saldoBerjalan = $totalPemasukanBulan;
    
    $laporan[] = [
        'tanggal' => $periode . '-01',
        'tipe' => 'pemasukan',
        'pemasukan' => $detailPemasukanPerRT,
        'total_pemasukan' => $totalPemasukanBulan,
        'pengeluaran' => [],
        'total_pengeluaran' => 0,
        'saldo' => $saldoBerjalan
    ];
    
    // ✅ BARIS BERIKUTNYA: Pengeluaran per tanggal
    foreach ($pengeluaranPerTanggal as $tanggal => $dataPengeluaran) {
        $detailPengeluaran = [];
        $totalPengeluaran = 0;
        
        foreach ($dataPengeluaran as $item) {
            $detailPengeluaran[] = [
                'keterangan' => $item->keterangan,
                'jumlah' => $item->jumlah,
                'catatan' => $item->catatan
            ];
            
            $totalPengeluaran += $item->jumlah;
        }
        
        $saldoBerjalan = $saldoBerjalan - $totalPengeluaran;
        
        $laporan[] = [
            'tanggal' => $tanggal,
            'tipe' => 'pengeluaran',
            'pemasukan' => [],
            'total_pemasukan' => 0,
            'pengeluaran' => $detailPengeluaran,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo' => $saldoBerjalan
        ];
    }
    
    // ✅ Data untuk PDF
    $sisaKas = $totalPemasukanBulan - $totalPengeluaranBulan;
    
    $data = [
        'laporan' => $laporan,
        'periode' => $periode,
        'totalPemasukanBulan' => $totalPemasukanBulan,
        'totalPengeluaranBulan' => $totalPengeluaranBulan,
        'sisaKas' => $sisaKas,
        'totalWargaBelumLunasSemuaRT' => $totalWargaBelumLunasSemuaRT, // ✅ BARU
        'totalIuranBelumBayar' => $totalIuranBelumBayar // ✅ BARU
    ];
    
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.admin.laporan-keuangan.pdf', $data);
    $pdf->setPaper('a4', 'portrait');
    
    $filename = 'Laporan-Keuangan-' . $periode . '.pdf';
    
    return $pdf->download($filename);
}

public function exportCsv(Request $request)
{
    $periode = $request->periode ?? date('Y-m');
    
    // Ambil SEMUA RT
    $allRts = Rt::orderBy('id')->get();
    
    // Ambil pembayaran LUNAS
    $pembayaran = Pembayaran::with(['warga.rt'])
        ->where('periode', $periode)
        ->where('status', 'lunas')
        ->get();
    
    $pembayaranByRT = $pembayaran->groupBy(function($item) {
        return $item->warga ? $item->warga->rt_id : null;
    });
    
    // Build pemasukan per RT
    $detailPemasukanPerRT = [];
    $totalPemasukanBulan = 0;
    $totalWargaBelumLunasSemuaRT = 0;
    $totalIuranBelumBayar = 0;
    $iuranPerWarga = 30000;
    
    foreach ($allRts as $rt) {
        $pembayaranRT = $pembayaranByRT->get($rt->id, collect());
        $jumlahWargaLunas = $pembayaranRT->count();
        $totalRT = $pembayaranRT->sum('jumlah');
        
        // Hitung total warga di RT ini
        $totalWargaRT = \App\Models\Warga::where('rt_id', $rt->id)->count();
        
        // Hitung warga yang belum lunas
        $jumlahWargaBelumLunas = $totalWargaRT - $jumlahWargaLunas;
        
        // Hitung total iuran yang belum dibayar per RT
        $iuranBelumBayarRT = $jumlahWargaBelumLunas * $iuranPerWarga;
        
        $detailPemasukanPerRT[] = [
            'rt_name' => $rt->name ?? "RT " . str_pad($rt->id, 2, '0', STR_PAD_LEFT),
            'jumlah_warga_lunas' => $jumlahWargaLunas,
            'jumlah_warga_belum_lunas' => $jumlahWargaBelumLunas,
            'iuran_belum_bayar' => $iuranBelumBayarRT,
            'total' => $totalRT
        ];
        
        $totalPemasukanBulan += $totalRT;
        $totalWargaBelumLunasSemuaRT += $jumlahWargaBelumLunas;
        $totalIuranBelumBayar += $iuranBelumBayarRT;
    }
    
    // Ambil pengeluaran
    $pengeluaran = Pengeluaran::where('periode', $periode)
        ->orderBy('tanggal', 'asc')
        ->get();
    
    $totalPengeluaranBulan = $pengeluaran->sum('jumlah');
    $sisaKas = $totalPemasukanBulan - $totalPengeluaranBulan;
    
    $periodeFormatted = Carbon::parse($periode . '-01')->locale('id')->translatedFormat('F Y');
    $filename = 'Laporan-Keuangan-' . $periode . '.csv';
    
    // Set headers
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    $output = fopen('php://output', 'w');
    
    // UTF-8 BOM untuk Excel
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Header Info
    fputcsv($output, ['LAPORAN KEUANGAN PAMSIMAS DESA BAGAN MELIBUR']);
    fputcsv($output, ['Periode: ' . $periodeFormatted]);
    fputcsv($output, ['Dicetak: ' . Carbon::now()->locale('id')->translatedFormat('d F Y H:i:s')]);
    fputcsv($output, []);
    
    // Section: PEMASUKAN
    fputcsv($output, ['=== PEMASUKAN ===']);
    fputcsv($output, ['RT', 'Jumlah Warga Lunas', 'Jumlah Warga Belum Lunas', 'Total Iuran Belum Bayar', 'Total Pemasukan']);
    
    foreach ($detailPemasukanPerRT as $item) {
        fputcsv($output, [
            $item['rt_name'],
            $item['jumlah_warga_lunas'],
            $item['jumlah_warga_belum_lunas'],
            'Rp ' . number_format($item['iuran_belum_bayar'], 0, ',', '.'), // ✅ FORMAT RUPIAH
            'Rp ' . number_format($item['total'], 0, ',', '.') // ✅ FORMAT RUPIAH
        ]);
    }
    
    fputcsv($output, [
        'TOTAL PEMASUKAN', 
        '', 
        $totalWargaBelumLunasSemuaRT, 
        'Rp ' . number_format($totalIuranBelumBayar, 0, ',', '.'), // ✅ FORMAT RUPIAH
        'Rp ' . number_format($totalPemasukanBulan, 0, ',', '.') // ✅ FORMAT RUPIAH
    ]);
    fputcsv($output, []);
    
    // Section: PENGELUARAN
    fputcsv($output, ['=== PENGELUARAN ===']);
    fputcsv($output, ['Tanggal', 'Keterangan', 'Catatan', 'Jumlah']);
    
    foreach ($pengeluaran as $item) {
        fputcsv($output, [
            Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y'),
            $item->keterangan,
            $item->catatan ?? '-',
            'Rp ' . number_format($item->jumlah, 0, ',', '.') // ✅ FORMAT RUPIAH
        ]);
    }
    
    fputcsv($output, [
        'TOTAL PENGELUARAN', 
        '', 
        '', 
        'Rp ' . number_format($totalPengeluaranBulan, 0, ',', '.') // ✅ FORMAT RUPIAH
    ]);
    fputcsv($output, []);
    
    // Section: RINGKASAN
    fputcsv($output, ['=== RINGKASAN ===']);
    fputcsv($output, ['Keterangan', 'Jumlah']);
    fputcsv($output, ['Total Pemasukan', 'Rp ' . number_format($totalPemasukanBulan, 0, ',', '.')]); // ✅ FORMAT RUPIAH
    fputcsv($output, ['Total Pengeluaran', 'Rp ' . number_format($totalPengeluaranBulan, 0, ',', '.')]); // ✅ FORMAT RUPIAH
    fputcsv($output, ['Sisa Kas', 'Rp ' . number_format($sisaKas, 0, ',', '.')]); // ✅ FORMAT RUPIAH
    
    fclose($output);
    exit;
}

    /**
     * Hitung saldo awal dari periode sebelumnya
     */
    private function hitungSaldoAwal($periode)
    {
        $tanggal = Carbon::parse($periode . '-01');
        $periodeSebelumnya = $tanggal->copy()->subMonth()->format('Y-m');
        
        $totalPemasukan = Pembayaran::where('periode', '<=', $periodeSebelumnya)
            ->where('status', 'lunas')
            ->sum('jumlah');
            
        $totalPengeluaran = Pengeluaran::where('periode', '<=', $periodeSebelumnya)
            ->sum('jumlah');
            
        return $totalPemasukan - $totalPengeluaran;
    }

    /**
     * Halaman Kelola Pengeluaran
     */
    public function pengeluaran(Request $request)
    {
        $periode = $request->periode ?? date('Y-m');
        
        $pengeluaran = Pengeluaran::where('periode', $periode)
            ->orderBy('tanggal', 'desc')
            ->get();
            
        return view('admin.laporan-keuangan.pengeluaran', compact('pengeluaran', 'periode'));
    }

    /**
     * Tambah Pengeluaran
     */
    public function storePengeluaran(Request $request)
    {
        $request->validate([
            'periode' => 'required|string',
            'keterangan' => 'required|string',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string'
        ]);

        Pengeluaran::create($request->all());

        return redirect()->back()->with('success', 'Pengeluaran berhasil ditambahkan');
    }
    
    /**
     * Edit Pengeluaran
     */
    public function updatePengeluaran(Request $request, $id)
    {
        $request->validate([
            'periode' => 'required|string',
            'keterangan' => 'required|string',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string'
        ]);

        $pengeluaran = Pengeluaran::findOrFail($id);
        $pengeluaran->update($request->all());

        return redirect()->back()->with('success', 'Pengeluaran berhasil diupdate');
    }

    /**
     * Hapus Pengeluaran
     */
    public function destroyPengeluaran($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $pengeluaran->delete();

        return redirect()->back()->with('success', 'Pengeluaran berhasil dihapus');
    }
}
