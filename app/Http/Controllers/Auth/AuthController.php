<?php 

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Rt;
use Exception; 

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|min:8|max:15',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->only('username'))
                ->with('error', 'Pastikan username dan password terisi dengan benar!');
        }

        try {
            // ======================
            // Cek login Admin
            // ======================
            if (Auth::guard('admin')->attempt(['username' => $request->username, 'password' => $request->password])) {
                toast('Selamat Datang Admin!', 'success');
                return redirect()->route('admin.dashboard');

            // ======================
            // Cek login RT
            // ======================
            } elseif (Auth::guard('rt')->attempt(['username' => $request->username, 'password' => $request->password])) {
                $rt = Auth::guard('rt')->user();
                toast('Selamat Datang RT!', 'success');
                return redirect()->route('rt.dashboard', ['rt_id' => $rt->id]);

            // ======================
            // Cek login User Biasa
            // ======================
            } elseif (Auth::guard('web')->attempt(['username' => $request->username, 'password' => $request->password])) {
                toast('Selamat Datang Warga!', 'success');
                return redirect()->route('user.dashboard');

            } else {
                return redirect()->back()
                    ->withInput($request->only('username'))
                    ->with('error', 'Username atau password yang Anda masukkan salah!');
            }
        } catch (Exception $e) {
            // Tangkap semua error database dan tampilkan sebagai alert
            return redirect()->back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password yang Anda masukkan salah!');
        }
    }

    // ======================
    // Logout Admin
    // ======================
    public function admin_logout() {
        Auth::guard('admin')->logout();
        toast('Berhasil logout Admin!', 'success');
        return redirect('/');
    }

    // ======================
    // Logout RT
    // ======================
    public function rt_logout() {
        Auth::guard('rt')->logout();
        toast('Berhasil logout RT!', 'success');
        return redirect('/');
    }

    // ======================
    // Logout User
    // ======================
    public function user_logout() {
        Auth::guard('web')->logout();
        toast('Berhasil logout Warga!', 'success');
        return redirect('/');
    }


}
