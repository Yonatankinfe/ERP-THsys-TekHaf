<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Exercises the per-tire JSON endpoint service paths with real data. */
class TireEndpointSmoke extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:endpoint-smoke';
    protected $description = 'Exercises per-tire assignments/activity endpoint data.';

    public function run(array $params): void
    {
        $svc = new TireAssignmentService();
        $tire = $svc->tireByHashId('fc7f8f0c2b0e49c3b5dc');
        CLI::write('tireByHashId: ' . ($tire === null ? 'NULL' : $tire->serial_no));
        $history = $svc->assignmentHistory((int) $tire->id);
        CLI::write('assignmentHistory rows: ' . count($history));
        $activity = $svc->activityLogs(['tire_id' => (int) $tire->id]);
        CLI::write('activityLogs rows: ' . count($activity));
        CLI::write('activity first: ' . (isset($activity[0]) ? $activity[0]->action_type . ' @ ' . ($activity[0]->username ?? '-') : '(none)'));
        CLI::write('missing hash: ' . ($svc->tireByHashId('nope') === null ? 'null ok' : 'BUG'));
    }
}
