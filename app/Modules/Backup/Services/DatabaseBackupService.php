<?php
namespace App\Modules\Backup\Services;

use Config\Database;

class DatabaseBackupService
{
    protected string $backupDir;
    protected int $retentionDays;

    public function __construct()
    {
        $this->backupDir    = WRITEPATH . 'backups/';
        $this->retentionDays = (int) (env('backup.retentionDays') ?? 7);

        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0755, true);
        }
    }

    public function run(): array
    {
        if (!function_exists('exec')) {
            $message = 'exec() is disabled on this server — backup cannot run.';
            log_message('critical', $message);
            return ['success' => false, 'message' => $message];
        }

        $db = Database::connect();
        $optionFile = $this->writeMysqlOptionFile($db);

        $timestamp = date('Y-m-d_H-i-s');
        $sqlFile   = $this->backupDir . "backup-{$timestamp}.sql";
        $zipFile   = "{$sqlFile}.zip";

        $dumpCommand = sprintf(
            'mysqldump --defaults-extra-file=%s %s > %s 2>&1',
            escapeshellarg($optionFile),
            escapeshellarg($db->database),
            escapeshellarg($sqlFile)
        );

        exec($dumpCommand, $dumpOutput, $dumpStatus);
        unlink($optionFile); // credentials file is single-use — gone immediately either way

        if ($dumpStatus !== 0) {
            $message = 'mysqldump failed: ' . implode("\n", $dumpOutput);
            log_message('error', $message);
            return ['success' => false, 'message' => $message];
        }

        $zipCommand = sprintf('zip -j %s %s', escapeshellarg($zipFile), escapeshellarg($sqlFile));
        exec($zipCommand, $zipOutput, $zipStatus);

        if ($zipStatus !== 0 || !file_exists($zipFile)) {
            $message = 'Compression failed — leaving .sql file in place: ' . implode("\n", $zipOutput);
            log_message('error', $message);
            return ['success' => false, 'message' => $message, 'file' => basename($sqlFile)];
        }

        unlink($sqlFile); // only delete the raw dump once the zip is confirmed to exist

        return [
            'success' => true,
            'file'    => basename($zipFile),
            'deleted' => $this->cleanupOldBackups($this->retentionDays),
        ];
    }

    protected function writeMysqlOptionFile($db): string
    {
        // Written inside our own writable dir (not shared /tmp), 0600, deleted right after use —
        // avoids the password ever appearing in `ps aux` for other tenants to see.
        $optionFile = $this->backupDir . '.my_' . bin2hex(random_bytes(8)) . '.cnf';
        $contents   = "[client]\nhost={$db->hostname}\nuser={$db->username}\npassword=\"{$db->password}\"\n";

        file_put_contents($optionFile, $contents);
        chmod($optionFile, 0600);

        return $optionFile;
    }

    protected function cleanupOldBackups(int $days): array
    {
        $deleted = [];
        $cutoff  = time() - ($days * 24 * 60 * 60);

        foreach (glob($this->backupDir . '*.zip') as $file) {
            if (is_file($file) && filemtime($file) < $cutoff) {
                unlink($file);
                $deleted[] = basename($file);
            }
        }

        return $deleted;
    }
}