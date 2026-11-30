<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected $commands = [

        Commands\PendingticketsremainderMail::class,
        Commands\ReportMail::class,
        Commands\InvoiceReminderMail::class,

    ];
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        // return $scheduler->twiceDaily(9.10, 17);


        //  $schedule->command('pendingtickets:mail')->twiceDaily(10,16);
         $schedule->command('Pendingticketsremainder:mail')->everyMinute()->weekdays()->between('09:00', '17:00');
         $schedule->command('invoice:reminder')->dailyAt('9:30')->weekdays()->timezone('Asia/Kolkata');
        $schedule->command('ReportMail:mail')->dailyAt('09:55')->timezone('Asia/Kolkata')
                ->when(function () {
                    $lastRunFile = storage_path('app/lastrun.txt'); // store last run date
                    $today = Carbon::now('Asia/Kolkata')->toDateString();

                //     // read last run date
                    $lastRun = file_exists($lastRunFile) ? file_get_contents($lastRunFile) : null;

                //     // if never run or last run was 2+ days ago, allow
                    if (!$lastRun || Carbon::parse($lastRun)->diffInDays(Carbon::now('Asia/Kolkata')) >= 2) {
                        file_put_contents($lastRunFile, $today); // update last run date
                        return true; // run today
                    }

                    return false; // skip today
                })
                ->runInBackground();
        //  $schedule->command('pendingtickets:mail');

        // ->dailyAt('10:00');

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
