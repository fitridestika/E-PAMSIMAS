<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // Untuk nonaktif otomatis pengumuman yang sudah expired setiap jam
        $schedule->command('pemberitahuan:nonaktif-expired')->hourly();
        
        // Untuk generate pemberitahuan jatuh tempo H-3 dari tanggal terdaftar warga setiap menit
        $schedule->command('pemberitahuan:jatuh-tempo')->everyMinute();
    }

    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');
    }
}
