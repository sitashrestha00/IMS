<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PruneSearchLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:prune-search-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
   {
        // Delete logs created more than 30 days ago
        $count = SearchLog::where('created_at', '<=', now()->subDays(30))->delete();
        $this->info("Successfully pruned {$count} old search logs.");
    }
}
