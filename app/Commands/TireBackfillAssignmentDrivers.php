<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/** Backfills only tire assignment rows with no responsible employee recorded. */
final class TireBackfillAssignmentDrivers extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:backfill-assignment-drivers';
    protected $description = 'Idempotently backfills responsible drivers from vehicle assignment history.';

    public function run(array $params): void
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $report = (new TireAssignmentService($db))->backfillAssignmentDrivers();
            if ($db->transStatus() === false) {
                throw new \RuntimeException('The backfill transaction failed.');
            }
            $db->transCommit();
            CLI::write(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?: '{}');
        } catch (Throwable $e) {
            $db->transRollback();
            CLI::error('Driver backfill failed: ' . $e->getMessage());
        }
    }
}
