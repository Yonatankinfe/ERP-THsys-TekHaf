<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/**
 * Renders the real Tire Master show view to a standalone HTML snapshot for
 * visual inspection without logging in. The view's extend/section wrappers
 * are stripped in memory and the content is wrapped in a minimal theme shell
 * (Bootstrap 5.3.3 CDN + the Admin theme stylesheets inlined).
 */
class TireShowRender extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:show-render';
    protected $description = 'Renders the tire master show view to a static HTML snapshot.';

    public function run(array $params): void
    {
        try {
            $appConfig = new \Config\App();
            $uri = new \CodeIgniter\HTTP\SiteURI($appConfig, 'http://localhost/admin/tires/x');
            $incoming = new \CodeIgniter\HTTP\IncomingRequest($appConfig, $uri, 'php://input', new \CodeIgniter\HTTP\UserAgent());
            \CodeIgniter\Config\Services::injectMock('request', $incoming);
        } catch (Throwable $e) {
            CLI::write('request mock unavailable: ' . $e->getMessage(), 'yellow');
        }

        helper('form');

        $tireService = service('tireMasterService');
        $tire = $tireService->findTireByHashId((string) ($params[0] ?? 'fc7f8f0c2b0e49c3b5dc'));
        if ($tire === null) {
            CLI::error('tire not found');

            return;
        }
        $assignmentService = service('tireAssignmentService');
        $data = [
            'tire' => $tire,
            'currentAssignment' => $assignmentService->currentAssignment((int) $tire->id),
            'assignmentHistory' => $assignmentService->assignmentHistory((int) $tire->id),
            'statusHistory' => $tireService->statusHistory((int) $tire->id),
            'activityHistory' => $tireService->activityHistory((int) $tire->id),
            'activityTireHashId' => $tire->hash_id,
            'canViewAssignments' => true,
            'canViewTireActivity' => true,
            'canCommentActivity' => true,
            'canAssignTire' => true,
            'canRemoveAssignment' => true,
            'canReassignTire' => true,
            'canEdit' => true,
            'canDelete' => false,
            'longStorageDays' => $tireService->longStorageDays(),
        ];

        $viewFile = APPPATH . 'Modules/Tire/Views/tire_master/show.php';
        $source = file_get_contents($viewFile);
        $source = preg_replace('/<\?php\s+\$this->(extend|section|endSection)\([^)]*\)\s+\?>/', '', $source);

        try {
            $content = service('renderer')->setData($data)->renderString($source);
        } catch (Throwable $e) {
            CLI::error('RENDER FAILED: ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine());

            return;
        }

        $cssAdmin   = (string) @file_get_contents(APPPATH . '../themes/Admin/css/admin.css');
        $cssErp     = (string) @file_get_contents(APPPATH . '../themes/Admin/css/erp.css');

        $shell = <<<HTML
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tire Master — snapshot</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>{$cssAdmin}</style>
<style>{$cssErp}</style>
</head>
<body hx-ext="morph">
<div class="main">
  <div class="h-100 d-flex align-items-stretch">
    <main class="ms-sm-auto flex-grow-1" style="overflow:auto">
      <div class="px-2 px-md-4" style="padding-top:48px;">
{$content}
      </div>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
HTML;

        $out = rtrim(getenv('TEMP') ?: sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'tire-show-live.html';
        file_put_contents($out, $shell);
        $outLocal = APPPATH . '../tmp/tire-show-live.html';
        if (is_dir(dirname($outLocal))) {
            file_put_contents($outLocal, $shell);
        }
        CLI::write('SHOW RENDERED: ' . strlen($shell) . ' bytes -> ' . $out);
        foreach (['tmd-tabs-surface', 'tmd-block', 'tab-pane', 'current-assignment', 'tmd-meter'] as $needle) {
            CLI::write((str_contains($shell, $needle) ? '  found  ' : '  MISS   ') . $needle);
        }
    }
}
