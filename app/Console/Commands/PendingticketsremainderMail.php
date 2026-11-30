<?php

namespace App\Console\Commands;
use App\Http\Controllers\EmployeeController;

use Illuminate\Console\Command;



class PendingticketsremainderMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pendingticketsremainder:mail';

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
        \Log::info("Cron 2 is working started!");
         $mail->pendingticketsremaindercron();
        //  $mail->tickate_approve_12hrs();
        \Log::info("Cron 2 is working stoped!");
    }
}
