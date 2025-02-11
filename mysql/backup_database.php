<?php
// Database Configuration
$dbHost = "localhost"; 
$dbUser = "tekhaftr_usersys";
$dbPass = "z%*Sb;03xuVn";
$dbName = "tekhaftr_sys";

// Backup Directory (Ensure this folder is writable)
$backupDir = "/home2/tekhaftr/backups/";
$backupFile = $backupDir . "backup-" . date("Y-m-d_H-i-s") . ".sql";

// Ensure the backup directory exists
if (!file_exists($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// mysqldump command
$command = "mysqldump --host=$dbHost --user=$dbUser --password='$dbPass' $dbName > $backupFile";

// Execute the command
exec($command, $output, $returnVar);

// Check if the backup was successful
if ($returnVar === 0) {
    echo "Backup successful! File: $backupFile";
    
    // Optional: Compress the backup file
    $zipFile = $backupFile . ".zip";
    $zipCommand = "zip -j $zipFile $backupFile";
    exec($zipCommand);
    
    // Delete uncompressed SQL file after zipping
    unlink($backupFile);
    
    echo "Backup compressed as: $zipFile";
} else {
    echo "Backup failed!";
}


// 0 2 * * * /usr/local/bin/php /home2/tekhaftr/public_html/backup_database.php
//  curl -s https://tekhaftrading.com/backup_database.php


?>
