<?php
namespace App\Modules\Backup\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Modules\Backup\Services\DatabaseBackupService;

class BackupDatabase extends BaseCommand
{
    protected $group       = 'Backup';
    protected $name        = 'backup:database';
    protected $description = 'Creates a compressed MySQL backup and prunes backups older than the retention period.';

    public function run(array $params)
    {
        $result = (new DatabaseBackupService())->run();

        if ($result['success']) {
            CLI::write('[' . date('Y-m-d H:i:s') . '] Backup successful: ' . $result['file'], 'green');
            if (!empty($result['deleted'])) {
                CLI::write('Pruned: ' . implode(', ', $result['deleted']));
            }
        } else {
            CLI::error('[' . date('Y-m-d H:i:s') . '] Backup failed: ' . $result['message']);
        }
    }
}