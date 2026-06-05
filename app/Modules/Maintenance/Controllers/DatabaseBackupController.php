<?php

namespace App\Modules\Maintenance\Controllers;

use App\Controllers\BaseController;

class DatabaseBackupController extends BaseController
{
    protected $backupDir;
    
    public function __construct()
    {
        // Set backup directory path
        $this->backupDir = WRITEPATH . 'backups/';
        
        // Create directory if it doesn't exist
        if (!file_exists($this->backupDir)) {
            mkdir($this->backupDir, 0755, true);
        }
    }
    
    public function backupDatabase()
    {
        // Allow CLI only
        if (!$this->request->isCLI()) {
            die('Access denied. CLI only.');
        }
        
        // Load database configuration
        $dbConfig = \Config\Database::connect();
        $dbHost = $dbConfig->hostname;
        $dbUser = $dbConfig->username;
        $dbPass = $dbConfig->password;
        $dbName = $dbConfig->database;
        
        // Generate backup filename
        $backupFile = $this->backupDir . "backup-" . date("Y-m-d_H-i-s") . ".sql";
        
        // Build mysqldump command
        $command = "mysqldump --host={$dbHost} --user={$dbUser} --password='{$dbPass}' {$dbName} > {$backupFile}";
        
        // Execute backup
        exec($command, $output, $returnVar);
        
        if ($returnVar === 0) {
            // Backup successful - compress the file
            $zipFile = $backupFile . ".zip";
            $zipCommand = "zip -j {$zipFile} {$backupFile}";
            exec($zipCommand);
            
            // Delete uncompressed SQL file
            unlink($backupFile);
            
            // Delete old backups (keep last 7 days)
            $this->cleanupOldBackups(7); // Keep 7 days of backups
            
            echo "[" . date('Y-m-d H:i:s') . "] Backup successful! File: " . basename($zipFile) . "\n";
            return true;
        } else {
            echo "[" . date('Y-m-d H:i:s') . "] Backup failed!\n";
            return false;
        }
    }
    
    /**
     * Delete backups older than X days
     */
    private function cleanupOldBackups($days = 7)
    {
        $files = glob($this->backupDir . "*.zip");
        $now = time();
        
        foreach ($files as $file) {
            if (is_file($file) && ($now - filemtime($file)) > ($days * 24 * 60 * 60)) {
                unlink($file);
                echo "Deleted old backup: " . basename($file) . "\n";
            }
        }
    }
}