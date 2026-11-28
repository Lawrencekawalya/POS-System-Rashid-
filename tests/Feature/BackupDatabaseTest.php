<?php

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

beforeEach(function () {
    $this->dir = storage_path('app/backups');
    File::deleteDirectory($this->dir);
});

afterEach(function () {
    File::deleteDirectory($this->dir);
});

test('a mysql backup runs mysqldump without putting the password on the command line', function () {
    config([
        'database.connections.mysql.database' => 'palace_pos',
        'database.connections.mysql.password' => 'top-secret',
    ]);
    Process::fake(['*' => Process::result(output: "CREATE TABLE sales;\n")]);

    $this->artisan('db:backup', ['--database' => 'mysql'])->assertSuccessful();

    Process::assertRan(function (PendingProcess $process) {
        $command = implode(' ', $process->command);

        return str_starts_with($command, 'mysqldump --defaults-extra-file=')
            && str_contains($command, '--single-transaction')
            && str_ends_with($command, 'palace_pos')
            && ! str_contains($command, 'top-secret');
    });
    expect(File::glob($this->dir.'/palace_pos_*.sql.gz'))->toHaveCount(1);
});

test('a failed mysqldump fails the command and leaves no half-written file', function () {
    Process::fake(['*' => Process::result(errorOutput: 'Access denied', exitCode: 2)]);

    $this->artisan('db:backup', ['--database' => 'mysql'])
        ->expectsOutputToContain('mysqldump failed: Access denied')
        ->assertFailed();

    expect(File::glob($this->dir.'/*.gz'))->toBeEmpty();
});

test('a sqlite database is copied and only the newest backups are kept', function () {
    $database = storage_path('framework/testing/backup-test.sqlite');
    File::ensureDirectoryExists(dirname($database));
    File::put($database, 'sqlite-data');
    config(['database.connections.backup_test' => ['driver' => 'sqlite', 'database' => $database]]);

    File::ensureDirectoryExists($this->dir);
    foreach (range(1, 3) as $day) {
        $old = "{$this->dir}/database_2026-01-0{$day}_000000.sqlite.gz";
        File::put($old, 'old');
        touch($old, strtotime("2026-01-0{$day}"));
    }

    $this->artisan('db:backup', ['--database' => 'backup_test', '--keep' => 2])->assertSuccessful();

    $files = collect(File::glob($this->dir.'/*.gz'))->map(fn ($f) => basename($f));
    expect($files)->toHaveCount(2)
        ->and($files)->toContain('database_2026-01-03_000000.sqlite.gz')
        ->and(gzdecode(File::get($this->dir.'/'.$files->first(fn ($f) => ! str_contains($f, '2026-01-')))))->toBe('sqlite-data');

    File::delete($database);
});
