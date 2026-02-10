<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemberitahuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Artisan; 

class PemberitahuanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemberitahuan::with('createdBy');

        // Searching
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhere('isi', 'like', "%$search%")
                  ->orWhere('kategori', 'like', "%$search%");
            });
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        // ✅ UBAH dari get() menjadi paginate()
        $pemberitahuan = $query->paginate(10); // 10 data per halaman

        return view('pages.admin.pemberitahuan.index', compact('pemberitahuan', 'sortField', 'sortOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:pemadaman,pemeliharaan,tagihan,pengumuman,lainnya',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $validated['created_by'] = Auth::id();

        Pemberitahuan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pemberitahuan berhasil dibuat!'
        ]);
    }

    public function show($id)
    {
        $pemberitahuan = Pemberitahuan::findOrFail($id);
        return response()->json([
            'id' => $pemberitahuan->id,
            'judul' => $pemberitahuan->judul,
            'isi' => $pemberitahuan->isi,
            'kategori' => $pemberitahuan->kategori,
            'prioritas' => $pemberitahuan->prioritas,
            'tanggal_mulai' => $pemberitahuan->tanggal_mulai ? $pemberitahuan->tanggal_mulai->format('Y-m-d\TH:i') : null,
            'tanggal_selesai' => $pemberitahuan->tanggal_selesai ? $pemberitahuan->tanggal_selesai->format('Y-m-d\TH:i') : null,
            'created_at' => $pemberitahuan->created_at->format('d/m/Y H:i'),
            'updated_at' => $pemberitahuan->updated_at->format('d/m/Y H:i')
        ]);
    }

    public function update(Request $request, $id)
    {
        $pemberitahuan = Pemberitahuan::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:pemadaman,pemeliharaan,tagihan,pengumuman,lainnya',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $pemberitahuan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pemberitahuan berhasil diperbarui!'
        ]);
    }

    public function statistik($id)
    {
        try {
            $pemberitahuan = Pemberitahuan::findOrFail($id);

            if ($pemberitahuan->target_type === 'spesifik') {
                // Ambil statistik dari tabel pivot target spesifik
                $totalWarga = $pemberitahuan->targetWarga()->count();
                $sudahBaca = $pemberitahuan->targetWarga()->wherePivot('is_read', true)->count();
                $belumBaca = $totalWarga - $sudahBaca;
                
                // Ambil daftar pembaca (target spesifik)
                $pembaca = $pemberitahuan->targetWarga()
                    ->wherePivot('is_read', true)
                    ->orderByPivot('read_at', 'desc')
                    ->get()
                    ->map(function($warga) {
                        return [
                            'nama_lengkap' => $warga->nama_lengkap,
                            'rt_id' => $warga->rt_id,
                            'waktu_baca' => $warga->pivot->read_at 
                                ? \Carbon\Carbon::parse($warga->pivot->read_at)->format('d/m/Y H:i') 
                                : '-'
                        ];
                    });
            } else {
                // Ambil statistik dari seluruh warga (pemberitahuan umum)
                $totalWarga = \App\Models\Warga::count();
                $sudahBaca = $pemberitahuan->dibacaOleh()->count();
                $belumBaca = $totalWarga - $sudahBaca;
                
                // Ambil daftar pembaca (semua warga)
                $pembaca = $pemberitahuan->dibacaOleh()
                    ->whereNotNull('pemberitahuan_dibaca.dibaca_pada')
                    ->orderBy('pemberitahuan_dibaca.dibaca_pada', 'desc')
                    ->get()
                    ->map(function($warga) {
                        return [
                            'nama_lengkap' => $warga->nama_lengkap,
                            'rt_id' => $warga->rt_id,
                            'waktu_baca' => $warga->pivot->dibaca_pada
                                ? \Carbon\Carbon::parse($warga->pivot->dibaca_pada)->format('d/m/Y H:i') 
                                : '-'
                        ];
                    });
            }

            $persentaseBaca = $totalWarga > 0 ? round(($sudahBaca / $totalWarga) * 100, 1) : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'total_warga' => $totalWarga,
                    'sudah_baca' => $sudahBaca,
                    'belum_baca' => $belumBaca,
                    'persentase_baca' => $persentaseBaca,
                    'pembaca' => $pembaca
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error statistik pemberitahuan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat statistik: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            Log::info("Admin menghapus pemberitahuan ID: {$id}");

            $pemberitahuan = Pemberitahuan::findOrFail($id);
            $judul = $pemberitahuan->judul;
            
            $pemberitahuan->delete();

            Log::info("Pemberitahuan ID {$id} berhasil dihapus", [
                'judul' => $judul,
                'admin' => auth()->user()->name ?? 'Unknown'
            ]);

            // Return JSON untuk AJAX request
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pemberitahuan berhasil dihapus'
                ], 200);
            }

            Alert::success('Berhasil!', 'Pemberitahuan berhasil dihapus');
            return redirect()->route('admin.pemberitahuan.index');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error("Pemberitahuan ID {$id} tidak ditemukan saat proses hapus");

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pemberitahuan tidak ditemukan'
                ], 404);
            }

            Alert::error('Gagal!', 'Pemberitahuan tidak ditemukan');
            return redirect()->route('admin.pemberitahuan.index');

        } catch (\Exception $e) {
            Log::error("Error saat menghapus pemberitahuan ID {$id}: " . $e->getMessage());

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            Alert::error('Gagal!', 'Gagal menghapus pemberitahuan');
            return back();
        }
    }

    public function generateJatuhTempo()
    {
        try {
            \Artisan::call('pemberitahuan:jatuh-tempo');
            $output = \Artisan::output();
            return response()->json([
                'success' => true,
                'message' => 'Notifikasi jatuh tempo berhasil digenerate! ' . $output
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate: ' . $e->getMessage()
            ]);
        }
    }
}
