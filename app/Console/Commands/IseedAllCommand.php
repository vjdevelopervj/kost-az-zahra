<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class IseedAllCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'iseed:all';

    /**
     * The console command description.
     */
    protected $description = 'Generate seeders for all database tables using iSeed';

    public function handle()
    {
        // Ambil semua tabel
        $tables = DB::select('SHOW TABLES');

        // Nama kolom hasil SHOW TABLES
        $key = 'Tables_in_' . env('DB_DATABASE');

        // Tabel yang ingin dilewati
        $ignored = [
            'migrations',
            'cache',
            'cache_locks',
            'failed_jobs',
            'jobs',
            'job_batches',
            'password_reset_tokens',
            'sessions',
        ];

        foreach ($tables as $table) {
            $tableName = $table->$key;

            if (in_array($tableName, $ignored)) {
                $this->warn("Skipping {$tableName}");
                continue;
            }

            $this->info("Generating Seeder: {$tableName}");

            Artisan::call('iseed', [
                'tables' => $tableName,
            ]);

            $this->line(Artisan::output());
        }

        $this->info('===================================');
        $this->info('All seeders generated successfully!');
        $this->info('===================================');

        return Command::SUCCESS;
    }
}
