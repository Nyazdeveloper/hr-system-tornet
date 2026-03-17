<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class RemoveLogFiles extends Command
{
    protected $signature   = 'logs:remove-files';
    protected $description = 'Remove all log files from storage/logs';

    public function handle()
    {
        $files = File::glob(storage_path('logs/*.log'));

        foreach ($files as $file) {
            File::delete($file);
            $this->info("Deleted: " . basename($file));
        }

        $this->info('All log files removed.');
    }
}