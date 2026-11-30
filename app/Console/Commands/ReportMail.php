<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\EmployeeController;

class ReportMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ReportMail:mail';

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
        try {
            $mail = new EmployeeController();
            info("Reportmail is working fine!");
            $mail->exportProcessingInvoices();
            info("Reportmail is done..!");
            return 0;
        } catch (\Exception $e) {
            info("Reportmail failed: " . $e->getMessage());
            return 1; // Return non-zero for failure
        }
    }
}
