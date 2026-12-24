<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'db:backup';
    protected $description = 'Dump the MySQL database to storage/app/backups and keep the last 14';

    public function handle()
    {
        $db = config('database.connections.mysql');
        $dir = storage_path('app/backups');
        if (!is_dir($dir)) {
            mkdir($dir, 0700, true);
        }
        $file = $dir . '/db-' . date('Y-m-d-His') . '.sql';

        $process = new Process(['mysqldump', '--single-transaction', '-h', $db['host'], '-P', (string) $db['port'],
            '-u', $db['username'], '--result-file=' . $file, $db['database']], null, ['MYSQL_PWD' => (string) $db['password']]);
        $process->setTimeout(600);
        $process->run();

        if (!$process->isSuccessful()) {
            @unlink($file);
            $this->error($process->getErrorOutput());
            return 1;
        }

        $files = glob($dir . '/db-*.sql');
        rsort($files);
        array_map('unlink', array_slice($files, 14));
        $this->info('Saved ' . $file);
        return 0;
    }
}
