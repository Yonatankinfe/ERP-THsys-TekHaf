<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireFinalApprovalPermissions as P;
use App\Modules\Tire\Services\TireFinalWorkflowService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** Final approval and execution workspaces for staff with explicit permissions. */
final class TireFinalWorkflowController extends AdminController
{
    protected $theme = 'Admin';
    private TireFinalWorkflowService $workflow;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->workflow = new TireFinalWorkflowService();
    }

    public function approvals()
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::FINAL_REJECTION)) return $this->denied();
        $filters = $this->request->getGet() ?? [];
        return $this->render('App\\Modules\\Tire\\Views\\approval\\queue', [
            'requests' => $this->workflow->finalQueue($filters),
            'filters' => $filters,
            'canApprove' => $this->allowed(P::FINAL_APPROVAL),
            'canReject' => $this->allowed(P::FINAL_REJECTION),
        ]);
    }

    public function approval(string $hash)
    {
        if (! $this->allowed(P::FINAL_APPROVAL) && ! $this->allowed(P::FINAL_REJECTION)) return $this->denied();
        $request = $this->workflow->context($hash);
        if ($request === null) return $this->notFound();
        return $this->render('App\\Modules\\Tire\\Views\\approval\\show', [
            'request' => $request,
            'filters' => $this->request->getGet() ?? [],
            'availableTires' => $this->workflow->availableTires(),
            'cannibalizableTires' => $this->workflow->cannibalizableTires(),
            'trailers' => $this->workflow->trailerOptions(),
            'trailerPositions' => $this->workflow->activeTrailerPositions(),
            'mechanics' => $this->workflow->activeMechanics(),
            'workOrders' => $this->workflow->workOrderOptions((int) $request->vehicle_id),
            'canApprove' => $this->allowed(P::FINAL_APPROVAL),
            'canReject' => $this->allowed(P::FINAL_REJECTION),
        ]);
    }

    public function approve(string $hash)
    {
        if (! $this->allowed(P::FINAL_APPROVAL)) return $this->denied();
        $result = $this->workflow->approve($hash, $this->userId(), $this->request->getPost() ?? []);
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Final approval could not be saved.']));
        if (($result['status'] ?? '') === 'AWAITING_PROCUREMENT') {
            return redirect()->to(site_url(ADMIN_AREA . '/tires/final-approvals'))->with('message', 'Approved and sent to procurement. Execution is locked until procurement is complete.');
        }
        return redirect()->to(site_url(ADMIN_AREA . '/tires/executions/' . rawurlencode($hash)))->with('message', 'Final approval recorded. The request is ready for execution.');
    }

    public function reject(string $hash)
    {
        if (! $this->allowed(P::FINAL_REJECTION)) return $this->denied();
        $result = $this->workflow->reject($hash, $this->userId(), trim((string) $this->request->getPost('decision_reason')));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Final rejection could not be saved.']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/final-approvals'))->with('message', 'Final rejection recorded.');
    }

    public function executions()
    {
        if (! $this->allowed(P::EXECUTE)) return $this->denied();
        $filters = $this->request->getGet() ?? [];
        return $this->render('App\\Modules\\Tire\\Views\\execution\\queue', [
            'requests' => $this->workflow->executionQueue($filters),
            'filters' => $filters,
        ]);
    }

    public function execution(string $hash)
    {
        if (! $this->allowed(P::EXECUTE)) return $this->denied();
        $request = $this->workflow->context($hash);
        if ($request === null) return $this->notFound();
        return $this->render('App\\Modules\\Tire\\Views\\execution\\show', [
            'request' => $request,
            'drivers' => $this->workflow->driversForVehicle((int) ($request->target_vehicle_id ?: $request->vehicle_id)),
            'serviceLocations' => $this->workflow->serviceLocations(),
        ]);
    }

    public function execute(string $hash)
    {
        if (! $this->allowed(P::EXECUTE)) return $this->denied();
        $result = $this->workflow->execute($hash, $this->userId(), $this->request->getPost() ?? []);
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Tire execution failed.']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/executions'))->with('message', 'Tire request completed and the assignment history was updated.');
    }
}
