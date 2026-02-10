<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PemasanganBaru;
use App\Models\Warga;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class PemasanganBaruController extends Controller
{
    // Menampilkan daftar pengajuan pemasangan baru dengan search & sorting
    public function index(Request $request)
    {
        $query = PemasanganBaru::query();

        // Filter hanya status pending (atau semua jika ingin ditampilkan semua)
        // $query->where('status', 'pending');

        // Live Search
        if ($request->has('q') && $request->q != '') {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortColumn = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');

        // Validasi kolom yang bisa di-sort
        $allowedSortColumns = ['id', 'nama_lengkap', 'alamat', 'no_hp', 'jenis_kelamin', 'status', 'created_at'];
        if (!in_array($sortColumn, $allowedSortColumns)) {
            $sortColumn = 'created_at';
        }

        // Validasi sort order
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query->orderBy($sortColumn, $sortOrder);

        // Ambil data
        $data = $query->get();

        return view('pages.admin.pemasangan-baru.index', compact('data'));
    }

    // Menampilkan detail pengajuan (untuk modal atau ajax)
   public function show($id)
{
    $ajuan = PemasanganBaru::with('rt')->findOrFail($id);
    
    // Format data untuk memastikan rt ditampilkan dengan benar
    $data = $ajuan->toArray();
    
    // Ambil nilai rt_id sebagai rt (atau nama rt jika ada relasi)
    if (isset($ajuan->rt) && $ajuan->rt) {
        $data['rt'] = $ajuan->rt->nama_rt ?? $ajuan->rt_id; // Sesuaikan dengan field di tabel RT
    } else {
        $data['rt'] = $ajuan->rt_id ?? '-';
    }
    
    return response()->json($data);
}
    // Proses verifikasi pemasangan baru oleh admin
    public function verifikasi(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $ajuan = PemasanganBaru::findOrFail($id);

            // Jika status yang dikirim adalah 'nonaktif', berarti admin menolak
            if ($request->status === 'nonaktif') {
                $ajuan->update([
                    'status' => 'nonaktif',
                    'catatan_admin' => $request->catatan_admin,
                ]);

                DB::commit();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Pengajuan berhasil ditolak'
                ]);
            }

            // Proses verifikasi dan aktivasi
            // Generate nomor pendaftaran unik
            $nomor = $this->generateNomorPendaftaran();

            // Generate kode akses random 6 karakter
            $kode = $this->generateKodeAkses();

            // Pindahkan data ke tabel warga
            Warga::create([
                'rt_id' => $ajuan->rt_id,
                'nomor_pendaftaran' => $nomor,
                'nama_lengkap' => $ajuan->nama_lengkap,
                'alamat' => $ajuan->alamat,
                'no_hp' => $ajuan->no_hp,
                'jenis_kelamin' => $ajuan->jenis_kelamin,
                'tanggal_lahir' => $ajuan->tanggal_lahir,
                'kode_akses' => Hash::make($kode),
                'plain_kode_akses' => $kode,
                'status' => 'aktif',
            ]);

            // Update status dan set nomor/kode di pengajuan
            $ajuan->update([
                'status' => 'aktif',
                'nomor_pendaftaran' => $nomor,
                'kode_akses' => $kode,
                'plain_kode_akses' => $kode,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Ajuan pemasangan berhasil diverifikasi dan warga sudah aktif'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage()
            ], 500);
        }
    }

    // Hapus pengajuan pemasangan baru
    public function destroy($id)
    {
        try {
            $ajuan = PemasanganBaru::findOrFail($id);
            $ajuan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage()
            ], 500);
        }
    }

    // Generate nomor pendaftaran unik
    private function generateNomorPendaftaran()
    {
        $last = Warga::orderBy('id', 'desc')->first();
        $next = $last ? $last->id + 1 : 1;
        $nomor = 'W' . str_pad($next, 5, '0', STR_PAD_LEFT);

        while (Warga::where('nomor_pendaftaran', $nomor)->exists()) {
            $next++;
            $nomor = 'W' . str_pad($next, 5, '0', STR_PAD_LEFT);
        }
        return $nomor;
    }

    // Generate kode akses acak 6 digit
    private function generateKodeAkses()
    {
        do {
            $kode = strtoupper(Str::random(6));
        } while (Warga::where('plain_kode_akses', $kode)->exists());

        return $kode;
    }
}