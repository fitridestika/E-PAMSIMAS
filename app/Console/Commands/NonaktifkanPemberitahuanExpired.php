<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pemberitahuan;

class NonaktifkanPemberitahuanExpired extends Command
{
    protected $signature = 'pemberitahuan:nonaktif-expired';
    protected $description = 'Nonaktifkan pemberitahuan yang tanggal_selesai sudah terlewat';

    public function handle()
    {
        $now = now();
        $updated = Pemberitahuan::whereNotNull('tanggal_selesai')
            ->where('tanggal_selesai', '<', $now)
            ->where('is_active', 1)
            ->update(['is_active'=>0]);
        $this->info("Nonaktifkan $updated pemberitahuan expired.");
    }
}
