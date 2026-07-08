<?php


use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote')->hourly();

Schedule::command('berkala')->everyMinute()->withoutOverlapping(60);
Schedule::command('social-media:process-scheduled')->everyMinute()->withoutOverlapping(60);
// Schedule::command('terjadwal')->everyMinute();
Schedule::command('before_expired')->hourlyAt(12)->withoutOverlapping();
// Schedule::command('proses_pending')->everyThirtySeconds();
Schedule::command('new_proses_pending')->everyMinute()->withoutOverlapping(60);
Schedule::command('berkala-l')->everyMinute()->withoutOverlapping(60);
Schedule::command('mingguan')->hourly()->withoutOverlapping();
Schedule::command('bulanan')->hourly()->withoutOverlapping();
Schedule::command('tahunan')->hourly()->withoutOverlapping();
Schedule::command('ultah')->hourly()->withoutOverlapping();
Schedule::command('expired')->dailyAt('08:00')->withoutOverlapping();
Schedule::command('tagihan')->dailyAt('08:00')->withoutOverlapping();
Schedule::command('delete_respon')->daily()->withoutOverlapping();
Schedule::command('cek_status')->everyTenMinutes()->withoutOverlapping();
Schedule::command('ai:reset-usage')->dailyAt('00:00');
Schedule::command('blog:notify-subscribers')->everyMinute()->withoutOverlapping(60);
Schedule::command('chat:reminders')->everyMinute()->withoutOverlapping(60);
