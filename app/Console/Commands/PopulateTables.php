<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PopulateTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:populate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Its purpose is to just make millions of records in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {

    }
}
