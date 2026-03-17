<?php

namespace App\Console\Commands;

use App\Models\Employee;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportEmployeesJson extends Command
{
    protected $signature   = 'employees:export-json';
    protected $description = 'Export all employee data to a JSON file';

    public function handle()
    {
        $employees = Employee::with(['position', 'manager'])->get();
        $path      = storage_path('app/employees.json');

        File::put($path, $employees->toJson(JSON_PRETTY_PRINT));

        $this->info("Exported {$employees->count()} employees to: {$path}");
    }
}