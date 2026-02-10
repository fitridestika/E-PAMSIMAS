<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    /**
     * Lihat Semua Tagihan Warga & Generate Otomatis
     */
    public function index(Request $request)
    {
        $warga = $request->user();

        // Generate tagihan otomatis setiap akses
        $this->generateTagihanOtomatis($warga);

        // Ambil semua tagihan
        $tagihan = Pembayaran::where('warga_id', $warga->id)
            ->orderBy('periode', 'desc')
            ->get();

        // Pisahkan statusnya
        $belumLunas = $tagihan->where('status', 'pending')->values();
        $sudahLunas = $tagihan->where('status', 'lunas')->values();

        return response()->json([
            'success' => true,
            'data' => [
                'belum_lunas' => $belumLunas->map(function($item) {
                    return [
                        'id' => $item->id,
                        'periode' => $item->periode,
                        'jumlah' => (float) $item->jumlah,
                        'status' => $item->status,
                    ];
                }),
                'sudah_lunas' => $sudahLunas->map(function($item) {
                    return [
                        'id' => $item->id,
                        'periode' => $item->periode,
                        'jumlah' => (float) $item->jumlah,
                        'tanggal_bayar' => $item->tanggal ? $item->tanggal->format('Y-m-d H:i:s') : null,
                        'status' => $item->status,
                    ];
                }),
                'total_belum_lunas' => (float) $belumLunas->sum('jumlah'),
                'total_sudah_lunas' => (float) $sudahLunas->sum('jumlah'),
                'jumlah_belum_lunas' => $belumLunas->count(),
                'jumlah_sudah_lunas' => $sudahLunas->count(),
            ]
        ], 200);
    }

    /**
     * Generate Tagihan Bulanan Otomatis Dari Bulan Pendaftaran Sampai Bulan Sekarang
     */
    private function generateTagihanOtomatis($warga)
    {
        $tanggalDaftar = Carbon::parse($warga->created_at)->startOfMonth();
        $bulanSekarang = Carbon::now()->startOfMonth();
        $tarifBulanan = 30000;

        while ($tanggalDaftar <= $bulanSekarang) {
            $periode = $tanggalDaftar->format('Y-m');
            $tagihanAda = Pembayaran::where('warga_id', $warga->id)
                ->where('periode', $periode)
                ->exists();
            if (!$tagihanAda) {
                Pembayaran::create([
                    'warga_id' => $warga->id,
                    'rt_id' => $warga->rt_id ?? null,
                    'periode' => $periode,
                    'jumlah' => $tarifBulanan,
                    'status' => 'pending',
                    'keterangan' => 'Tagihan otomatis bulan ' . $tanggalDaftar->translatedFormat('F Y'),
                    'tanggal' => null, // Wajib agar tidak error
                ]);
            }
            $tanggalDaftar->addMonth();
        }
    }

    /**
     * Detail Tagihan Tertentu
     */
    public function show(Request $request, $id)
    {
        $warga = $request->user();

        $tagihan = Pembayaran::where('warga_id', $warga->id)
            ->where('id', $id)
            ->with('rt')
            ->first();

        if (!$tagihan) {
            return response()->json([
                'success' => false,
                'message' => 'Tagihan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $tagihan->id,
                'periode' => $tagihan->periode,
                'jumlah' => (float) $tagihan->jumlah,
                'tanggal' => $tagihan->tanggal ? $tagihan->tanggal->format('Y-m-d H:i:s') : null,
                'status' => $tagihan->status,
                'keterangan' => $tagihan->keterangan,
                'rt' => $tagihan->rt ? $tagihan->rt->name : null,
            ]
        ], 200);
    }

    /**
     * Riwayat Pembayaran (Tagihan yang sudah lunas)
     */
    public function history(Request $request)
    {
        $warga = $request->user();

        $history = Pembayaran::where('warga_id', $warga->id)
            ->where('status', 'lunas')
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $history->map(function($item) {
                return [
                    'id' => $item->id,
                    'periode' => $item->periode,
                    'jumlah' => (float) $item->jumlah,
                    'tanggal_bayar' => $item->tanggal ? $item->tanggal->format('Y-m-d H:i:s') : null,
                    'keterangan' => $item->keterangan,
                ];
            }),
            'total_pembayaran' => (float) $history->sum('jumlah'),
        ], 200);
    }
}
