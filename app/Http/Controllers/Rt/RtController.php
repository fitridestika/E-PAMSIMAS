<?php

namespace App\Http\Controllers\Rt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Warga;
use App\Models\Pembayaran;

class RtController extends Controller
{
    /**
     * Dashboard RT - Menampilkan daftar warga dan pembayaran
     */
    public function dashboard()
    {
        $rtId = Auth::guard('rt')->user()->id;

        // Get all warga for this RT with their payment status
        $wargaList = Warga::where('rt_id', $rtId)
            ->select('id', 'nama_lengkap', 'alamat', 'no_hp', 'tanggal_lahir', 'jenis_kelamin')
            ->get()
            ->map(function ($warga) {
                // Calculate total pembayaran
                $totalPembayaran = Pembayaran::where('warga_id', $warga->id)
                    ->sum('jumlah');

                // Get latest payment date
                $lastPayment = Pembayaran::where('warga_id', $warga->id)
                    ->orderBy('tanggal', 'desc')
                    ->first();

                // Determine status based on payment history
                if ($totalPembayaran > 0) {
                    // Check if last payment was within 2 months
                    if ($lastPayment && $lastPayment->tanggal >= now()->subMonths(2)) {
                        $status = 'lunas';
                    } else {
                        $status = 'nunggak';
                    }
                } else {
                    $status = 'belum_lunas';
                }

                $warga->total_pembayaran = $totalPembayaran;
                $warga->last_payment_date = $lastPayment ? $lastPayment->tanggal : null;
                $warga->status = $status;

                return $warga;
            });

        // Calculate statistics
        $totalWarga = $wargaList->count();
        $wargaLunas = $wargaList->where('status', 'lunas')->count();
        $wargaBelumLunas = $wargaList->where('status', 'belum_lunas')->count();
        $wargaNunggak = $wargaList->where('status', 'nunggak')->count();

        // For backward compatibility with existing dashboard
        $totalWargaRt = $totalWarga;
        $totalPembayaranRt = Pembayaran::where('rt_id', $rtId)->count();

        return view('pages.rt.index', compact(
            'wargaList',
            'totalWarga',
            'wargaLunas',
            'wargaBelumLunas',
            'wargaNunggak',
            'totalWargaRt',
            'totalPembayaranRt'
        ));
    }

    /**
     * Get detail pembayaran for specific warga
     */
    public function detailWarga($wargaId)
    {
        $rtId = Auth::guard('rt')->user()->id;
        
        $warga = Warga::where('id', $wargaId)
            ->where('rt_id', $rtId)
            ->firstOrFail();

        // Total pembayaran
        $totalPembayaran = Pembayaran::where('warga_id', $wargaId)->sum('jumlah');
        
        // Get latest payment
        $lastPayment = Pembayaran::where('warga_id', $wargaId)
            ->orderBy('tanggal', 'desc')
            ->first();

        // Get all payments
        $pembayaranList = Pembayaran::where('warga_id', $wargaId)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Determine status
        if ($totalPembayaran > 0) {
            if ($lastPayment && $lastPayment->tanggal >= now()->subMonths(2)) {
                $status = 'Lunas';
                $statusClass = 'success';
            } else {
                $status = 'Nunggak';
                $statusClass = 'danger';
            }
        } else {
            $status = 'Belum Ada Pembayaran';
            $statusClass = 'secondary';
        }

        $pembayaranHtml = '';
        if ($pembayaranList->count() > 0) {
            $pembayaranHtml = '<div class="mt-3"><h6><strong>Riwayat Pembayaran:</strong></h6><div class="table-responsive"><table class="table table-sm table-bordered">';
            $pembayaranHtml .= '<thead><tr><th>Periode</th><th>Jumlah</th><th>Tanggal</th><th>Status</th></tr></thead><tbody>';
            foreach ($pembayaranList as $bayar) {
                $pembayaranHtml .= '<tr>';
                $pembayaranHtml .= '<td>' . ($bayar->periode ?? '-') . '</td>';
                $pembayaranHtml .= '<td>Rp ' . number_format($bayar->jumlah, 0, ',', '.') . '</td>';
                $pembayaranHtml .= '<td>' . \Carbon\Carbon::parse($bayar->tanggal)->format('d M Y') . '</td>';
                $pembayaranHtml .= '<td><span class="badge badge-' . ($bayar->status == 'lunas' ? 'success' : 'warning') . '">' . ucfirst($bayar->status) . '</span></td>';
                $pembayaranHtml .= '</tr>';
            }
            $pembayaranHtml .= '</tbody></table></div></div>';
        }

        $html = '
        <div class="row">
            <div class="col-md-6">
                <h6><strong>Informasi Warga</strong></h6>
                <table class="table table-borderless">
                    <tr><td style="width: 140px;">Nama</td><td>: ' . $warga->nama_lengkap . '</td></tr>
                    <tr><td>Alamat</td><td>: ' . ($warga->alamat ?? '-') . '</td></tr>
                    <tr><td>No. HP</td><td>: ' . ($warga->no_hp ?? '-') . '</td></tr>
                    <tr><td>Jenis Kelamin</td><td>: ' . (ucfirst($warga->jenis_kelamin ?? '-')) . '</td></tr>
                    <tr><td>Tanggal Lahir</td><td>: ' . ($warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d F Y') : '-') . '</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6><strong>Informasi Pembayaran</strong></h6>
                <table class="table table-borderless">
                    <tr><td style="width: 160px;">Total Pembayaran</td><td>: <strong class="text-success">Rp ' . number_format($totalPembayaran, 0, ',', '.') . '</strong></td></tr>
                    <tr><td>Pembayaran Terakhir</td><td>: ' . ($lastPayment ? \Carbon\Carbon::parse($lastPayment->tanggal)->format('d M Y') : '-') . '</td></tr>
                    <tr><td>Status</td><td>: <span class="badge badge-' . $statusClass . '">' . $status . '</span></td></tr>
                </table>
            </div>
        </div>
        ' . $pembayaranHtml;

        return response()->json(['html' => $html]);
    }

    /**
     * Get payment history for specific warga
     */
    public function riwayatWarga($wargaId)
    {
        $rtId = Auth::guard('rt')->user()->id;
        
        // Verify warga belongs to this RT
        $warga = Warga::where('id', $wargaId)
            ->where('rt_id', $rtId)
            ->firstOrFail();

        $pembayaran = Pembayaran::where('warga_id', $wargaId)
            ->orderBy('tanggal', 'desc')
            ->get();

        $html = '<div class="mb-3"><h6 class="text-muted">Riwayat Pembayaran: ' . $warga->nama_lengkap . '</h6></div>';
        
        if ($pembayaran->isEmpty()) {
            $html .= '<div class="alert alert-info text-center"><i class="fas fa-info-circle"></i> Belum ada riwayat pembayaran untuk warga ini</div>';
        } else {
            $totalPembayaran = 0;
            foreach ($pembayaran as $item) {
                $totalPembayaran += $item->jumlah;
                $html .= '
                <div class="payment-history-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <strong>' . ($item->keterangan ?: 'Pembayaran Air Bersih') . '</strong>
                            <div class="date-display">
                                <i class="far fa-calendar"></i> ' . 
                                \Carbon\Carbon::parse($item->tanggal)->format('d F Y, H:i') . 
                                ' WIB
                            </div>
                            <small class="text-muted">Periode: ' . ($item->periode ?? '-') . ' | Status: <span class="badge badge-' . ($item->status == 'lunas' ? 'success' : 'warning') . '">' . ucfirst(str_replace('_', ' ', $item->status)) . '</span></small>
                        </div>
                        <div class="amount-display text-success">
                            <i class="fas fa-check-circle"></i> Rp ' . 
                            number_format($item->jumlah, 0, ',', '.') . 
                        '</div>
                    </div>
                </div>';
            }
            
            $html .= '<div class="alert alert-success mt-3"><strong>Total Pembayaran: Rp ' . number_format($totalPembayaran, 0, ',', '.') . '</strong></div>';
        }

        return response()->json(['html' => $html]);
    }

    /**
     * Get warga data for payment form
     */
    public function getWarga($wargaId)
    {
        $rtId = Auth::guard('rt')->user()->id;
        
        $warga = Warga::where('id', $wargaId)
            ->where('rt_id', $rtId)
            ->firstOrFail();

        $totalPembayaran = Pembayaran::where('warga_id', $wargaId)->sum('jumlah');

        return response()->json([
            'id' => $warga->id,
            'nama' => $warga->nama_lengkap,
            'total_pembayaran' => $totalPembayaran
        ]);
    }

    /**
     * Store new payment
     */
    public function simpanPembayaran(Request $request)
    {
        $request->validate([
            'warga_id' => 'required|exists:wargas,id',
            'jumlah' => 'required|numeric|min:1',
            'periode' => 'nullable|string|max:7',
            'status' => 'required|in:lunas,pending',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $rtId = Auth::guard('rt')->user()->id;

        // Verify warga belongs to this RT
        $warga = Warga::where('id', $request->warga_id)
            ->where('rt_id', $rtId)
            ->firstOrFail();

        DB::beginTransaction();
        try {
            // Create payment record
            $pembayaran = new Pembayaran();
            $pembayaran->warga_id = $request->warga_id;
            $pembayaran->rt_id = $rtId;
            $pembayaran->jumlah = $request->jumlah;
            $pembayaran->periode = $request->periode ?? date('Y-m');
            $pembayaran->tanggal = now();
            $pembayaran->keterangan = $request->keterangan ?? 'Pembayaran Air Bersih';
            $pembayaran->status = $request->status;
            $pembayaran->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dicatat sebesar Rp ' . number_format($request->jumlah, 0, ',', '.')
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
