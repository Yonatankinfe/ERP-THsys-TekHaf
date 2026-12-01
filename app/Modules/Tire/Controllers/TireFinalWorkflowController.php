<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\FinalApprovalPermissions as P;
use App\Modules\Tire\Services\TireExecutionService;
use App\Modules\Tire\Services\TireFinalApprovalService;
use App\Modules\Tire\Services\TireInspectionService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** Final approval and execution workspaces for staff with explicit permissions. */
final class TireFinalWorkflowController extends AdminController
{
    protected $theme = 'Admin';
    private TireFinalApprovalService $approvals;
    private TireExecutionService $execution;
    private TireInspectionService $inspections;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->approvals = new TireFinalApprovalService();
        $this->execution = new TireExecutionService();
        $this->inspections = new TireInspectionService();
    }

    public function approvals()
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::FINAL_REJECTION)) return $this->denied();
        $filters = $this->request->getGet() ?? [];
        return $this->render('App\\Modules\\Tire\\Views\\approval\\queue', [
            'requests' => $this->approvals->finalQueue($filters),
            'filters' => $filters,
            'canApprove' => $this->allowed(P::FINAL_APPROVAL),
            'canReject' => $this->allowed(P::FINAL_APPROVAL) || $this->allowed(P::FINAL_REJECTION),
        ]);
    }

    public function approval(string $hash)
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::FINAL_REJECTION)) return $this->denied();
        $request = $this->approvals->context($hash);
        if ($request === null) return $this->notFound();
        return $this->render('App\\Modules\\Tire\\Views\\approval\\show', [
            'request' => $request,
            'inspection' => $this->inspections->findForRequest((int) $request->id),
            'filters' => $this->request->getGet() ?? [],
            'availableTires' => $this->approvals->availableTires(),
            'cannibalizableTires' => $this->approvals->cannibalizableTires(),
            'trailers' => $this->approvals->trailerOptions(),
            'trailerPositions' => $this->approvals->activeTrailerPositions(),
            'mechanics' => $this->approvals->activeMechanics(),
            'canApprove' => $this->allowed(P::FINAL_APPROVAL),
            'canReject' => $this->allowed(P::FINAL_APPROVAL) || $this->allowed(P::FINAL_REJECTION),
            'canExecute' => $this->allowed(P::FINAL_APPROVAL) || $this->allowed(P::EXECUTE),
        ]);
    }

    public function approve(string $hash)
    {
        if (! $this->allowed(P::FINAL_APPROVAL)) return $this->denied();
        $result = $this->approvals->approve($hash, $this->userId(), $this->request->getPost() ?? []);
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Final approval could not be saved.']));
        $showUrl = site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash));
        if (($result['status'] ?? '') === 'AWAITING_PROCUREMENT') {
            return redirect()->to($showUrl)->with('message', 'Tire request approved and sent to procurement.');
        }
        return redirect()->to($showUrl)->with('message', 'Tire request approved and ready for execution.');
    }

    public function reject(string $hash)
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::FINAL_REJECTION)) return $this->denied();
        $result = $this->approvals->reject($hash, $this->userId(), trim((string) $this->request->getPost('decision_reason')));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Final rejection could not be saved.']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/final-approvals'))->with('message', 'Final rejection recorded.');
    }

    public function executions()
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::EXECUTE)) return $this->denied();
        $filters = $this->request->getGet() ?? [];
        return $this->render('App\\Modules\\Tire\\Views\\execution\\queue', [
            'requests' => $this->execution->executionQueue($filters),
            'filters' => $filters,
        ]);
    }

    public function execution(string $hash)
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::EXECUTE)) return $this->denied();
        $request = $this->execution->context($hash);
        if ($request === null) return $this->notFound();
        return $this->render('App\\Modules\\Tire\\Views\\execution\\show', [
            'request' => $request,
            'drivers' => $this->execution->driversForVehicle((int) ($request->target_vehicle_id ?: $request->vehicle_id)),
            'serviceLocations' => $this->execution->serviceLocations(),
        ]);
    }

    public function execute(string $hash)
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::EXECUTE)) return $this->denied();
        $result = $this->execution->execute($hash, $this->userId(), $this->request->getPost() ?? []);
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Tire execution failed.']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/executions'))->with('message', 'Tire request completed and the assignment history was updated.');
    }

    public function availableForSource()
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::FINAL_REJECTION)) return $this->denied();
        $source = strtoupper(trim((string) $this->request->getGet('source')));
        $tires = $source === 'CANNIBALIZE' ? $this->approvals->cannibalizableTires() : $this->approvals->availableTires();
        return $this->response->setJSON(['success' => true, 'source' => $source, 'tires' => $tires]);
    }

    public function freePositions(int $vehicleId)
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::EXECUTE)) return $this->denied();
        $assetType = strtolower(trim((string) $this->request->getGet('asset_type')));
        $vehicle = db_connect()->table('vehicles')->select('vehicle_type')->where('id', $vehicleId)->where('deleted_at', null)->get(1)->getRow();
        if ($vehicle === null) return $this->response->setJSON(['success' => false, 'positions' => []])->setStatusCode(404);
        $expectedAsset = match ((string) $vehicle->vehicle_type) { 'trailer' => 'trailer', 'power', 'longbase_truck' => 'truck', default => '' };
        if ($assetType !== '' && $assetType !== $expectedAsset) return $this->response->setJSON(['success' => false, 'positions' => []])->setStatusCode(422);
        $positions = db_connect()->table('tire_positions p')
            ->select('p.id, p.position_code, p.axle_type, p.side')
            ->where('p.asset_type', $expectedAsset)->where('p.is_active', 1)->where('p.deleted_at', null)
            ->where('NOT EXISTS (SELECT 1 FROM tire_assignments ta WHERE ta.vehicle_id = ' . (int) $vehicleId . ' AND ta.position_id = p.id AND ta.status = \'ACTIVE\' AND ta.deleted_at IS NULL)', null, false)
            ->orderBy('p.position_code', 'ASC')->get()->getResult();
        return $this->response->setJSON(['success' => true, 'positions' => $positions]);
    }

    public function executionContext(int $requestId)
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::EXECUTE)) return $this->denied();
        $row = db_connect()->table('tire_requests')->select('hash_id')->where('id', $requestId)->where('deleted_at', null)->get(1)->getRow();
        if ($row === null) return $this->response->setJSON(['success' => false, 'errors' => ['Request not found.']])->setStatusCode(404);
        $context = $this->execution->context((string) $row->hash_id);
        return $this->response->setJSON(['success' => true, 'request' => $context]);
    }

    private function allowed(string $permission): bool
    {
        $user = auth()->user();
        return $user !== null && (int) $user->id === $this->userId() && $user->can($permission);
    }

    private function userId(): int
    {
        return (int) (auth()->id() ?? 0);
    }

    private function denied()
    {
        return redirect()->to(site_url(ADMIN_AREA))->with('error', 'You do not have the correct permissions.');
    }

    private function notFound()
    {
        return $this->response->setStatusCode(404)->setBody('Tire request not found.');
    }
}
