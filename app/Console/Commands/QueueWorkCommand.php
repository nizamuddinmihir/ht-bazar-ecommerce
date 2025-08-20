<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class QueueWorkCommand extends Command
{
    protected $signature = 'queue:work:daemon';
    
    protected $description = 'Run the queue worker as a daemon process';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Starting Laravel Queue Worker...');

        // Run queue worker in the background with no timeout
        exec('php artisan queue:work --daemon --tries=3 --timeout=0 > /dev/null 2>&1 &');
    }
}
