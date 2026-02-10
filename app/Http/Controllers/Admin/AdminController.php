<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Warga;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Rt;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Admin; 

class AdminController extends Controller
{
    /**
     * Tampilkan Dashboard Admin
     * 
     * @return \Illuminate\View\View
     */
    public function dashboard(Request $request)
    {
        // Periode dipilih (default: bulan ini, format YYYY-MM)
        $selectedPeriode = $request->input('periode') ?? Carbon::now()->format('Y-m');

        // DATA CARD
        $totalWarga = Warga::count(); // Total warga terdaftar
        
        // TOTAL TAGIHAN = Total Warga Terdaftar (TETAP, tidak berubah)
        $totalTagihan = $totalWarga;
        
        $totalRt = Rt::count();

        // PEMBAYARAN LUNAS = Jumlah warga yang sudah bayar LUNAS di periode ini
        $wargaSudahBayar = Warga::whereHas('pembayaran', function ($query) use ($selectedPeriode) {
                $query->where('periode', $selectedPeriode)
                      ->where('status', 'lunas');
            })
            ->count();

        // Total pembayaran untuk card
        $totalPembayaran = $wargaSudahBayar;

        // BADGE "BULAN INI" = sama dengan total pembayaran lunas (jumlah warga yang bayar)
        $tagihanBulanIni = $wargaSudahBayar;

        // TINGKAT LUNAS = (warga yang sudah bayar lunas / total warga) x 100%
        $tingkatLunas = $totalWarga > 0
            ? round(($wargaSudahBayar / $totalWarga) * 100, 1)
            : 0;

        // DATA GRAFIK: pakai logika sama dengan statistik RT
        $chartPaymentData = [];
        $tarifPerBulan = 30000;

        for ($i = 5; $i >= 0; $i--) {
            $date    = Carbon::now()->subMonths($i);
            $periode = $date->format('Y-m');

            // Total pembayaran LUNAS per periode
            $totalPembayaranBulan = Pembayaran::where('periode', $periode)
                ->where('status', 'lunas')
                ->sum('jumlah');

            // HITUNG TUNGGAKAN: warga yang belum punya pembayaran lunas di periode tsb
            $wargaBelumBayar = Warga::whereDoesntHave('pembayaran', function ($query) use ($periode) {
                    $query->where('periode', $periode)
                        ->where('status', 'lunas');
                })
                ->count();

            $totalTunggakanBulan = $wargaBelumBayar * $tarifPerBulan;

            $chartPaymentData[] = [
                'period'  => $date->translatedFormat('M'),
                'payment' => (float) ($totalPembayaranBulan ?? 0),
                'debt'    => (float) ($totalTunggakanBulan ?? 0),
            ];
        }

        // CHART GENDER
        $totalLakiLaki  = Warga::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Warga::where('jenis_kelamin', 'P')->count();

        // STATISTIK RT BERDASARKAN PERIODE (kolom periode varchar)
        $rtStats = $this->calculateRtStatisticsByPeriode($selectedPeriode);

        // ✅ TOP 10 WARGA RAJIN BAYAR - QUERY BUILDER (FIXED!)
        $topWarga = DB::table('wargas as w')
            ->join('rts as r', 'w.rt_id', '=', 'r.id')
            ->leftJoin('pembayaran as p', function($join) {
                $join->on('w.id', '=', 'p.warga_id')
                     ->where('p.status', '=', 'lunas');
            })
            ->select(
                'w.id',
                'w.nama_lengkap',
                'w.alamat',
                'w.rt_id',
                'r.name as rt_name',
                DB::raw('COUNT(p.id) as total_lunas')
            )
            ->where('w.status', '=', 'aktif')
            ->groupBy('w.id', 'w.nama_lengkap', 'w.alamat', 'w.rt_id', 'r.name')
            ->having('total_lunas', '>', 0)
            ->orderBy('total_lunas', 'DESC')
            ->orderBy('w.nama_lengkap', 'ASC')
            ->limit(10)
            ->get();

        // LIST PERIODE UNIK UNTUK DROPDOWN
        $semuaPeriode = Pembayaran::select('periode')
            ->distinct()
            ->orderBy('periode', 'desc')
            ->get();

        return view('pages.admin.index', compact(
            'totalWarga',
            'totalTagihan',
            'totalPembayaran',
            'totalRt',
            'tagihanBulanIni',
            'tingkatLunas',
            'chartPaymentData',
            'totalLakiLaki',
            'totalPerempuan',
            'rtStats',
            'semuaPeriode',
            'selectedPeriode',
            'topWarga'
        ));
    }

    /**
     * Hitung statistik per RT berdasarkan periode
     * 
     * @param string $periode Format: YYYY-MM
     * @return array
     */
    private function calculateRtStatisticsByPeriode($periode)
    {
        $tarifPerBulan = 30000;
        $rts = Rt::orderBy('name')->get();
        $rtStats = [];

        foreach ($rts as $rt) {
            $totalWarga = Warga::where('rt_id', $rt->id)->count();

            $totalPembayaran = Pembayaran::where('rt_id', $rt->id)
                ->where('status', 'lunas')
                ->where('periode', $periode)
                ->sum('jumlah');

            $wargaBelumBayar = Warga::where('rt_id', $rt->id)
                ->whereDoesntHave('pembayaran', function ($query) use ($periode) {
                    $query->where('periode', $periode)
                          ->where('status', 'lunas');
                })
                ->count();

            $totalTunggakan = $wargaBelumBayar * $tarifPerBulan;

            $rtStats[] = [
                'name'             => $rt->name,
                'total_warga'      => $totalWarga,
                'total_pembayaran' => (float) $totalPembayaran,
                'total_tunggakan'  => (float) $totalTunggakan,
            ];
        }

        return $rtStats;
    }

    /**
     * Ganti password admin via dropdown navbar
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePassword(Request $request)
    {
        // Validasi input
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed'
        ]);

        // Ambil data admin dari session login
        $admin = Auth::guard('admin')->user();

        // Verifikasi password lama
        if (!Hash::check($request->current_password, $admin->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama salah'
            ]);
        }

        // Simpan password baru (di-hash)
        $admin->password = Hash::make($request->new_password);
        $admin->save();

        // Logging aktivitas
        Log::info('Admin password changed', [
            'admin_id' => $admin->id,
            'username' => $admin->username,
            'updated_at' => now(),
            'ip' => $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diganti!'
        ]);
    }
}
