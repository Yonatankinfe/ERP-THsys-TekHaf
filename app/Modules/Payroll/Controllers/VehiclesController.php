<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\Vehicle;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class VehiclesController extends AdminController
{
    protected $vehiclesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\Vehicles\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->vehiclesModel = model($this->modelPrefix . 'VehiclesModel');
        $this->adminLink= site_url(ADMIN_AREA . '/payroll/vehicles/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicles = $this->vehiclesModel->findAll();
        $view = $this->viewPrefix . 'index';
        $data = [
            'vehicles'  => $vehicles,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new vehicle" form.
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicle = new Vehicle();
        helper('form');
        $view = $this->viewPrefix . 'form';
        $data = [
            'vehicle'   => $vehicle,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single vehicle.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicle = $this->vehiclesModel->where('hash_id', $hashId)->first();

        if ($vehicle === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Vehicle']));
        }

        helper('form');
        $view = $this->viewPrefix . 'form';
        $data = [
            'vehicle'   => $vehicle,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited vehicle.
     */
    public function save()
    {
        $vehicleId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($vehicleId ? 'edit/' . $vehicleId : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicle = $vehicleId !== null
            ? $this->vehiclesModel->find($vehicleId)
            : new Vehicle();

        if ($vehicle === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', ['Vehicle']));
        }

        $vehicle->fill($this->request->getPost());

        if (empty($vehicle->hash_id)) {
            $vehicle->hash_id = $this->generateUniqueHashId();
        }

        $validation = Services::validation();
        $validation->setRules($this->vehiclesModel->validationRules);

        if (! $validation->run($vehicle->toArray())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if (! $this->vehiclesModel->save($vehicle)) {
            return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Vehicle']));
    }

    public function show($hashId)
    {
      
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
        $vehicle = $this->vehiclesModel->where('hash_id', $hashId)->first();

        if (!$vehicle) {
            return redirect()->to($this->adminLink)->with('error', 'Vehicle not found.');
        }

        $view = $this->viewPrefix . 'show';
        $data = [
            'vehicle'   => $vehicle,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete the specified vehicle.
     */
    public function delete( $hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicle = $this->vehiclesModel->where('hash_id', $hashId)->first();

        if ($vehicle === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Vehicle']));
        }

        if (! $this->vehiclesModel->delete($vehicle->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', ['Vehicle']));
    }

    /**
     * Debug method - remove after fixing the issue
     */
    public function debug()
    {
        $vehicles = $this->vehiclesModel->findAll();
        echo "<h3>All Vehicles with Hash IDs:</h3>";
        foreach ($vehicles as $vehicle) {
            echo "ID: {$vehicle->id} | Hash ID: {$vehicle->hash_id} | Plate: {$vehicle->plate_number}<br>";
        }
        die();
    }

    /**
     * Generate a unique hash ID for vehicles
     *
     * @return string A unique hexadecimal hash ID.
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}
