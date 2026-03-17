<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExportDatabase extends Command
{
    protected $signature   = 'db:export';
    protected $description = 'Export the entire database to a SQL file';

    public function handle(): void
    {
        $database  = config('database.connections.mysql.database');
        $username  = config('database.connections.mysql.username');
        $password  = config('database.connections.mysql.password');
        $host      = config('database.connections.mysql.host');
        $port      = config('database.connections.mysql.port', 3306);
        $timestamp = now()->format('Y_m_d_His');
        $path      = storage_path("app/{$database}_{$timestamp}.sql");

        // FIX: resolve mysqldump from PATH — works on Linux, Mac, and Windows
        $mysqldump = $this->findMysqldump();

        if (!$mysqldump) {
            $this->error('mysqldump not found. Ensure it is in your system PATH.');
            return;
        }

        // Build command safely — avoid shell injection via escapeshellarg
        $command = sprintf(
            '%s --user=%s --host=%s --port=%s %s > %s',
            escapeshellarg($mysqldump),
            escapeshellarg($username),
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($database),
            escapeshellarg($path)
        );

        // Pass password via env var to avoid it appearing in process list
        if ($password) {
            $command = "MYSQL_PWD=" . escapeshellarg($password) . " " . $command;
        }

        exec($command, $output, $code);

        if ($code === 0) {
            $this->info("Database exported to: {$path}");
        } else {
            $this->error('Export failed. Check your database credentials and mysqldump installation.');
        }
    }

    private function findMysqldump(): ?string
    {
        // Try common locations in order
        $candidates = ['mysqldump'];

        if (PHP_OS_FAMILY === 'Windows') {
            $candidates = array_merge($candidates, [
                'C:\\xampp\\mysql\\bin\\mysqldump.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
            ]);
        } else {
            $candidates = array_merge($candidates, [
                '/usr/bin/mysqldump',
                '/usr/local/bin/mysqldump',
            ]);
        }

        foreach ($candidates as $candidate) {
            exec("which " . escapeshellarg($candidate) . " 2>/dev/null", $out, $code);
            if ($code === 0 && !empty($out)) {
                return $candidate;
            }
            // For absolute paths on Windows, check file_exists
            if (str_contains($candidate, DIRECTORY_SEPARATOR) && file_exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}