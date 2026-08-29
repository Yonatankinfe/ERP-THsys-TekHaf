<?php
namespace App\Modules\Backup\Services;

use Config\Database;

class DatabaseBackupService
{
    protected string $backupDir;
    protected int $retentionDays;
    protected int $batchSize = 1000; // For large tables

    public function __construct()
    {
        $this->backupDir = WRITEPATH . "backups/";
        $this->retentionDays = (int) (env("backup.retentionDays") ?? 7);

        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0755, true);
        }
    }

    public function run(): array
    {
        // Prevent PHP script execution timeout and memory exhaust
        set_time_limit(300); // Set 5 minutes limit
        ini_set('memory_limit', '512M');
        
        try {
            $timestamp = date("Y-m-d_H-i-s");
            $sqlFile = $this->backupDir . "backup-{$timestamp}.sql";

            // Generate SQL backup using pure PHP
            $this->generateBackup($sqlFile);

            // Try to compress using ZipArchive
            $finalFile = $this->compressBackup($sqlFile);

            // Clean up the SQL file if compression succeeded
            if (file_exists($sqlFile) && $finalFile !== $sqlFile) {
                unlink($sqlFile);
            }

            return [
                "success" => true,
                "file" => basename($finalFile),
                "deleted" => $this->cleanupOldBackups($this->retentionDays)
            ];
        } catch (\Exception $e) {
            $message = "Backup failed: " . $e->getMessage();
            log_message("error", $message);
            return ["success" => false, "message" => $message];
        }
    }

    protected function generateBackup(string $sqlFile): void
    {
        $db = Database::connect();
        $handle = fopen($sqlFile, "w");

        if (!$handle) {
            throw new \Exception("Cannot create SQL file: {$sqlFile}");
        }

        // Write header
        fwrite($handle, "-- --------------------------------------------\n");
        fwrite($handle, "-- Database Backup\n");
        fwrite($handle, "-- Generated: " . date("Y-m-d H:i:s") . "\n");
        fwrite($handle, "-- Database: {$db->database}\n");
        fwrite($handle, "-- --------------------------------------------\n\n");

        // Set foreign key checks off
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

        // Get all tables
        $tables = $db->query("SHOW TABLES")->getResultArray();

        if (empty($tables)) {
            fclose($handle);
            throw new \Exception("No tables found in database.");
        }

        foreach ($tables as $table) {
            $tableName = reset($table);
            $this->dumpTable($db, $handle, $tableName);
        }

        // Set foreign key checks on
        fwrite($handle, "\nSET FOREIGN_KEY_CHECKS=1;\n");

        fclose($handle);

        // Verify the backup file has content
        if (filesize($sqlFile) < 100) {
            throw new \Exception("Backup file is too small, likely empty.");
        }
    }

    protected function dumpTable($db, $handle, string $tableName): void
    {
        // Get table structure
        $createTable = $db
            ->query("SHOW CREATE TABLE `{$tableName}`")
            ->getRowArray();

        if (!$createTable) {
            log_message(
                "warning",
                "Could not get structure for table: {$tableName}"
            );
            return;
        }

        // Write DROP TABLE
        fwrite($handle, "-- --------------------------------------------\n");
        fwrite($handle, "-- Table: {$tableName}\n");
        fwrite($handle, "-- --------------------------------------------\n");
        fwrite($handle, "DROP TABLE IF EXISTS `{$tableName}`;\n");
        fwrite($handle, $createTable["Create Table"] . ";\n\n");

        // Get table data
        $countQuery = $db->query(
            "SELECT COUNT(*) as count FROM `{$tableName}`"
        );
        $totalRows = $countQuery->getRow()->count ?? 0;

        if ($totalRows == 0) {
            fwrite($handle, "-- Table is empty\n\n");
            return;
        }

        fwrite($handle, "-- Total rows: {$totalRows}\n");

        // Fetch data in batches
        $offset = 0;
        $isFirstBatch = true;

        while ($offset < $totalRows) {
            $rows = $db
                ->query(
                    "SELECT * FROM `{$tableName}` LIMIT {$this->batchSize} OFFSET {$offset}"
                )
                ->getResultArray();

            if (empty($rows)) {
                break;
            }

            // Get column names
            $columns = array_keys($rows[0]);
            $escapedColumns = array_map(function ($col) {
                return "`{$col}`";
            }, $columns);
            $columnsStr = implode(",", $escapedColumns);

            foreach ($rows as $row) {
                if ($isFirstBatch) {
                    // Write INSERT for first row
                    fwrite(
                        $handle,
                        "INSERT INTO `{$tableName}` ({$columnsStr}) VALUES \n"
                    );
                    $isFirstBatch = false;
                } else {
                    // Write comma for subsequent rows
                    fwrite($handle, ",\n");
                }

                // Format values
                $values = array_map(function ($value) use ($db) {
                    if ($value === null) {
                        return "NULL";
                    }
                    return "'" . $db->escapeString($value) . "'";
                }, $row);

                fwrite($handle, "(" . implode(",", $values) . ")");
            }

            $offset += $this->batchSize;

            // Write semicolon after each batch
            fwrite($handle, ";\n\n");

            // Free memory
            unset($rows);

            // Reset for next batch
            $isFirstBatch = true;
        }

        fwrite($handle, "\n");
    }

    protected function compressBackup(string $sqlFile): string
    {
        // 1. Try ZipArchive
        if (class_exists("ZipArchive")) {
            $zipFile = str_replace(".sql", ".zip", $sqlFile);
            $zip = new \ZipArchive();

            if (
                $zip->open(
                    $zipFile,
                    \ZipArchive::CREATE | \ZipArchive::OVERWRITE
                ) === true
            ) {
                $zip->addFile($sqlFile, basename($sqlFile));
                $zip->close();

                if (file_exists($zipFile) && filesize($zipFile) > 0) {
                    return $zipFile;
                }
            }
            log_message(
                "warning",
                "ZipArchive failed to create file, trying gzip fallback."
            );
        }

        // 2. Try Gzip fallback using streams (memory-safe for large files)
        if (function_exists("gzopen")) {
            $gzFile = $sqlFile . ".gz";
            $srcHandle = fopen($sqlFile, "rb");
            $gzHandle = gzopen($gzFile, "wb9");

            if ($srcHandle && $gzHandle) {
                while (!feof($srcHandle)) {
                    gzwrite($gzHandle, fread($srcHandle, 524288)); // 512KB chunks
                }
                fclose($srcHandle);
                gzclose($gzHandle);

                if (file_exists($gzFile) && filesize($gzFile) > 0) {
                    return $gzFile;
                }
            }
        }

        // 3. Fallback to SQL if compression is unavailable
        log_message(
            "info",
            "No compression extension available on server. Kept .sql file."
        );
        return $sqlFile;
    }

    protected function cleanupOldBackups(int $days): array
    {
        $deleted = [];
        $cutoff = time() - $days * 24 * 60 * 60;

        // Clean .zip, .gz, and .sql files
        foreach (
            glob($this->backupDir . "*.{zip,gz,sql}", GLOB_BRACE)
            as $file
        ) {
            if (is_file($file) && filemtime($file) < $cutoff) {
                if (unlink($file)) {
                    $deleted[] = basename($file);
                }
            }
        }

        return $deleted;
    }
}
