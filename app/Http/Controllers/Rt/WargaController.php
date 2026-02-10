<?php

namespace App\Http\Controllers\Rt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use Illuminate\Support\Facades\Auth;

class WargaController extends Controller
{
    public function index()
    {
        // ambil rt yang sedang login
        $rt = Auth::guard('rt')->user();

        // filter data warga berdasarkan rt_id RT yang login
        $data = Warga::where('rt_id', $rt->id)->paginate(10);

        return view('rt.warga.index', compact('data'));
    }

    public function create()
    {
        return view('rt.warga.create');
    }

    public function store(Request $request)
    {
        $rt = Auth::guard('rt')->user();

        $request->validate([
            'nama_lengkap' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        Warga::create([
            'rt_id' => $rt->id, // otomatis ikut RT login
            'nomor_pendaftaran' => uniqid('REG-'),
            'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin ?? 'L',
            'tanggal_lahir' => $request->tanggal_lahir,
            'status' => 'pending',
        ]);

        return redirect()->route('rt.warga.index')->with('success', 'Data warga berhasil ditambahkan.');
    }
}
