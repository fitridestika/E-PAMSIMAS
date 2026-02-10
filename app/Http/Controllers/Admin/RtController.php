<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert; 

class RtController extends Controller
{
        public function index(Request $request)
    {
        try {
            $search = $request->get('search', '');
            
            // ✅ UPDATED: Ubah parameter untuk match dengan view
            $sortField = $request->get('sortfield', 'id'); // Default sort by id
            $sortOrder = $request->get('sortorder', 'desc'); // Default descending
            
            $perPage = 10;

            $query = Rt::query();

            // ✅ Searching
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // ✅ Security: Validasi field yang diizinkan untuk sorting
            $allowedSortFields = ['id', 'name', 'username', 'email', 'created_at'];
            if (!in_array($sortField, $allowedSortFields)) {
                $sortField = 'id';
            }
            
            // ✅ Validasi sort order
            if (!in_array($sortOrder, ['asc', 'desc'])) {
                $sortOrder = 'desc';
            }

            $rts = $query->withCount(['wargas', 'pembayaran'])
                ->orderBy($sortField, $sortOrder)
                ->paginate($perPage);
            
            // ✅ Append all request parameters to pagination links
            $rts->appends($request->all());

            return view('pages.admin.rt.index', compact(
                'rts',
                'search',
                'sortField',
                'sortOrder'
            ));

        } catch (\Exception $e) {
            Log::error('Error in RtController@index: ' . $e->getMessage());
            
            Alert::error('Gagal!', 'Terjadi kesalahan saat memuat data RT');
            return view('pages.admin.rt.index', [
                'rts' => collect(),
                'search' => '',
                'sortField' => 'id',
                'sortOrder' => 'desc'
            ]);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:rts,username|alpha_dash',
            'email' => 'required|email|max:255|unique:rts,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama RT wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $rt = Rt::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            DB::commit();
            Log::info('RT created successfully', ['rt_id' => $rt->id]);

            // ✅ UBAH JADI ALERT
            Alert::success('Berhasil!', "Data RT '{$rt->name}' berhasil ditambahkan!");
            return redirect()->route('admin.rt.index');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating RT: ' . $e->getMessage());
            
            // ✅ UBAH JADI ALERT
            Alert::error('Gagal!', 'Gagal menambahkan data RT: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $rt = Rt::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:rts,username,' . $id . '|alpha_dash',
                'email' => 'required|email|max:255|unique:rts,email,' . $id,
                'password' => 'nullable|string|min:8|confirmed',
            ], [
                'name.required' => 'Nama RT wajib diisi',
                'username.required' => 'Username wajib diisi',
                'username.unique' => 'Username sudah digunakan',
                'email.required' => 'Email wajib diisi',
                'email.unique' => 'Email sudah terdaftar',
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak cocok',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            $data = [
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $rt->update($data);
            DB::commit();
            Log::info('RT updated successfully', ['rt_id' => $rt->id]);

            // ✅ UBAH JADI ALERT
            Alert::success('Berhasil!', "Data RT '{$rt->name}' berhasil diperbarui!");
            return redirect()->route('admin.rt.index');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Alert::error('Gagal!', 'Data RT tidak ditemukan');
            return redirect()->route('admin.rt.index');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating RT: ' . $e->getMessage());
            
            Alert::error('Gagal!', 'Gagal memperbarui data RT: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $rt = Rt::findOrFail($id);
            
            $wargaCount = $rt->wargas()->count();
            $pembayaranCount = $rt->pembayaran()->count();

            if ($wargaCount > 0 || $pembayaranCount > 0) {
                // ✅ UBAH JADI ALERT
                Alert::warning('Peringatan!', "RT '{$rt->name}' tidak dapat dihapus karena memiliki {$wargaCount} warga dan {$pembayaranCount} transaksi pembayaran.");
                return redirect()->back();
            }

            $rtName = $rt->name;
            $rt->delete();
            DB::commit();
            Log::info('RT deleted successfully', ['rt_name' => $rtName]);

            // ✅ UBAH JADI ALERT
            Alert::success('Berhasil!', "Data RT '{$rtName}' berhasil dihapus!");
            return redirect()->route('admin.rt.index');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Alert::error('Gagal!', 'Data RT tidak ditemukan');
            return redirect()->route('admin.rt.index');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting RT: ' . $e->getMessage());
            
            Alert::error('Gagal!', 'Gagal menghapus data RT: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
