<?php

namespace App\Modules\RawMaterials\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Psr\Log\LoggerInterface;

use Bonfire\Users\Models\UserModel;
use App\Modules\RawMaterials\Models\WarehouseLocationModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\RawMaterials\Entities\WarehouseLocation;

class WarehouseLocationsController extends AdminController
{
    protected $warehouseLocationModel;
    protected $userModel;
    public $now;
    public $today;
    protected $adminLink;
    
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\RawMaterials\Views\\';
    protected $modelPrefix = 'App\Modules\RawMaterials\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */

        $this->warehouseLocationModel = new WarehouseLocationModel();
        $this->userModel = new UserModel();

        $this->now = Time::now()->toDateTimeString();
        $this->today = date('Y-m-d');

        $this->adminLink = site_url(ADMIN_AREA . '/inventory/warehouse-locations/');
        
    }



    /**
     * List all Warehouse Locations.
     */
    public function list()
    {
        $locations = $this->warehouseLocationModel->paginate(10);
        
        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . '/warehouse_locations/list';

        return $this->render($view, [
            'locations' => $locations,
            'adminLink' => $this->adminLink,
        ]);
    }



    /**
     * Fetches raw materials data for DataTables.
     * Returns JSON data.
     */
    public function getWarehouseLocationsData()
    {
        $request = service('request');

        // Get the search query from the Datatables' search input.
        $search = $request->getGet('search')['value'] ?? null;

        $locations = $this->warehouseLocationModel->getWarehouseLocations($search);

        $dataSet = [];
        foreach ($locations as $record) {
            // Check if format_timestamp exists (assuming it's a helper function)
            $hashId = $record->hash_id;

            $codeLink =
            "<a href='" . url_to('warehouselocation-show', $hashId) . "'>" . esc(mb_strtoupper($record->name)) . '</a>';
        

            $createdAt = function_exists('format_timestamp')
                ? format_timestamp(esc($record->created_at))
                : esc($record->created_at);

            $editLink = null;

            // Show link
            if (auth()->user()->can('warehouselocations.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('warehouselocation-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = NULL;
            }

            // Edit link
            if (
                auth()->user()->can('warehouselocations.edit') 
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('warehouselocation-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = NULL;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                '</ul></div>';

            $dataSet[] = [
                $codeLink,
                esc(mb_strtoupper($record->zone_identifier)),
                esc(mb_strtoupper($record->location_type)),
                esc(mb_strtoupper($record->capacity)),
                esc(mb_strtoupper($record->current_occupancy)),
                $createdAt,
                $buttons,
                // Add any other fields you want to display
            ];
        }

        $response = [
            'draw' => $request->getGet('draw'),
            'recordsTotal' => $this->warehouseLocationModel->countAll(),
            // The filtered count logic should typically use the model's filtered count,
            // but we'll use a simple count of the current result set for now.
            'recordsFiltered' => count($locations),
            'data' => $dataSet,
        ];

        return $this->response->setJSON($response);
    }




    /**
     * Display the Edit form for a single Warehouse location.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!auth()->user()->can('rawmaterialcategories.view')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $view = $this->viewPrefix . 'warehouse_locations/show';
        $userId = auth()->id();

        $location = $this->warehouseLocationModel->getLocationByHashId($hashId);

        if ($location === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('RawMaterials.warehouseLocation'),
                    ]),
                );
        } 

        // Assigned HashId
        if (!empty($location->hash_id)) {
            $hashId = $location->hash_id;
        } else {
            // Generate a new hash_id
            $hashId = $this->warehouseLocationModel->generateUniqueHashId();
        }
        
        
        $data = [
            'location' => $location,             
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }




    /**
     * Display the "new raw material location" form.
     */
    public function create()
    {
        if (!auth()->user()->can('rawmaterialcategories.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $location = new WarehouseLocation();
        
        $view = $this->viewPrefix . 'warehouse_locations/form';

        $data = [
            'location' => $location,
            'adminLink' => $this->adminLink,
        ];
        return $this->render($view, $data);
    }


    /**
     * Display the Edit form for a single raw material location.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('rawmaterialcategories.edit')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $view = $this->viewPrefix . 'warehouse_locations/form';
        $userId = auth()->id();
        $location = $this->warehouseLocationModel->getLocationByHashId($hashId);
        
        if ($location === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('RawMaterials.rawMaterialCategory'),
                    ]),
                );
        } 

        // Assigned location
        if (!empty($location->hash_id)) {
            $hashId = $location->hash_id;
        } else {
            // Generate a new hash_id
            $hashId = $this->warehouseLocationModel->generateUniqueHashId();
        }
        
        
        $data = [
            'location' => $location,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }







    /**
     * Creates new or saves an edited a Raw Material Category.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $locationId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($locationId ?: 'new');

        if (!auth()->user()->can('rawmaterialcategories.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $db = \Config\Database::connect();
        $db->transBegin(); // Start transaction

        try {

            $location = $locationId !== null ? $this->warehouseLocationModel->find($locationId) : new WarehouseLocation();

            if ($location === null) {
                return redirect()
                    ->to($currentUrl)
                    ->withInput()
                    ->with(
                        'error',
                        lang('Bonfire.resourceNotFound', [lang('RawMaterials.warehouseLocation')]),
                    );
            }

            $location->fill($this->request->getPost());

            if (empty($location->hash_id)) {
                $location->hash_id = $this->warehouseLocationModel->generateUniqueHashId();
            }

            $validation = \Config\Services::validation();
            $validation->setRules(
                array_merge(
                    $this->warehouseLocationModel->validationRules,
                    $location->validationRules('meta'),
                ),
            );

            if (!$validation->run($location->toArray())) {
                foreach ($validation->getErrors() as $message) {
                    echo alert('danger', "$message");
                }
                exit();
            }

            // Check if there are any changes before saving
            if (
                    $location->hasChanged('hash_id') ||
                    $location->hasChanged('warehouse_id') ||
                    $location->hasChanged('name') ||
                    $location->hasChanged('zone_identifier') ||
                    $location->hasChanged('location_type') ||
                    $location->hasChanged('is_active') ||
                    $location->hasChanged('capacity') ||
                    $location->hasChanged('current_occupancy')
                
            ) {
                $this->warehouseLocationModel->save($location);
            } else {
                // No changes, so no need to update
                $db->transRollback(); // Rollback the transaction as no changes were made

                session()->setFlashdata(
                    'danger',
                    lang('RawMaterials.noChangesToSave'), // You might want to create a specific language string for this
                );

                return $this->response
                    ->setHeader(
                        'HX-Redirect',
                        $this->adminLink . 'edit/' . $location->hash_id,
                    )
                    ->setStatusCode(200);
            }

            $db->transCommit(); // Commit transaction

            if (!isset($location->id) || !is_numeric($location->id)) {
                $location->id = $this->warehouseLocationModel->getInsertID();
            }

           
            session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [lang('RawMaterials.warehouseLocation')]),
            );

            return $this->response
                ->setHeader(
                    'HX-Redirect',
                    $this->adminLink . 'edit/' . $location->hash_id,
                )
                ->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback();

            session()->setFlashdata(
                'error',
                'An error occurred while saving the warehouse location.',
            );

            return $this->response
                ->setHeader(
                    'HX-Redirect',
                    $this->adminLink . 'edit/' . $location->hash_id,
                ) // Redirect to the form
                ->setStatusCode(500); // Or another appropriate error code
        }
    }    






    // Edit, delete similar to create (use Bonfire helpers for CRUD if available)

    // HTMX endpoint for live search
    public function search()
    {
        $term = $this->request->getGet('q');
        // NOTE: The model property is not defined, assuming $this->rawMaterialModel is intended
        $materials = $this->rawMaterialModel->like('name', $term)->findAll(10);
        return $this->response->setJSON($materials);
    }


    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $validation = \Config\Services::validation();
        $validation->setRules(
            $this->warehouseLocationModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

   

}