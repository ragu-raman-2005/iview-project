<?php

namespace App\Console\Commands;
use App\Http\Controllers\EmployeeController;

use Illuminate\Console\Command;

class PendingticketsMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pendingtickets:mail';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $mail = new EmployeeController();
        // $mail->pendingticketscron();
        $mail->uploadmis();


        \Log::info("Cron is working fine!");

        // return 0;
    }
}
