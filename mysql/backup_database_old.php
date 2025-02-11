<?php

// Database credentials
$hostname = 'localhost'; // Your MySQL hostname
$username = 'tekhaftr_usersys'; // Your MySQL username
$password = 'z%*Sb;03xuVn'; // Your MySQL password
$database = 'tekhaftr_sys'; // Your MySQL database name

// Backup directory (make sure this directory is writable by the PHP script)
$backupDir = '/home2/tekhaftr/backups/'; // Replace with your desired backup directory
// Or a relative path from the script's location:
// $backupDir = './backups/';

// Create the backup directory if it doesn't exist
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true); // Create recursively and set permissions
}

// Get current date and time for filename
$date = date('YmdHis');
$backupFile = $backupDir . $database . '_' . $date . '.sql.gz'; // Compressed backup

// MySQL command to execute (using mysqldump)
// It's crucial to use the full path to mysqldump if it's not in your system's PATH.  You can find this path with `which mysqldump` on your server's command line.  If you don't use the full path, the script is likely to fail.
$mysqldumpPath = '/usr/bin/mysqldump'; // Example path, CHANGE THIS TO YOUR SERVER'S PATH.
$command = "$mysqldumpPath -u $username -p'$password' $database | gzip > $backupFile";

// Execute the command
exec($command, $output, $returnCode);

// Check for errors
if ($returnCode == 0) {
    echo "Database backup successful: " . $backupFile . "\n";

    // Optional: Email notification
    /*
    $to = 'your_email@example.com';
    $subject = 'Database Backup Successful';
    $message = "Database backup completed successfully.\nBackup file: " . $backupFile;
    mail($to, $subject, $message);
    */

} else {
    echo "Database backup failed:\n";
    foreach ($output as $line) {
        echo $line . "\n";
    }

    // Optional: Email notification about the failure
    /*
        $to = 'your_email@example.com';
        $subject = 'Database Backup Failed';
        $message = "Database backup failed.\nError details:\n" . implode("\n", $output);
        mail($to, $subject, $message);
    */
}

?>