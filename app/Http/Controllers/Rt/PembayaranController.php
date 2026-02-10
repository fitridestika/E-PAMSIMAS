<?php

namespace App\Http\Controllers\RT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        try {
            $rt_id = Auth::guard('rt')->id();
            
            if (!$rt_id) {
                return redirect()->route('rt.login')->with('error', 'Silakan login terlebih dahulu');
            }
            
            // Ambil periode dari request atau gunakan bulan sekarang
            $selectedPeriode = $request->input('periode', Carbon::now()->format('Y-m'));
            
            // Validasi format periode
            if (!preg_match('/^\d{4}-\d{2}$/', $selectedPeriode)) {
                $selectedPeriode = Carbon::now()->format('Y-m');
            }
            
            // Query warga TANPA pagination - ambil semua data
            $wargaList = DB::table('wargas')
                ->where('rt_id', $rt_id)
                ->orderBy('nama_lengkap', 'asc')
                ->get();
            
            // Hitung total warga
            $totalWarga = $wargaList->count();
            
            // Set status pembayaran untuk setiap warga berdasarkan periode yang dipilih
            foreach ($wargaList as $warga) {
                $pembayaran = DB::table('pembayaran')
                    ->where('warga_id', $warga->id)
                    ->where('rt_id', $rt_id)
                    ->where('periode', $selectedPeriode)
                    ->first();
                
                if ($pembayaran && $pembayaran->status === 'lunas') {
                    $warga->current_status = 'lunas';
                    $warga->current_keterangan = $pembayaran->keterangan;
                    $warga->current_jumlah = $pembayaran->jumlah;
                    $warga->current_periode = $pembayaran->periode;
                    $warga->pembayaran_id = $pembayaran->id;
                    $warga->tanggal_bayar = $pembayaran->tanggal;
                } else {
                    $warga->current_status = 'belum-lunas';
                    $warga->current_keterangan = null;
                    $warga->current_jumlah = 0;
                    $warga->current_periode = $selectedPeriode;
                    $warga->pembayaran_id = null;
                    $warga->tanggal_bayar = null;
                }
            }
            
            // Hitung total lunas dan belum lunas untuk periode yang dipilih
            $totalLunas = $wargaList->where('current_status', 'lunas')->count();
            $totalBelumLunas = $totalWarga - $totalLunas;
            
            return view('pages.rt.index', compact(
                'wargaList',
                'totalLunas',
                'totalBelumLunas',
                'totalWarga',
                'selectedPeriode'
            ));
            
        } catch (\Exception $e) {
            \Log::error('Error in PembayaranController@index: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return view('pages.rt.index', [
                'wargaList' => collect([]),
                'totalLunas' => 0,
                'totalBelumLunas' => 0,
                'totalWarga' => 0,
                'selectedPeriode' => Carbon::now()->format('Y-m')
            ])->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
        }
    }
    
    public function updateStatus(Request $request)
    {
        try {
            \Log::info('===== UPDATE STATUS PEMBAYARAN START =====');
            \Log::info('Request Data:', $request->all());
            
            if (!Auth::guard('rt')->check()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Anda belum login. Silakan login terlebih dahulu.'
                ], 401);
            }
            
            $rtId = Auth::guard('rt')->id();
            
            $wargaIds = $request->input('warga_ids');
            $periode = $request->input('periode');
            $status = $request->input('status', 'lunas');
            
            if (empty($wargaIds) || !is_array($wargaIds)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Tidak ada warga yang dipilih. Silakan pilih minimal 1 warga.'
                ], 400);
            }
            
            if (empty($periode) || !preg_match('/^\d{4}-\d{2}$/', $periode)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Format periode tidak valid. Gunakan format YYYY-MM.'
                ], 400);
            }
            
            $jumlah = ($status === 'lunas') ? 30000.00 : 0.00;
            $successCount = 0;
            $failedCount = 0;
            $errors = [];
            
            DB::beginTransaction();
            
            try {
                foreach ($wargaIds as $wargaId) {
                    $wargaId = (int) $wargaId;
                    
                    $warga = DB::table('wargas')
                        ->where('id', $wargaId)
                        ->where('rt_id', $rtId)
                        ->first();
                    
                    if (!$warga) {
                        $errors[] = "Warga ID {$wargaId} tidak ditemukan atau bukan milik RT Anda";
                        $failedCount++;
                        continue;
                    }
                    
                    $keterangan = "Pembayaran " . ($status === 'lunas' ? 'lunas' : 'pending') . " bulan " . 
                                 Carbon::createFromFormat('Y-m', $periode)->locale('id')->isoFormat('MMMM YYYY');
                    
                    $existing = DB::table('pembayaran')
                        ->where('warga_id', $wargaId)
                        ->where('rt_id', $rtId)
                        ->where('periode', $periode)
                        ->first();
                    
                    if ($existing) {
                        DB::table('pembayaran')
                            ->where('id', $existing->id)
                            ->update([
                                'status' => $status,
                                'jumlah' => $jumlah,
                                'tanggal' => now(),
                                'keterangan' => $keterangan,
                                'updated_at' => now()
                            ]);
                        
                        \Log::info("Updated pembayaran ID: {$existing->id} for warga ID: {$wargaId}");
                    } else {
                        $newId = DB::table('pembayaran')->insertGetId([
                            'warga_id' => $wargaId,
                            'rt_id' => $rtId,
                            'status' => $status,
                            'periode' => $periode,
                            'jumlah' => $jumlah,
                            'tanggal' => now(),
                            'keterangan' => $keterangan,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        
                        \Log::info("Inserted new pembayaran ID: {$newId} for warga ID: {$wargaId}");
                    }
                    
                    $successCount++;
                }
                
                DB::commit();
                
                \Log::info("Successfully processed {$successCount} pembayaran records");
                
                $message = "✅ Berhasil menyimpan {$successCount} pembayaran!";
                if ($failedCount > 0) {
                    $message .= " ({$failedCount} gagal)";
                }
                
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'success_count' => $successCount,
                        'failed_count' => $failedCount,
                        'errors' => $errors,
                        'periode' => $periode,
                        'status' => $status
                    ]
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            \Log::error('Error in updateStatus: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function show($id)
    {
        try {
            $rt_id = Auth::guard('rt')->id();
            
            if (!$rt_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum login'
                ], 401);
            }
            
            $warga = DB::table('wargas')
                ->where('id', $id)
                ->where('rt_id', $rt_id)
                ->first();
            
            if (!$warga) {
                return response()->json([
                    'success' => false,
                    'message' => 'Warga tidak ditemukan atau bukan milik RT Anda'
                ], 404);
            }
            
            $totalPembayaran = DB::table('pembayaran')
                ->where('warga_id', $id)
                ->where('rt_id', $rt_id)
                ->where('status', 'lunas')
                ->sum('jumlah');
            
            $bulanLunas = DB::table('pembayaran')
                ->where('warga_id', $id)
                ->where('rt_id', $rt_id)
                ->where('status', 'lunas')
                ->count();
            
            $bulanBelumLunas = DB::table('pembayaran')
                ->where('warga_id', $id)
                ->where('rt_id', $rt_id)
                ->where('status', 'pending')
                ->count();
            
            $pembayaranTerakhir = DB::table('pembayaran')
                ->where('warga_id', $id)
                ->where('rt_id', $rt_id)
                ->orderBy('tanggal', 'desc')
                ->first();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $warga->id,
                    'nomor_pendaftaran' => $warga->nomor_pendaftaran ?? '-',
                    'nama_lengkap' => $warga->nama_lengkap ?? '-',
                    'alamat' => $warga->alamat ?? '-',
                    'no_hp' => $warga->no_hp ?? '-',
                    'jenis_kelamin' => $warga->jenis_kelamin ?? '-',
                    'tanggal_lahir' => $warga->tanggal_lahir ?? null,
                    'status' => $warga->status ?? 'aktif',
                    'created_at' => $warga->created_at ?? null,
                    'total_pembayaran' => (float) $totalPembayaran,
                    'bulan_lunas' => $bulanLunas,
                    'bulan_belum_lunas' => $bulanBelumLunas,
                    'pembayaran_terakhir' => $pembayaranTerakhir
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in show: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat detail warga: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
 * Batalkan pembayaran lunas (Hard Delete)
 */
public function cancelPembayaran(Request $request)
{
    try {
        \Log::info('===== CANCEL PEMBAYARAN START =====');
        \Log::info('Request Data:', $request->all());
        
        // Cek autentikasi RT
        if (!Auth::guard('rt')->check()) {
            return response()->json([
                'success' => false, 
                'message' => 'Anda belum login. Silakan login terlebih dahulu.'
            ], 401);
        }
        
        $rtId = Auth::guard('rt')->id();
        
        // Validasi input
        $validated = $request->validate([
            'warga_id' => 'required|integer',
            'periode' => 'required|regex:/^\d{4}-\d{2}$/'
        ], [
            'warga_id.required' => 'ID Warga harus diisi',
            'warga_id.integer' => 'ID Warga tidak valid',
            'periode.required' => 'Periode harus diisi',
            'periode.regex' => 'Format periode tidak valid (gunakan YYYY-MM)'
        ]);
        
        $wargaId = $validated['warga_id'];
        $periode = $validated['periode'];
        
        // Cek apakah warga milik RT yang sedang login
        $warga = DB::table('wargas')
            ->where('id', $wargaId)
            ->where('rt_id', $rtId)
            ->first();
        
        if (!$warga) {
            \Log::warning("Warga ID {$wargaId} tidak ditemukan atau bukan milik RT {$rtId}");
            return response()->json([
                'success' => false,
                'message' => 'Warga tidak ditemukan atau bukan milik RT Anda'
            ], 404);
        }
        
        // Cari pembayaran yang akan dibatalkan
        $pembayaran = DB::table('pembayaran')
            ->where('warga_id', $wargaId)
            ->where('rt_id', $rtId)
            ->where('periode', $periode)
            ->where('status', 'lunas')
            ->first();
        
        if (!$pembayaran) {
            \Log::warning("Pembayaran tidak ditemukan untuk warga ID {$wargaId}, periode {$periode}");
            return response()->json([
                'success' => false,
                'message' => 'Data pembayaran tidak ditemukan atau status bukan lunas'
            ], 404);
        }
        
        DB::beginTransaction();
        
        try {
            // HARD DELETE - Hapus permanent dari database
            $deleted = DB::table('pembayaran')
                ->where('id', $pembayaran->id)
                ->delete();
            
            if ($deleted) {
                DB::commit();
                
                // Log untuk audit trail
                \Log::info('Pembayaran berhasil dibatalkan (deleted)', [
                    'pembayaran_id' => $pembayaran->id,
                    'warga_id' => $wargaId,
                    'warga_nama' => $warga->nama_lengkap,
                    'periode' => $periode,
                    'jumlah' => $pembayaran->jumlah,
                    'rt_id' => $rtId,
                    'deleted_by' => Auth::guard('rt')->user()->username ?? 'Unknown',
                    'deleted_at' => now()
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Pembayaran berhasil dibatalkan dan dihapus dari database',
                    'data' => [
                        'warga_nama' => $warga->nama_lengkap,
                        'periode' => $periode,
                        'jumlah' => $pembayaran->jumlah
                    ]
                ]);
            } else {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus pembayaran dari database'
                ], 500);
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Validasi gagal: ' . json_encode($e->errors()));
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $e->errors()
        ], 422);
        
    } catch (\Exception $e) {
        \Log::error('Error in cancelPembayaran: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat membatalkan pembayaran: ' . $e->getMessage()
        ], 500);
    }
}

  public function riwayat($warga_id)
{
    try {
        $rt_id = Auth::guard('rt')->id();
        
        if (!$rt_id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum login'
            ], 401);
        }
        
        $warga = DB::table('wargas')
            ->where('id', $warga_id)
            ->where('rt_id', $rt_id)
            ->first();
        
        if (!$warga) {
            return response()->json([
                'success' => false,
                'message' => 'Warga tidak ditemukan atau bukan milik RT Anda'
            ], 404);
        }
        
        // ✅ FIXED: Ambil riwayat dan FORMAT setiap field
        $riwayatRaw = DB::table('pembayaran')
            ->where('warga_id', $warga_id)
            ->where('rt_id', $rt_id)
            ->orderBy('periode', 'desc')
            ->orderBy('tanggal', 'desc')
            ->get();
        
        // ✅ Format data riwayat
        $riwayat = $riwayatRaw->map(function($item) {
            return [
                'id' => $item->id,
                'periode' => $item->periode,
                'periode_formatted' => Carbon::createFromFormat('Y-m', $item->periode)
                    ->locale('id')
                    ->translatedFormat('F Y'),
                'tanggal_bayar' => $item->tanggal,
                'tanggal_bayar_formatted' => Carbon::parse($item->tanggal)
                    ->locale('id')
                    ->translatedFormat('d F Y'),
                'jumlah_bayar' => (float) ($item->jumlah ?? 30000),
                'jumlah' => (float) ($item->jumlah ?? 30000), // Alias untuk kompatibilitas
                'status' => $item->status,
                'keterangan' => $item->keterangan ?? '-'
            ];
        });
        
        // Hitung statistik lunas
        $totalLunas = DB::table('pembayaran')
            ->where('warga_id', $warga_id)
            ->where('rt_id', $rt_id)
            ->where('status', 'lunas')
            ->sum('jumlah');
        
        $bulanLunas = DB::table('pembayaran')
            ->where('warga_id', $warga_id)
            ->where('rt_id', $rt_id)
            ->where('status', 'lunas')
            ->count();
        
        $currentDate = Carbon::now();
        
        // Handle created_at yang NULL atau invalid
        try {
            if (!empty($warga->created_at)) {
                $wargaCreatedAt = Carbon::parse($warga->created_at);
            } else {
                // Fallback: gunakan pembayaran pertama atau 1 tahun lalu
                $firstPayment = DB::table('pembayaran')
                    ->where('warga_id', $warga_id)
                    ->where('rt_id', $rt_id)
                    ->orderBy('periode', 'asc')
                    ->first();
                
                if ($firstPayment && !empty($firstPayment->periode)) {
                    $wargaCreatedAt = Carbon::createFromFormat('Y-m', $firstPayment->periode)->startOfMonth();
                } else {
                    $wargaCreatedAt = Carbon::now()->subYear();
                }
            }
        } catch (\Exception $dateException) {
            \Log::warning("Invalid created_at for warga {$warga_id}: " . $dateException->getMessage());
            $wargaCreatedAt = Carbon::now()->subYear();
        }
        
        // Hitung berapa bulan sejak warga terdaftar sampai bulan sekarang
        $monthsSinceRegistration = $wargaCreatedAt->diffInMonths($currentDate);
        
        // Ambil semua periode yang sudah lewat (belum termasuk bulan ini)
        $expectedPayments = [];
        for ($i = 0; $i <= $monthsSinceRegistration; $i++) {
            $periode = $wargaCreatedAt->copy()->addMonths($i)->format('Y-m');
            if ($periode <= $currentDate->format('Y-m')) {
                $expectedPayments[] = $periode;
            }
        }
        
        // Cek mana yang belum dibayar
        $paidPeriods = DB::table('pembayaran')
            ->where('warga_id', $warga_id)
            ->where('rt_id', $rt_id)
            ->where('status', 'lunas')
            ->pluck('periode')
            ->toArray();
        
        $unpaidPeriods = array_diff($expectedPayments, $paidPeriods);
        $bulanBelumLunas = count($unpaidPeriods);
        $tarifPerBulan = 30000;
        $totalTunggakan = $bulanBelumLunas * $tarifPerBulan;
        
        // Format periode belum bayar ke Bahasa Indonesia
        $periodeBelumBayarFormatted = [];
        foreach ($unpaidPeriods as $periode) {
            try {
                $periodeBelumBayarFormatted[] = Carbon::createFromFormat('Y-m', $periode)
                    ->locale('id')
                    ->translatedFormat('F Y');
            } catch (\Exception $e) {
                \Log::warning("Invalid periode format: {$periode}");
                $periodeBelumBayarFormatted[] = $periode;
            }
        }
        
        return response()->json([
            'success' => true,
            'warga' => [
                'id' => $warga->id,
                'nama_lengkap' => $warga->nama_lengkap ?? '-',
                'nomor_pendaftaran' => $warga->nomor_pendaftaran ?? '-',
                'alamat' => $warga->alamat ?? '-',
                'no_hp' => $warga->no_hp ?? '-'
            ],
            'statistik' => [
                'total_pembayaran' => (float) $totalLunas,
                'bulan_lunas' => $bulanLunas,
                'bulan_belum_lunas' => $bulanBelumLunas,
                'total_tunggakan' => (float) $totalTunggakan,
                'total_riwayat' => $riwayat->count(),
                'periode_belum_bayar' => $unpaidPeriods,
                'periode_belum_bayar_formatted' => $periodeBelumBayarFormatted,
                'tarif_per_bulan' => $tarifPerBulan,
                'terdaftar_sejak' => $wargaCreatedAt->translatedFormat('d F Y')
            ],
            'riwayat' => $riwayat // ✅ Ini sudah ter-format
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error in riwayat for warga_id ' . $warga_id . ': ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat memuat riwayat pembayaran',
            'error' => config('app.debug') ? $e->getMessage() : null
        ], 500);
    }
}


}
