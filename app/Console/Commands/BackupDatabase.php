<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * Saves a compressed copy of the database to storage/app/backups.
 *
 * The deploy pipeline runs this before migrations, so a bad deploy can be
 * undone by restoring the newest file:
 *   gunzip < storage/app/backups/<file>.sql.gz | mysql -u <user> -p <database>
 */
class BackupDatabase extends Command
{
    protected $signature = 'db:backup
        {--keep=14 : How many backups to keep; older ones are deleted}
        {--database= : Connection to back up (defaults to the main one)}';

    protected $description = 'Save a compressed backup of the database before deploying';

    public function handle(): int
    {
        $name = $this->option('database') ?: config('database.default');
        $db = config("database.connections.{$name}");
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir, 0700);

        $stamp = now()->format('Y-m-d_His');

        $file = match ($db['driver']) {
            'mysql', 'mariadb' => $this->dumpMysql($db, "{$dir}/{$db['database']}_{$stamp}.sql.gz"),
            'sqlite' => $this->copySqlite($db, "{$dir}/database_{$stamp}.sqlite.gz"),
            default => null,
        };

        if ($file === null) {
            $this->error("Backups are not supported for the {$db['driver']} driver.");

            return self::FAILURE;
        }

        if ($file === false) {
            return self::FAILURE;
        }

        $this->prune($dir, max(1, (int) $this->option('keep')));
        $this->info('Backup saved: '.$file.' ('.number_format(filesize($file) / 1024, 1).' KB)');

        return self::SUCCESS;
    }

    /** @return string|false the backup path, or false when mysqldump failed */
    private function dumpMysql(array $db, string $path): string|false
    {
        // The password goes in a private options file so it never shows in the process list.
        $options = tempnam(sys_get_temp_dir(), 'dbbackup');
        chmod($options, 0600);
        file_put_contents($options, sprintf(
            "[client]\nuser=\"%s\"\npassword=\"%s\"\nhost=\"%s\"\nport=\"%s\"\n",
            addcslashes((string) $db['username'], '"\\'),
            addcslashes((string) $db['password'], '"\\'),
            addcslashes((string) $db['host'], '"\\'),
            $db['port'],
        ));

        $gz = gzopen($path, 'wb6');

        try {
            $result = Process::forever()->run([
                'mysqldump',
                "--defaults-extra-file={$options}",
                '--single-transaction',
                '--quick',
                '--routines',
                '--triggers',
                '--no-tablespaces',
                $db['database'],
            ], function (string $type, string $output) use ($gz) {
                if ($type === 'out') {
                    gzwrite($gz, $output);
                }
            });
        } finally {
            gzclose($gz);
            @unlink($options);
        }

        if ($result->failed()) {
            @unlink($path);
            $this->error('mysqldump failed: '.trim($result->errorOutput()));

            return false;
        }

        return $path;
    }

    private function copySqlite(array $db, string $path): string|false
    {
        if (! is_file($db['database'])) {
            $this->error("SQLite database not found: {$db['database']}");

            return false;
        }

        $gz = gzopen($path, 'wb6');
        gzwrite($gz, (string) file_get_contents($db['database']));
        gzclose($gz);

        return $path;
    }

    private function prune(string $dir, int $keep): void
    {
        collect(File::glob("{$dir}/*.gz"))
            ->sortByDesc(fn (string $file) => filemtime($file).$file)
            ->slice($keep)
            ->each(fn (string $file) => File::delete($file));
    }
}
