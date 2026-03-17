<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Console\Command;

class InsertEmployees extends Command
{
    protected $signature   = 'employees:insert {count=10 : Number of employees to insert}';
    protected $description = 'Insert a given number of fake employees with a progress bar';

    public function handle()
    {
        $count   = (int) $this->argument('count');
        $founder = Employee::where('is_founder', true)->first();

        if (!$founder) {
            $this->error('No founder found. Please seed the database first.');
            return;
        }

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 0; $i < $count; $i++) {
            Employee::factory()->create([
                'manager_id' => $founder->id,
                'is_founder' => false,
            ]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("{$count} employees inserted successfully.");
    }
}