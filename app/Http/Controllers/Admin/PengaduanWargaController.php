<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengaduanWarga;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PengaduanWargaController extends Controller
{
    /**
     * Menampilkan daftar pengaduan dengan pencarian dan pagination
     */
    public function index(Request $request)
    {
        $query = PengaduanWarga::with('warga');

        // Filter pencarian
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%")
                  ->orWhereHas('warga', function($q) use ($search) {
                      $q->where('nama_lengkap', 'like', "%{$search}%");
                  });
            });
        }

        // Sorting dengan direction parameter
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        $allowedSorts = ['id', 'judul', 'status', 'created_at'];
        
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderByDesc('created_at');
        }

        // Pagination dengan append query parameters
        $laporan = $query->paginate(10);
        $laporan->appends($request->only(['q', 'sort', 'direction']));

        return view('pages.admin.pengaduan-warga.index', compact('laporan'));
    }

    /**
     * Menampilkan detail pengaduan (untuk modal AJAX)
     */
    public function show($id)
    {
        try {
            // Log untuk debugging
            Log::info("Mengakses detail pengaduan ID: {$id}");
            
            // Cek apakah request dari AJAX
            if (!request()->ajax() && !request()->wantsJson()) {
                Log::warning("Akses non-AJAX ke pengaduan show ID: {$id}");
                return redirect()->route('admin.pengaduan-warga.index')
                    ->with('warning', 'Akses tidak valid');
            }

            // Ambil data dengan relasi warga
            $laporan = PengaduanWarga::with('warga')->findOrFail($id);
            
            Log::info("Data pengaduan ID {$id} berhasil dimuat", [
                'judul' => $laporan->judul,
                'status' => $laporan->status,
                'has_lampiran' => !empty($laporan->lampiran)
            ]);

            // Return JSON dengan struktur yang jelas + lampiran
            return response()->json([
                'id' => $laporan->id,
                'judul' => $laporan->judul,
                'isi' => $laporan->isi,
                'status' => $laporan->status,
                'tanggapan_admin' => $laporan->tanggapan_admin,
                'lampiran' => $laporan->lampiran, 
                'lampiran_url' => $laporan->lampiran ? asset('storage/' . $laporan->lampiran) : null,
                'created_at' => $laporan->created_at,
                'updated_at' => $laporan->updated_at,
                'warga' => $laporan->warga ? [
                    'id' => $laporan->warga->id,
                    'nama_lengkap' => $laporan->warga->nama_lengkap,
                    'no_hp' => $laporan->warga->no_hp ?? null,
                ] : null
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error("Pengaduan ID {$id} tidak ditemukan");
            
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan'
            ], 404);

        } catch (\Exception $e) {
            Log::error("Error saat mengambil detail pengaduan ID {$id}: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat data',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

  /**
 * Menanggapi pengaduan oleh admin
 * UPDATED: Set is_read_by_user = false saat admin tanggapi
 */
public function tanggapi(Request $request, $id)
{
    try {
        Log::info("Admin menanggapi pengaduan ID: {$id}");

        $laporan = PengaduanWarga::findOrFail($id);

        // Validasi
        $validated = $request->validate([
            'tanggapan_admin' => 'required|string',
            'status' => 'required|in:diproses,selesai',
        ], [
            'tanggapan_admin.required' => 'Tanggapan wajib diisi',
            'status.required' => 'Status wajib dipilih',
            'status.in' => 'Status tidak valid. Pilih "Diproses" atau "Selesai"',
        ]);

        // Cek apakah status berubah dari menunggu
        $statusBerubah = $laporan->status === 'menunggu' && 
                        in_array($validated['status'], ['diproses', 'selesai']);

        // Update data pengaduan
        $laporan->update([
            'tanggapan_admin' => $validated['tanggapan_admin'],
            'status' => $validated['status'],
            'is_read_by_user' => $statusBerubah ? false : $laporan->is_read_by_user,
        ]);

        Log::info("Pengaduan ID {$id} berhasil ditanggapi", [
            'status_baru' => $validated['status'],
            'is_read_by_user' => $laporan->is_read_by_user,
            'admin' => auth()->user()->name ?? 'Unknown'
        ]);

        Alert::success('Berhasil!', 'Tanggapan telah disimpan dan dikirim ke warga');
        
        return redirect()->route('admin.pengaduan-warga.index', $request->only(['q', 'page', 'sort', 'direction']));
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::warning("Validasi gagal saat menanggapi pengaduan ID {$id}", [
            'errors' => $e->errors()
        ]);

        Alert::error('Gagal!', 'Periksa kembali form Anda');
        return back()->withErrors($e->errors())->withInput();

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        Log::error("Pengaduan ID {$id} tidak ditemukan saat proses tanggapan");

        Alert::error('Gagal!', 'Pengaduan tidak ditemukan');
        return redirect()->route('admin.pengaduan-warga.index');

    } catch (\Exception $e) {
        Log::error("Error saat menanggapi pengaduan ID {$id}: " . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        Alert::error('Gagal!', 'Terjadi kesalahan saat menyimpan tanggapan');
        return back()->withInput();
    }
}

    /**
     * Menghapus pengaduan
     * UPDATED: Menghapus file lampiran juga
     */
    public function destroy($id)
    {
        try {
            Log::info("Admin menghapus pengaduan ID: {$id}");

            $laporan = PengaduanWarga::findOrFail($id);
            $judul = $laporan->judul;
            
            // Hapus file lampiran jika ada
            if ($laporan->lampiran && Storage::disk('public')->exists($laporan->lampiran)) {
                Storage::disk('public')->delete($laporan->lampiran);
                Log::info("File lampiran berhasil dihapus: {$laporan->lampiran}");
            }
            
            $laporan->delete();

            Log::info("Pengaduan ID {$id} berhasil dihapus", [
                'judul' => $judul,
                'admin' => auth()->user()->name ?? 'Unknown'
            ]);

            // Return JSON untuk AJAX request
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengaduan berhasil dihapus'
                ], 200);
            }

            Alert::success('Berhasil!', 'Pengaduan berhasil dihapus');
            return redirect()->route('admin.pengaduan-warga.index');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error("Pengaduan ID {$id} tidak ditemukan saat proses hapus");

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengaduan tidak ditemukan'
                ], 404);
            }

            Alert::error('Gagal!', 'Pengaduan tidak ditemukan');
            return redirect()->route('admin.pengaduan-warga.index');

        } catch (\Exception $e) {
            Log::error("Error saat menghapus pengaduan ID {$id}: " . $e->getMessage());

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            Alert::error('Gagal!', 'Gagal menghapus pengaduan');
            return back();
        }
    }
}
