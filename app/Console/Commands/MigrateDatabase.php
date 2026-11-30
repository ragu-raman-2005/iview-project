<?php

namespace App\Console\Commands;
use Artisan;
use DB;

use Illuminate\Console\Command;

class MigrateDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate_database:migrate';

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
        // return 0;

        Artisan::call('migrate:reset', ['--force' => true]);
        DB::unprepared(file_get_contents('database/paysoft.sql'));
        Artisan::call('migrate');
    }
}
