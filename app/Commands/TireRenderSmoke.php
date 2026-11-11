<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Constants\TireViews;
use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/** Renders the vehicle tire card layout with real service data (no HTTP). */
class TireRenderSmoke extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:render-smoke';
    protected $description = 'Renders the tire card view and its partials with real data.';

    public function run(array $params): void
    {
        // CLI requests cannot build a real CSRF hash (Security rejects CLIRequest).
        // Mock the shared request service with a real IncomingRequest so views render fully offline.
        try {
            $appConfig = new \Config\App();
            $uri = new \CodeIgniter\HTTP\SiteURI($appConfig, 'http://localhost/admin');
            $incoming = new \CodeIgniter\HTTP\IncomingRequest($appConfig, $uri, 'php://input', new \CodeIgniter\HTTP\UserAgent());
            \CodeIgniter\Config\Services::injectMock('request', $incoming);
        } catch (Throwable $e) {
            CLI::write('request mock unavailable: ' . $e->getMessage(), 'yellow');
        }

        $svc = new TireAssignmentService();
        $vehicle = db_connect()->table('vehicles')->where('vehicle_type', 'power')->where('status', 'active')->where('deleted_at', null)->get(1)->getRow();
        if ($vehicle === null) {
            CLI::error('no active power vehicle');

            return;
        }
        $card = $svc->vehicleCard((int) $vehicle->id);
        $args = ['vehicles' => $svc->vehicleOptions(), 'card' => $card, 'canAssign' => true, 'canRemove' => true, 'canReassign' => true, 'canUpdateOdometer' => true, 'canViewTires' => true];
        try {
            $grid = view('App\Modules\Tire\Views\vehicle_tire_card\_positions_grid', ['card' => $card, 'canAssign' => true, 'canRemove' => true, 'canReassign' => true, 'canViewTires' => true]);
            CLI::write('GRID RENDERED: ' . strlen($grid) . ' bytes');
            foreach (['ta-axle-group', 'ta-position-card', 'ta-side-label', 'data-position-code'] as $needle) {
                CLI::write((str_contains($grid, $needle) ? '  found  ' : '  MISS   ') . $needle);
            }
            CLI::write('occupied cards: ' . substr_count($grid, 'ta-position-card is-filled') . ', empty: ' . substr_count($grid, 'ta-position-card is-empty'));

            // Occupied position card + reassign modal with a fabricated assignment row.
            $assignment = (object) [
                'id' => 1, 'hash_id' => 'smokehash', 'tire_id' => 5, 'tire_hash_id' => 'smoketire',
                'serial_no' => 'SMOKE-1', 'plate_number' => '3-78495', 'position_code' => '1-1L',
                'vehicle_id' => $vehicle->id, 'position_id' => 1, 'asset_type' => 'truck',
                'installed_date' => date('Y-m-d'), 'installed_odometer' => '1000.00',
                'active_segment_km' => 25.0, 'display_total_life_km' => 25.0,
                'latest_tread_depth' => '7.50', 'latest_pressure_bar' => null,
                'condition_status' => 'NEW', 'long_storage_flag' => 0, 'current_odometer' => '1000.00',
                'brand_name' => 'Brand', 'tire_size' => '11.00 x R20', 'ply_rating' => '16', 'pattern' => 'Rib',
            ];
            $position = (object) [
                'id' => 1, 'position_code' => '1-1L', 'axle_type' => 'steering', 'side' => 'left',
                'is_occupied' => true, 'assignment' => $assignment,
                'badges' => ['axle_mismatch' => 'Pattern mismatch', 'long_stored' => true, 'low_tread' => false],
            ];
            $cardMock = ['vehicle' => (object) ['id' => $vehicle->id, 'hash_id' => $vehicle->hash_id, 'current_odometer' => null], 'positions' => []];
            $cardHtml = view('App\Modules\Tire\Views\vehicle_tire_card\_position_card', ['position' => $position, 'card' => $cardMock, 'canAssign' => true, 'canRemove' => true, 'canReassign' => true, 'canViewTires' => true]);
            CLI::write('OCCUPIED CARD: ' . strlen($cardHtml) . ' bytes');
            foreach (['ta-flag is-danger', 'Pattern mismatch', 'Long stored', 'smokehash/remove', 'smokehash/reassign'] as $needle) {
                CLI::write((str_contains($cardHtml, $needle) ? '  found  ' : '  MISS   ') . $needle);
            }
            $modal = view('App\Modules\Tire\Views\tire_assignment\_remove_modal', ['assignment' => $assignment, 'reassign' => true, 'vehicles' => $svc->vehicleOptions(), 'positions' => $svc->positionsForVehicle((int) $vehicle->id)]);
            CLI::write('REASSIGN MODAL: ' . strlen($modal) . ' bytes');
            foreach (['reassign-live', 'reassign-ack-wrap', 'tireLiveValidate', 'reassign_hash', 'long_storage_approved'] as $needle) {
                CLI::write((str_contains($modal, $needle) ? '  found  ' : '  MISS   ') . $needle);
            }
            $removeModal = view('App\Modules\Tire\Views\tire_assignment\_remove_modal', ['assignment' => $assignment, 'reassign' => false, 'vehicles' => $svc->vehicleOptions(), 'positions' => []]);
            CLI::write('REMOVE MODAL: ' . strlen($removeModal) . ' bytes, has segment field: ' . (str_contains($removeModal, 'segment_km') || str_contains($removeModal, 'Segment') ? 'yes' : 'no'));

            // Dump rendered script blocks for a Node syntax check from the shell.
            $dir = rtrim(getenv('TEMP') ?: sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR;
            $dump = static function (string $html, string $file) use ($dir): void {
                if (preg_match_all('/<script>(.*?)<\/script>/s', $html, $matches)) {
                    file_put_contents($dir . $file, implode("\n;\n", $matches[1]));
                }
            };
            $dump($modal, 'reassign_modal_scripts.js');
            $dump($removeModal, 'remove_modal_scripts.js');
            $dump($cardHtml, 'position_card_scripts.js');

            $assignModal = view('App\Modules\Tire\Views\tire_assignment\_assign_modal', [
                'vehicles' => $svc->vehicleOptions(), 'tires' => $svc->availableTires('', 30),
                'selectedVehicleId' => '', 'selectedTireId' => '', 'returnUrl' => '',
            ]);
            CLI::write('ASSIGN MODAL: ' . strlen($assignModal) . ' bytes');
            foreach (['assign-live', 'axle-ack-wrap', 'tireLiveValidate', 'tire-assignment-validate'] as $needle) {
                CLI::write((str_contains($assignModal, $needle) ? '  found  ' : '  MISS   ') . $needle);
            }
            $dump($assignModal, 'assign_modal_scripts.js');
            CLI::write('script dumps written to ' . $dir);
        } catch (Throwable $e) {
            CLI::error('RENDER FAILED: ' . $e->getMessage());
        }
    }
}
