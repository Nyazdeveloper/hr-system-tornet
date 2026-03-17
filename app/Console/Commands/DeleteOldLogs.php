<?php

namespace App\Console\Commands;

use App\Models\EmployeeLog;
use Illuminate\Console\Command;

class DeleteOldLogs extends Command
{
    protected $signature   = 'logs:delete-old';
    protected $description = 'Delete employee logs older than one month';

    public function handle()
    {
        $deleted = EmployeeLog::where('created_at', '<', now()->subMonth())->delete();

        $this->info("Deleted {$deleted} old log entries.");
    }
}