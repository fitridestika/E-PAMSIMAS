<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PengaduanWarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanWargaController extends Controller
{
    public function index(Request $request)
    {
        $warga = $request->user();

        $data = PengaduanWarga::where('warga_id', $warga->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->lampiran_url = $item->lampiran ? asset('storage/' . $item->lampiran) : null;
                return $item;
            });

        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function store(Request $request)
    {
        $warga = $request->user();

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'lampiran' => 'nullable|image'
        ]);

        $lampiran = null;
        if ($request->hasFile('lampiran')) {
            $lampiran = $request->file('lampiran')->store('lampiran_pengaduan', 'public');
        }

        $pengaduan = PengaduanWarga::create([
            'warga_id' => $warga->id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'lampiran' => $lampiran,
            'status' => 'menunggu',
            'is_read_by_user' => true // Pengaduan baru otomatis sudah dibaca
        ]);

        $pengaduan->lampiran_url = $lampiran ? asset('storage/' . $lampiran) : null;

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dikirim',
            'data' => $pengaduan
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $warga = $request->user();

        $data = PengaduanWarga::where('warga_id', $warga->id)
            ->where('id', $id)
            ->first();

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Pengaduan tidak ditemukan'], 404);
        }

        $data->lampiran_url = $data->lampiran ? asset('storage/' . $data->lampiran) : null;

        return response()->json(['success' => true, 'data' => $data], 200);
    }

    public function destroy(Request $request, $id)
    {
        $warga = $request->user();

        // Cari pengaduan milik warga yang login
        $pengaduan = PengaduanWarga::where('warga_id', $warga->id)
            ->where('id', $id)
            ->first();

        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan'
            ], 404);
        }

        // Hapus file lampiran jika ada
        if ($pengaduan->lampiran && Storage::disk('public')->exists($pengaduan->lampiran)) {
            Storage::disk('public')->delete($pengaduan->lampiran);
        }

        // Hapus data pengaduan dari database
        $pengaduan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dihapus'
        ], 200);
    }

    /**
     * Hitung jumlah notifikasi belum dibaca
     */
    public function getUnreadCount(Request $request)
    {
        $warga = $request->user();
        
        $count = PengaduanWarga::where('warga_id', $warga->id)
            ->where('is_read_by_user', false)
            ->whereIn('status', ['diproses', 'selesai'])
            ->count();
        
        return response()->json([
            'success' => true,
            'unread_count' => $count
        ], 200);
    }

    /**
     * Tandai pengaduan sudah dibaca
     */
    public function markAsRead(Request $request, $id)
    {
        $warga = $request->user();
        
        $pengaduan = PengaduanWarga::where('warga_id', $warga->id)
            ->where('id', $id)
            ->first();
        
        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan'
            ], 404);
        }
        
        // Update is_read_by_user jadi true
        $pengaduan->update(['is_read_by_user' => true]);
        
        return response()->json([
            'success' => true,
            'message' => 'Pengaduan ditandai sudah dibaca'
        ], 200);
    }
}
