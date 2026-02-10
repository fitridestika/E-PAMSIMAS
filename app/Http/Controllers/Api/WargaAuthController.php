<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WargaAuthController extends Controller
{
    /**
     * Login API untuk Warga
     * Menggunakan nomor_pendaftaran dan plain_kode_akses
     */
    public function login(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nomor_pendaftaran' => 'required|string',
            'plain_kode_akses' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak lengkap',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cari warga berdasarkan nomor pendaftaran (case-insensitive)
        $warga = Warga::whereRaw('LOWER(nomor_pendaftaran) = ?', [
            strtolower($request->nomor_pendaftaran)
        ])->first();

        // Cek apakah warga ditemukan
        if (!$warga) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor pendaftaran tidak ditemukan'
            ], 401);
        }

        // Cek apakah kode akses cocok (case-insensitive)
        if (strtolower($warga->plain_kode_akses) !== strtolower($request->plain_kode_akses)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode akses salah'
            ], 401);
        }

        // Cek status warga
        if ($warga->status !== 'aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda belum aktif. Silakan hubungi admin.'
            ], 403);
        }

        // Buat token untuk warga
        $token = $warga->createToken('pamsimas-mobile-app')->plainTextToken;

        // Load relasi RT
        $warga->load('rt');

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'warga' => [
                    'id' => $warga->id,
                    'nomor_pendaftaran' => $warga->nomor_pendaftaran,
                    'nama_lengkap' => $warga->nama_lengkap,
                    'alamat' => $warga->alamat,
                    'no_hp' => $warga->no_hp,
                    'jenis_kelamin' => $warga->jenis_kelamin,
                    'tanggal_lahir' => $warga->tanggal_lahir,
                    'status' => $warga->status,
                    'rt' => $warga->rt ? $warga->rt->name : null,
                ],
                'token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 200);
    }

    /**
     * Logout API
     */
    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ], 200);
    }

    /**
     * Get Profile Warga yang sedang login
     */
    public function profile(Request $request)
    {
        $warga = $request->user();
        
        // Load relasi RT
        $warga->load('rt');

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $warga->id,
                'nomor_pendaftaran' => $warga->nomor_pendaftaran,
                'nama_lengkap' => $warga->nama_lengkap,
                'alamat' => $warga->alamat,
                'no_hp' => $warga->no_hp,
                'jenis_kelamin' => $warga->jenis_kelamin,
                'tanggal_lahir' => $warga->tanggal_lahir,
                'status' => $warga->status,
                'rt' => $warga->rt ? $warga->rt->name : null,
                'created_at' => $warga->created_at, // ✅ TAMBAHAN 1: Tanggal pendaftaran
                'plain_kode_akses' => $warga->plain_kode_akses, // ✅ TAMBAHAN 2: Kode akses
            ]
        ], 200);
    }

    /**
     * Update Profile Warga
     * Field yang bisa diedit: nama_lengkap, alamat, no_hp, jenis_kelamin, tanggal_lahir
     * Field yang TIDAK bisa diedit: nomor_pendaftaran, plain_kode_akses, rt_id, status
     */
    public function updateProfile(Request $request)
    {
        $warga = $request->user();

        // Validasi input
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data warga (hanya field yang diizinkan)
        $warga->update([
            'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        // Load relasi RT
        $warga->load('rt');

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => [
                'id' => $warga->id,
                'nomor_pendaftaran' => $warga->nomor_pendaftaran,
                'nama_lengkap' => $warga->nama_lengkap,
                'alamat' => $warga->alamat,
                'no_hp' => $warga->no_hp,
                'jenis_kelamin' => $warga->jenis_kelamin,
                'tanggal_lahir' => $warga->tanggal_lahir,
                'status' => $warga->status,
                'rt' => $warga->rt ? $warga->rt->name : null,
                'created_at' => $warga->created_at, // ✅ TAMBAHAN: Konsistensi
                'plain_kode_akses' => $warga->plain_kode_akses, // ✅ TAMBAHAN: Konsistensi
            ]
        ], 200);
    }
}
