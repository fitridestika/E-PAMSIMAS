<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Warga;
use App\Models\Pemberitahuan;
use Carbon\Carbon;

class GeneratePemberitahuanJatuhTempo extends Command
{
    protected $signature = 'pemberitahuan:jatuh-tempo';
    protected $description = 'Generate pemberitahuan jatuh tempo pembayaran air setiap bulan (H-3) hanya untuk warga target';

    public function handle()
    {
        $today = now();
        $total = 0;
        $wargas = Warga::all();

        foreach ($wargas as $warga) {
            if (!$warga->created_at) continue;

            $daftar = Carbon::parse($warga->created_at);

            // Set tanggal jatuh tempo bulan ini berdasarkan tanggal daftar
            $jatuhTempoBulanIni = Carbon::create($today->year, $today->month, $daftar->day, 0, 0, 0, 'Asia/Jakarta');

            // Skip untuk bulan tanpa tanggal tersebut
            if (!$jatuhTempoBulanIni->isValid()) continue;

            // H-3
            $hMin3 = $jatuhTempoBulanIni->copy()->subDays(3)->toDateString();

            if ($today->toDateString() === $hMin3) {
                // Hindari duplikasi notifikasi
                $sudahAda = Pemberitahuan::where('judul', 'Jatuh Tempo Pembayaran')
                    ->where('kategori', 'tagihan')
                    ->where('prioritas', 'tinggi')
                    ->whereDate('tanggal_mulai', $today->toDateString())
                    ->where('isi', 'like', "%ID:{$warga->id}%")
                    ->where('target_type', 'spesifik')
                    ->exists();

                if (!$sudahAda) {
                    // Buat pemberitahuan dengan target_type 'spesifik'
                    $pemberitahuan = Pemberitahuan::create([
                        'judul' => 'Jatuh Tempo Pembayaran',
                        'isi' => "Tagihan air untuk ID:{$warga->id} ({$warga->nama_lengkap}) akan jatuh tempo pada {$jatuhTempoBulanIni->toDateString()}. Segera lakukan pembayaran.",
                        'kategori' => 'tagihan',
                        'prioritas' => 'tinggi',
                        'tanggal_mulai' => $today,
                        'tanggal_selesai' => $jatuhTempoBulanIni,
                        'is_active' => 1,
                        'created_by' => 1,
                        'target_type' => 'spesifik', // PENTING: Notifikasi hanya untuk 1 warga
                    ]);

                    // Attach ke warga spesifik (pivot)
                    $pemberitahuan->targetWarga()->attach($warga->id, [
                        'is_read' => false,
                        'read_at' => null,
                    ]);
                    $total++;
                }
            }
        }

        $this->info("Generate notifikasi jatuh tempo H-3: $total notifikasi dibuat hari ini.");
    }
}
