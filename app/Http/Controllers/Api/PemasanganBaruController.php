<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PemasanganBaru;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PemasanganBaruController extends Controller
{
    /**
     * Submit Pengajuan Pemasangan Baru (Tanpa Auth)
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'rt_id' => 'required|integer|exists:rts,id',
            'foto_kk' => 'required|image|mimes:jpeg,jpg,png', // ✅ Tanpa max size
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // ✅ Upload foto KK
            $fotoKk = null;
            if ($request->hasFile('foto_kk')) {
                $fotoKk = $request->file('foto_kk')->store('foto_kk', 'public');
            }

            // Simpan data pengajuan
            $pengajuan = PemasanganBaru::create([
                'rt_id' => $request->rt_id,
                'nama_lengkap' => $request->nama_lengkap,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'foto_kk' => $fotoKk,
                'status' => 'pending',
            ]);

            // Load relasi RT
            $pengajuan->load('rt');

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan pemasangan berhasil dikirim. Mohon tunggu konfirmasi dari admin.',
                'data' => [
                    'id' => $pengajuan->id,
                    'nama_lengkap' => $pengajuan->nama_lengkap,
                    'alamat' => $pengajuan->alamat,
                    'no_hp' => $pengajuan->no_hp,
                    'jenis_kelamin' => $pengajuan->jenis_kelamin,
                    'tanggal_lahir' => is_object($pengajuan->tanggal_lahir) 
                        ? $pengajuan->tanggal_lahir->format('Y-m-d') 
                        : $pengajuan->tanggal_lahir,
                    'rt' => $pengajuan->rt ? $pengajuan->rt->name : null,
                    'foto_kk_url' => $fotoKk ? asset('storage/' . $fotoKk) : null,
                    'status' => $pengajuan->status,
                    'tanggal_pengajuan' => $pengajuan->created_at->format('d-m-Y H:i'),
                ]
            ], 201);

        } catch (\Exception $e) {
            // ✅ Hapus file jika ada error
            if (isset($fotoKk) && $fotoKk) {
                Storage::disk('public')->delete($fotoKk);
            }

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cek Status Pengajuan berdasarkan No HP
     */
    public function checkStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_hp' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Cari pengajuan berdasarkan no_hp (ambil yang terbaru)
            $pengajuan = PemasanganBaru::where('no_hp', $request->no_hp)
                ->with('rt')
                ->latest()
                ->first();

            if (!$pengajuan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pengajuan tidak ditemukan dengan nomor HP tersebut'
                ], 404);
            }

            // Response berbeda tergantung status
            $response = [
                'success' => true,
                'data' => [
                    'nama_lengkap' => $pengajuan->nama_lengkap,
                    'status' => $pengajuan->status,
                    'tanggal_pengajuan' => $pengajuan->created_at->format('d-m-Y H:i'),
                ]
            ];

            // Jika sudah aktif (disetujui), tampilkan nomor pendaftaran & kode akses
            if ($pengajuan->status === 'aktif') {
                $response['data']['nomor_pendaftaran'] = $pengajuan->nomor_pendaftaran;
                $response['data']['kode_akses'] = $pengajuan->plain_kode_akses;
                $response['data']['catatan_admin'] = $pengajuan->catatan_admin;
                $response['message'] = 'Pengajuan Anda telah disetujui. Silakan simpan Nomor Pendaftaran dan Kode Akses untuk login.';
            } elseif ($pengajuan->status === 'nonaktif') {
                $response['data']['catatan_admin'] = $pengajuan->catatan_admin;
                $response['message'] = 'Pengajuan Anda ditolak atau dinonaktifkan.';
            } else {
                // Status pending
                $response['message'] = 'Pengajuan Anda masih dalam proses review. Mohon tunggu konfirmasi admin.';
            }

            return response()->json($response, 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
