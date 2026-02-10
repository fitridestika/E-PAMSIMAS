<?php  

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\Rt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class WargaController extends Controller
{
    /**
     * Menampilkan halaman index dengan data warga
     */
 
    public function index(Request $request)
    {
        try {
            $query = Warga::with('rt');

            // ✅ Searching
            if ($request->has('search') && $request->search != '') {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', '%' . $search . '%')
                    ->orWhere('alamat', 'like', '%' . $search . '%')
                    ->orWhere('no_hp', 'like', '%' . $search . '%')
                    ->orWhere('nomor_pendaftaran', 'like', '%' . $search . '%')
                    ->orWhereHas('rt', function($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    });
                });
            }

            // ✅ Sorting - UPDATED untuk match dengan view
            $sortField = $request->get('sortfield', 'id'); // Default sort by id (untuk kolom No)
            $sortOrder = $request->get('sortorder', 'desc'); // Default descending
            
            // ✅ Security: Validasi field yang diizinkan untuk sorting
            $allowedSortFields = ['id', 'nama_lengkap', 'created_at', 'no_hp', 'jenis_kelamin', 'status'];
            if (!in_array($sortField, $allowedSortFields)) {
                $sortField = 'id';
            }
            
            // ✅ Validasi sort order
            if (!in_array($sortOrder, ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }
            
            $query->orderBy($sortField, $sortOrder);

            // ✅ Pagination
            $data = $query->paginate(10);
            $data->appends($request->all());

            // ✅ Load semua RT untuk dropdown modal
            $rts = Rt::orderBy('name', 'asc')->get();

            return view('pages.admin.warga.index', compact('data', 'rts'));

        } catch (\Exception $e) {
            Log::error('Error in WargaController@index: ' . $e->getMessage());
            
            Alert::error('Gagal!', 'Terjadi kesalahan saat memuat data warga');
            return view('pages.admin.warga.index', [
                'data' => collect(),
                'rts' => Rt::all()
            ]);
        }
    }

    /**
     * Simpan data warga baru (dari Modal)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rt_id' => 'required|exists:rts,id',
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|min:10|max:13|regex:/^08[0-9]{8,11}$/|unique:wargas,no_hp',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
        ], [
            'rt_id.required' => 'RT wajib dipilih',
            'rt_id.exists' => 'RT tidak valid',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter',
            'alamat.required' => 'Alamat wajib diisi',
            'no_hp.required' => 'No HP wajib diisi',
            'no_hp.min' => 'No HP minimal 10 digit',
            'no_hp.max' => 'No HP maksimal 13 digit',
            'no_hp.regex' => 'Format No HP harus 08XXXXXXXXXX (10-13 digit)',
            'no_hp.unique' => 'No HP sudah terdaftar',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // ✅ Generate nomor pendaftaran urut
            $nomorPendaftaran = $this->generateNomorPendaftaran();
            
            // ✅ Generate kode akses random 6 karakter
            $kodeAkses = $this->generateKodeAksesRandom();
            
            $warga = Warga::create([
                'rt_id' => $request->rt_id,
                'nomor_pendaftaran' => $nomorPendaftaran,
                'nama_lengkap' => $request->nama_lengkap,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'kode_akses' => Hash::make($kodeAkses),
                'plain_kode_akses' => $kodeAkses,
                'status' => 'aktif',
            ]);

            DB::commit();
            
            Log::info('Warga created successfully', [
                'warga_id' => $warga->id,
                'nomor_pendaftaran' => $nomorPendaftaran,
                'kode_akses' => $kodeAkses,
                'nama' => $warga->nama_lengkap
            ]);

            Alert::success(
                'Berhasil!', 
                "Warga '{$warga->nama_lengkap}' berhasil ditambahkan!\n\n" .
                "No. Pendaftaran: {$nomorPendaftaran}\n" .
                "Kode Akses: {$kodeAkses}\n\n" .
                "Harap simpan informasi ini untuk login warga"
            );
            
            return redirect()->route('admin.warga.index');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error creating warga: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->except(['_token'])
            ]);
            
            Alert::error('Gagal!', 'Gagal menambahkan data warga: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Generate nomor pendaftaran urut
     */
    private function generateNomorPendaftaran()
    {
        $lastWarga = Warga::orderBy('id', 'desc')->first();
        $nextNumber = $lastWarga ? $lastWarga->id + 1 : 1;
        $nomorPendaftaran = 'W' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
        
        while (Warga::where('nomor_pendaftaran', $nomorPendaftaran)->exists()) {
            $nextNumber++;
            $nomorPendaftaran = 'W' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
        }
        
        return $nomorPendaftaran;
    }

    /**
     * Generate kode akses random
     */
    private function generateKodeAksesRandom()
    {
        do {
            $kodeAkses = strtoupper(Str::random(6));
        } while (Warga::where('plain_kode_akses', $kodeAkses)->exists());
        
        return $kodeAkses;
    }

  /**
 * Update data warga (✅ FIXED: Data lama tetap tersimpan)
 */
public function update(Request $request, $id)
{
    try {
        $warga = Warga::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'rt_id' => 'required|exists:rts,id',
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'no_hp' => [
                'required',
                'string',
                'min:10',
                'max:13',
                'regex:/^08[0-9]{8,11}$/',
                'unique:wargas,no_hp,' . $id . ',id'
            ],
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
        ], [
            'rt_id.required' => 'RT wajib dipilih',
            'rt_id.exists' => 'RT tidak valid',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter',
            'alamat.required' => 'Alamat wajib diisi',
            'alamat.max' => 'Alamat maksimal 500 karakter',
            'no_hp.required' => 'No HP wajib diisi',
            'no_hp.min' => 'No HP minimal 10 digit',
            'no_hp.max' => 'No HP maksimal 13 digit',
            'no_hp.regex' => 'Format No HP harus 08XXXXXXXXXX (10-13 digit)',
            'no_hp.unique' => 'No HP sudah terdaftar oleh warga lain',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        // ✅ PENTING: Hanya update field yang wajib
        $warga->rt_id = $request->rt_id;
        $warga->nama_lengkap = $request->nama_lengkap;
        $warga->alamat = $request->alamat;
        $warga->no_hp = $request->no_hp;
        $warga->jenis_kelamin = $request->jenis_kelamin;
        
        // ✅ CRITICAL: Hanya update tanggal_lahir jika ada input dan tidak kosong
        if ($request->filled('tanggal_lahir')) {
            $warga->tanggal_lahir = $request->tanggal_lahir;
            Log::info('Tanggal lahir updated', ['new_value' => $request->tanggal_lahir]);
        } else {
            Log::info('Tanggal lahir NOT updated (keeping old value)', ['old_value' => $warga->tanggal_lahir]);
        }

        $warga->save();

        DB::commit();

        Log::info('Warga updated successfully', [
            'warga_id' => $warga->id,
            'tanggal_lahir_final' => $warga->tanggal_lahir
        ]);

        Alert::success('Berhasil!', "Data warga '{$warga->nama_lengkap}' berhasil diperbarui!");
        return redirect()->route('admin.warga.index');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        Alert::error('Gagal!', 'Data warga tidak ditemukan');
        return redirect()->route('admin.warga.index');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error updating warga: ' . $e->getMessage());
        
        Alert::error('Gagal!', 'Gagal memperbarui data warga: ' . $e->getMessage());
        return redirect()->back()->withInput();
    }
}
    /**
     * Hapus data warga
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $warga = Warga::findOrFail($id);
            $wargaNama = $warga->nama_lengkap;
            
            Log::info('Deleting warga: ' . $wargaNama . ' (ID: ' . $id . ')');
            
            // ✅ Auto-delete pembayaran terkait
            $deletedPembayaran = DB::table('pembayaran')
                ->where('warga_id', $id)
                ->delete();
            
            Log::info('Deleted ' . $deletedPembayaran . ' pembayaran records');
            
            // ✅ Delete warga
            $deleted = $warga->delete();
            Log::info('Warga deleted: ' . ($deleted ? 'SUCCESS' : 'FAILED'));

            DB::commit();

            Alert::success('Berhasil!', "Data warga '{$wargaNama}' dan {$deletedPembayaran} transaksi pembayaran berhasil dihapus!");
            return redirect()->route('admin.warga.index');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete error: ' . $e->getMessage());
            
            Alert::error('Gagal!', 'Error: ' . $e->getMessage());
            return redirect()->route('admin.warga.index');
        }
    }

    /**
     * Download formulir PDF warga
     */
    public function downloadPdf($id)
    {
        try {
            $data = Warga::with('rt')->findOrFail($id);

            $pdf = Pdf::loadView('pages.admin.warga.formulir', compact('data'))
                      ->setPaper('a4', 'portrait');

            $filename = 'Formulir_' . str_replace(' ', '_', $data->nama_lengkap) . '_' . date('Ymd') . '.pdf';
            
            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage());
            
            Alert::error('Gagal!', 'Gagal mengunduh formulir: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    // Optional methods
    public function show($id)
    {
        $warga = Warga::with('rt')->findOrFail($id);
        return view('pages.admin.warga.detail', ['data' => $warga]);
    }

    public function edit($id)
    {
        $data = Warga::findOrFail($id);   
        $rts = Rt::all(); 
        return view('pages.admin.warga.edit', compact('data', 'rts'));
    }

    public function create()
    {
        $rts = Rt::all();
        return view('pages.admin.warga.create', compact('rts'));
    }
}