<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Warga;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;

class PembayaranController extends Controller
{
    /**
     * Tampilkan halaman pembayaran dengan tab per RT
     * ✅ Menampilkan semua warga dengan status default 'pending' jika belum ada pembayaran
     */
   public function index(Request $request)
{
    $selectedPeriode = $request->get('periode', \Carbon\Carbon::now()->format('Y-m'));
    $search = $request->get('search', '');
    $sortField = $request->get('sort_field', 'nama_lengkap');
    $sortOrder = $request->get('sort_order', 'asc');
    $perPage = 10;

    // Query semua warga LEFT JOIN pembayaran periode terpilih
    $buildQuery = function ($rtId = null) use ($selectedPeriode, $search, $sortField, $sortOrder) {
        $query = \DB::table('wargas')
            ->leftJoin('pembayaran', function($join) use ($selectedPeriode) {
                $join->on('wargas.id', '=', 'pembayaran.warga_id')
                     ->where('pembayaran.periode', '=', $selectedPeriode);
            })
            ->leftJoin('rts', 'wargas.rt_id', '=', 'rts.id')
            ->select(
                'wargas.id as warga_id',
                'wargas.nama_lengkap',
                'wargas.nomor_pendaftaran',
                'wargas.alamat',
                'wargas.rt_id',
                'rts.name as rt_name',
                'pembayaran.id as pembayaran_id',
                'pembayaran.jumlah',
                'pembayaran.tanggal',
                'pembayaran.keterangan',
                'pembayaran.periode',
                \DB::raw('COALESCE(pembayaran.status, "pending") as status')
            );

        if ($rtId !== null) {
            $query->where('wargas.rt_id', $rtId);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('wargas.nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('wargas.nomor_pendaftaran', 'like', "%{$search}%");
            });
        }

        return $query->orderBy($sortField, $sortOrder);
    };

    $rt1Data = $buildQuery(1)->paginate($perPage, ['*'], 'rt1_page');
    $rt2Data = $buildQuery(2)->paginate($perPage, ['*'], 'rt2_page');
    $rt3Data = $buildQuery(3)->paginate($perPage, ['*'], 'rt3_page');
    $semuaData = $buildQuery(null)->paginate($perPage, ['*'], 'semua_page');

    $rt1Count = \DB::table('wargas')->where('rt_id', 1)
        ->when($search, fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%"))
        ->count();

    $rt2Count = \DB::table('wargas')->where('rt_id', 2)
        ->when($search, fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%"))
        ->count();

    $rt3Count = \DB::table('wargas')->where('rt_id', 3)
        ->when($search, fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%"))
        ->count();

    $semuaCount = \DB::table('wargas')
        ->when($search, fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%"))
        ->count();

    $rt1Total = \App\Models\Pembayaran::where('rt_id', 1)
        ->where('periode', $selectedPeriode)
        ->where('status', 'lunas')
        ->sum('jumlah');

    $rt2Total = \App\Models\Pembayaran::where('rt_id', 2)
        ->where('periode', $selectedPeriode)
        ->where('status', 'lunas')
        ->sum('jumlah');

    $rt3Total = \App\Models\Pembayaran::where('rt_id', 3)
        ->where('periode', $selectedPeriode)
        ->where('status', 'lunas')
        ->sum('jumlah');

    $semuaTotal = \App\Models\Pembayaran::where('periode', $selectedPeriode)
        ->where('status', 'lunas')
        ->sum('jumlah');

    $availablePeriods = \App\Models\Pembayaran::distinct()
        ->orderBy('periode', 'desc')
        ->pluck('periode');

    return view('pages.admin.pembayaran.index', compact(
        'rt1Data', 'rt2Data', 'rt3Data', 'semuaData',
        'rt1Count', 'rt2Count', 'rt3Count', 'semuaCount',
        'rt1Total', 'rt2Total', 'rt3Total', 'semuaTotal',
        'search', 'sortField', 'sortOrder',
        'selectedPeriode', 'availablePeriods'
    ));
}

    // Method lainnya tetap sama seperti sebelumnya...
  public function riwayat($warga_id)
{
    try {
        $warga = DB::table('wargas')->where('id', $warga_id)->first();
        if (!$warga) {
            return response()->json([
                'success' => false,
                'message' => 'Warga tidak ditemukan'
            ], 404);
        }

        $riwayat = DB::table('pembayaran')
            ->leftJoin('rts', 'pembayaran.rt_id', '=', 'rts.id')
            ->where('pembayaran.warga_id', $warga_id)
            ->select('pembayaran.*', 'rts.name as rt_name')
            ->orderBy('pembayaran.periode', 'desc')
            ->orderBy('pembayaran.tanggal', 'desc')
            ->get();

        $totalLunas = DB::table('pembayaran')->where('warga_id', $warga_id)->where('status', 'lunas')->sum('jumlah');
        $bulanLunas = DB::table('pembayaran')->where('warga_id', $warga_id)->where('status', 'lunas')->count();
        $currentDate = Carbon::now();
        
        // ✅ PERBAIKAN: Handle created_at yang NULL atau invalid
        try {
            if (!empty($warga->created_at)) {
                $wargaCreatedAt = Carbon::parse($warga->created_at);
            } else {
                // Fallback: gunakan pembayaran pertama atau 1 tahun lalu
                $firstPayment = DB::table('pembayaran')
                    ->where('warga_id', $warga_id)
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
        
        $monthsSinceRegistration = $wargaCreatedAt->diffInMonths($currentDate);

        $expectedPayments = [];
        for ($i = 0; $i <= $monthsSinceRegistration; $i++) {
            $periode = $wargaCreatedAt->copy()->addMonths($i)->format('Y-m');
            if ($periode <= $currentDate->format('Y-m')) {
                $expectedPayments[] = $periode;
            }
        }

        $paidPeriods = DB::table('pembayaran')->where('warga_id', $warga_id)->where('status', 'lunas')->pluck('periode')->toArray();
        $unpaidPeriods = array_diff($expectedPayments, $paidPeriods);
        $bulanBelumLunas = count($unpaidPeriods);
        $tarifPerBulan = 30000;
        $totalTunggakan = $bulanBelumLunas * $tarifPerBulan;
        
        // ✅ PERBAIKAN: Handle periode yang invalid
        $periodeBelumBayarFormatted = [];
        foreach ($unpaidPeriods as $periode) {
            try {
                $periodeBelumBayarFormatted[] = Carbon::createFromFormat('Y-m', $periode)->locale('id')->translatedFormat('F Y');
            } catch (\Exception $e) {
                \Log::warning("Invalid periode format: {$periode}");
                $periodeBelumBayarFormatted[] = $periode; // Tampilkan apa adanya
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
            'riwayat' => $riwayat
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


 public function generateLaporan(Request $request)
{
    try {
        $rtId = $request->input('rt');
        $selectedPeriode = $request->input('periode', Carbon::now()->format('Y-m'));
        $tarifDefault = 30000;

        // Ambil semua warga (RT bisa difilter)
        $wargaQuery = Warga::with('rt');
        if ($rtId) {
            $wargaQuery->where('rt_id', $rtId);
        }
        $wargaList = $wargaQuery->get();

        // Proses data per warga
        $detailPembayaran = [];
        $totalLunas = 0;
        $totalPending = 0;
        $totalPembayaran = 0;
        $totalTunggakan = 0;
        $totalTransaksi = 0;

        foreach ($wargaList as $warga) {
            // Cari pembayaran di periode terpilih untuk warga ini
            $pembayaran = Pembayaran::where('warga_id', $warga->id)
                ->where('periode', $selectedPeriode)
                ->first();

            // Jika tidak ada pembayaran: status pending, jumlah Rp 30.000
            $status = $pembayaran ? $pembayaran->status : 'pending';
            $jumlah = $pembayaran && $pembayaran->jumlah ? $pembayaran->jumlah : $tarifDefault;
            $tanggal = $pembayaran && $pembayaran->tanggal ? $pembayaran->tanggal : null;

            if ($status == 'lunas') {
                $totalPembayaran += $jumlah;
                $totalLunas++;
            } else {
                $totalTunggakan += $tarifDefault;
                $totalPending++;
            }
            $totalTransaksi++;

            $detailPembayaran[] = (object)[
                'nama_warga' => $warga->nama_lengkap,
                'periode'    => $selectedPeriode,
                'jumlah'     => $jumlah,
                'status'     => $status,
                'tanggal'    => $tanggal,
            ];
        }

        $rtName = '-';
        if ($rtId) {
            $rtModel = Rt::find($rtId);
            $rtName = $rtModel ? $rtModel->name : "RT " . str_pad($rtId, 2, '0', STR_PAD_LEFT);
            $judul = "Laporan Pembayaran RT $rtName";
        } else {
            $rtName = "Semua RT";
            $judul = "Laporan Pembayaran Semua RT";
        }

         $periodeFormatted = Carbon::createFromFormat('Y-m', $selectedPeriode)
                                ->locale('id')
                                ->translatedFormat('F Y');
        $data = [
            'judul' => $judul,
            'rt' => $rtName,
            'rtId' => $rtId,
            'periode' => $selectedPeriode,
            'periodeFormatted' => $periodeFormatted,
            'tanggal' => Carbon::now()->translatedFormat('d F Y'),
            'pembayaran' => $detailPembayaran,
            'totalPembayaran' => $totalPembayaran,
            'totalTransaksi' => $totalTransaksi,
            'totalLunas' => $totalLunas,
            'totalPending' => $totalPending,
            'totalTunggakan' => $totalTunggakan,
        ];

        $pdf = Pdf::loadView('pages.admin.pembayaran.pdf.laporan', $data);
        $pdf->setPaper('a4', 'portrait');
        $filename = 'Laporan-Pembayaran-' . ($rtId ? 'RT-' . $rtId : 'Semua') . '-' . $selectedPeriode . '.pdf';
        return $pdf->download($filename);

    } catch (\Exception $e) {
        \Log::error('Error generating laporan: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Gagal membuat laporan: ' . $e->getMessage());
    }
}


    public function generateSuratPeringatanLinks(Request $request)
    {
        try {
            $rtId = $request->input('rt');
            $bulanSekarang = Carbon::now();
            $query = Warga::with('rt');
            if ($rtId) {
                $query->where('rt_id', $rtId);
                $rtInfo = Rt::find($rtId);
                $rtName = $rtInfo ? $rtInfo->name : "RT " . str_pad($rtId, 2, '0', STR_PAD_LEFT);
            } else {
                $rtName = "Semua RT";
            }
            $wargas = $query->get();
            $wargaTunggakan = [];
            $tarifPerBulan = 30000;

            foreach ($wargas as $warga) {
                $terdaftarSejak = Carbon::parse($warga->created_at);
                $expectedPeriods = [];
                $current = $terdaftarSejak->copy();
                while ($current->format('Y-m') <= $bulanSekarang->format('Y-m')) {
                    $expectedPeriods[] = $current->format('Y-m');
                    $current->addMonth();
                }

                $semuaPembayaran = Pembayaran::where('warga_id', $warga->id)
                    ->whereIn('periode', $expectedPeriods)
                    ->get()
                    ->groupBy('periode');

                $periodeBelumLunas = [];
                foreach ($expectedPeriods as $periode) {
                    $pembayaranPeriode = $semuaPembayaran->get($periode, collect());
                    if (!$pembayaranPeriode->contains('status', 'lunas')) {
                        $periodeBelumLunas[] = $periode;
                    }
                }

                if (count($periodeBelumLunas) >= 1) {
                    $totalTunggakan = count($periodeBelumLunas) * $tarifPerBulan;
                    $periodeBelumBayarFormatted = array_map(function ($periode) {
                    return Carbon::createFromFormat('Y-m', $periode)->locale('id')->translatedFormat('F Y');
                    }, $periodeBelumLunas);
                    sort($periodeBelumLunas);

                    $pdfData = [
                        'warga' => $warga,
                        'jumlah_periode' => count($periodeBelumLunas),
                        'total_tunggakan' => $totalTunggakan,
                        'periode_belum_bayar' => $periodeBelumLunas,
                        'periode_belum_bayar_formatted' => $periodeBelumBayarFormatted,
                        'tarifPerBulan' => $tarifPerBulan,
                        'tanggal' => Carbon::now()->translatedFormat('d F Y'),
                        'tanggalBatasLunas' => Carbon::now()->addDays(14)->translatedFormat('d F Y'),
                        'alamatPamsimas' => 'RW 03, Dusun 03, Desa Bagan Melibur, Kec. Merbau, Kab. Kepulauan Meranti, Riau',
                        'nomorSurat' => str_pad($warga->id, 3, '0', STR_PAD_LEFT) . '/SP-PAMSIMAS/' . Carbon::now()->format('m/Y'),
                    ];

                    $filename = 'SP_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $warga->nama_lengkap) . '_RT' . str_pad($warga->rt_id, 2, '0', STR_PAD_LEFT) . '.pdf';
                    $path = storage_path('app/public/surat-peringatan/' . $filename);

                    if (file_exists($path)) {
                        File::delete($path);
                    }
                    $pdf = Pdf::loadView('pages.admin.pembayaran.pdf.surat-peringatan-single', $pdfData);
                    $pdf->setPaper('a4', 'portrait');
                    $pdf->save($path);

                    $wargaTunggakan[] = [
                        'nama' => $warga->nama_lengkap,
                        'filename' => $filename,
                        'alamat' => $warga->alamat,
                        'rt' => $warga->rt_id,
                        'rw' => $warga->rw_id ?? '03',
                        'jumlah_tunggakan' => count($periodeBelumLunas),
                        'total_tunggakan' => $totalTunggakan
                    ];
                }
            }
            $viewData = [
                'rt' => $rtName,
                'listSurat' => $wargaTunggakan
            ];

            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return view('pages.admin.pembayaran.partials.surat-peringatan-table', $viewData);
            }
            return view('pages.admin.pembayaran.surat-peringatan-links', $viewData);

        } catch (\Exception $e) {
            \Log::error('Error in generateSuratPeringatanLinks: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            $errorData = [
                'rt' => 'Error',
                'listSurat' => [],
                'error' => $e->getMessage()
            ];
            if ($request->ajax()) {
                return view('pages.admin.pembayaran.partials.surat-peringatan-table', $errorData);
            }
            return view('pages.admin.pembayaran.surat-peringatan-links', $errorData);
        }
    }
}
