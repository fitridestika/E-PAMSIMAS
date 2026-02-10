<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pemberitahuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PemberitahuanController extends Controller
{
    /**
     * List pemberitahuan aktif (belum expired) + status sudah dibaca/belum
     * Sudah support hidden per user.
     */
    public function index(Request $request)
    {
        $warga = $request->user();

        // 1. Pemberitahuan UMUM (target_type = 'semua')
        //    - aktif
        //    - TIDAK di-hide oleh warga ini (is_hidden = 1 di pivot pemberitahuan_dibaca)
        $pemberitahuanUmum = Pemberitahuan::aktif()
            ->where('target_type', 'semua')
            ->whereDoesntHave('dibacaOleh', function ($q) use ($warga) {
                $q->where('warga_id', $warga->id)
                  ->where('is_hidden', true);
            })
            ->orderBy('prioritas', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. Pemberitahuan SPESIFIK (pivot pemberitahuan_warga_target)
        //    Untuk sementara belum pakai is_hidden di pivot spesifik
        $pemberitahuanSpesifik = $warga->pemberitahuanTarget()
            ->aktif()
            ->orderBy('prioritas', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // 3. Gabungkan & mapping ke response
        $list = $pemberitahuanUmum->merge($pemberitahuanSpesifik)
            ->sortByDesc('created_at')
            ->values()
            ->map(function ($item) use ($warga) {
                if ($item->target_type === 'spesifik') {
                    $pivot = $item->pivot ?? null;
                    $sudahDibaca = $pivot ? (bool) $pivot->is_read : false;
                } else {
                    $sudahDibaca = $item->sudahDibaca($warga->id);
                }

                return [
                    'id' => $item->id,
                    'judul' => $item->judul,
                    'isi' => $item->isi,
                    'kategori' => $item->kategori,
                    'prioritas' => $item->prioritas,
                    'tanggal_mulai' => $item->tanggal_mulai,
                    'tanggal_selesai' => $item->tanggal_selesai,
                    'is_active' => $item->is_active,
                    'created_at' => $item->created_at,
                    'sudah_dibaca' => $sudahDibaca,
                ];
            });

        return response()->json(['success' => true, 'data' => $list], 200);
    }

    /**
     * Detail pemberitahuan
     */
    public function show(Request $request, $id)
    {
        $warga = $request->user();
        $item  = Pemberitahuan::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Pemberitahuan tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $item->id,
                'judul' => $item->judul,
                'isi' => $item->isi,
                'kategori' => $item->kategori,
                'prioritas' => $item->prioritas,
                'tanggal_mulai' => $item->tanggal_mulai,
                'tanggal_selesai' => $item->tanggal_selesai,
                'is_active' => $item->is_active,
                'created_at' => $item->created_at,
                'sudah_dibaca' => $item->sudahDibaca($warga->id),
            ],
        ], 200);
    }

    /**
     * Tandai pemberitahuan sudah dibaca
     */
    public function markAsRead(Request $request, $id)
    {
        $warga        = $request->user();
        $pemberitahuan = Pemberitahuan::find($id);

        if (!$pemberitahuan) {
            return response()->json([
                'success' => false,
                'message' => 'Pemberitahuan tidak ditemukan',
            ], 404);
        }

        if ($pemberitahuan->target_type === 'spesifik') {
            // Spesifik: update pivot
            $warga->pemberitahuanTarget()->updateExistingPivot($id, [
                'is_read' => true,
                'read_at' => now(),
            ]);
        } else {
            // Umum: insert ke tabel pemberitahuan_dibaca
            $sudahDibaca = $pemberitahuan->dibacaOleh()
                ->where('warga_id', $warga->id)
                ->exists();

            if (!$sudahDibaca) {
                $pemberitahuan->dibacaOleh()->attach($warga->id, [
                    'dibaca_pada' => now(),
                    'is_hidden'   => false,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil ditandai sudah dibaca',
        ], 200);
    }

    /**
     * Hide pemberitahuan untuk user tertentu
     */
    public function hide(Request $request, $id)
    {
        $warga = $request->user();

        try {
            $pemberitahuan = Pemberitahuan::findOrFail($id);

            if ($pemberitahuan->target_type === 'spesifik') {
                // Spesifik: update pivot pemberitahuan_warga_target
                $exists = $warga->pemberitahuanTarget()
                    ->where('pemberitahuan_id', $id)
                    ->exists();

                if ($exists) {
                    $warga->pemberitahuanTarget()->updateExistingPivot($id, [
                        'is_hidden' => true,
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pemberitahuan tidak ditargetkan ke Anda',
                    ], 403);
                }
            } else {
                // Umum: gunakan tabel pemberitahuan_dibaca
                $existing = DB::table('pemberitahuan_dibaca')
                    ->where('warga_id', $warga->id)
                    ->where('pemberitahuan_id', $id)
                    ->first();

                if ($existing) {
                    DB::table('pemberitahuan_dibaca')
                        ->where('warga_id', $warga->id)
                        ->where('pemberitahuan_id', $id)
                        ->update(['is_hidden' => true]);
                } else {
                    DB::table('pemberitahuan_dibaca')->insert([
                        'warga_id'          => $warga->id,
                        'pemberitahuan_id'  => $id,
                        'dibaca_pada'       => now(),
                        'is_hidden'         => true,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ]);
                }
            }

            Log::info("Pemberitahuan ID {$id} di-hide oleh warga ID {$warga->id}");

            return response()->json([
                'success' => true,
                'message' => 'Pemberitahuan berhasil disembunyikan',
            ], 200);
        } catch (\Exception $e) {
            Log::error("Error hiding pemberitahuan: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyembunyikan pemberitahuan',
            ], 500);
        }
    }

    /**
     * Get jumlah pemberitahuan yang belum dibaca
     * Sudah exclude yang di-hide.
     */
    public function getUnreadCount(Request $request)
    {
        $warga = $request->user();

        // UMUM: aktif, tidak hidden, belum dibaca
        $pemberitahuanUmum = Pemberitahuan::aktif()
            ->where('target_type', 'semua')
            ->whereDoesntHave('dibacaOleh', function ($q) use ($warga) {
                $q->where('warga_id', $warga->id)
                  ->where('is_hidden', true);
            })
            ->get();

        $unreadUmum = $pemberitahuanUmum->filter(function ($item) use ($warga) {
            return !$item->sudahDibaca($warga->id);
        })->count();

        // SPESIFIK: belum dibaca (belum pakai is_hidden di pivot spesifik)
        $unreadSpesifik = $warga->pemberitahuanTarget()
            ->aktif()
            ->wherePivot('is_read', false)
            ->count();
        // nanti kalau pivot spesifik sudah punya is_hidden:
        // ->wherePivot('is_hidden', false)

        $totalUnread = $unreadUmum + $unreadSpesifik;

        return response()->json([
            'success'      => true,
            'unread_count' => $totalUnread,
            'detail'       => [
                'umum'     => $unreadUmum,
                'spesifik' => $unreadSpesifik,
            ],
        ], 200);
    }
}
