<?php

namespace App\Modules\VehiclesIdentification\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\VehiclesIdentification\Entities\Vehicle;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Banks\Models\BanksModel;

//use CodeIgniter\Database\Exceptions\DataException;

class VehiclesIdentificationController extends AdminController
{
    protected $vehicleFilter;
    protected $vehicleModel;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\VehiclesIdentification\Views\\';
    protected $modelPrefix = 'App\Modules\VehiclesIdentification\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->vehicleFilter = model($this->modelPrefix . 'VehiclesIdentificationFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/tractors/');
    }

    public function list()
    {
        if (!auth()->user()->can('vehicleidentification.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehiclesIdentificationModel');
        //$vehicles = $vehicleModel->getVehicles();
        $vehicles = $vehicleModel->findAll();

        // will need to replace next with
        $this->vehicleFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
         
            'vehicles' => $vehicles,
        ]);
    }


    /**
     * Display the Edit form for a single vehicle.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!auth()->user()->can('vehicleidentification.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');
        helper('form');

        
        $itemModel = new ItemModel();
        $banksModel = new BanksModel();

       // $banks = $banksModel->orderBy('name', 'asc')->findAll();
      //  $items = $itemsModel->where('category_type', 'tractors')->orderBy('title', 'asc')->findAll();

        //$vehicle = $vehicleModel->withDeleted()->find($vehicleId);
        $vehicle = $vehicleModel->where('hash_id', $hashId)->first();

        $itemId = $vehicle->item_id;
        $bankId = $vehicle->bank_id;

        $item = $itemModel->find($itemId);
        $bank = $banksModel->find($bankId);


        $itemName = esc($item->title);

        if ($bank === null) {
            $bankName = NULL;
        } else {

            $bankName = esc($bank->name);
        }

        if ($vehicle === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('VehiclesIdentification.vehicle')]),
                );
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'show', [
            'vehicle' => $vehicle,
            'adminLink' => $this->adminLink,
            'itemName' => $itemName,
            'bankName' => $bankName,
        ]);
    }


    /**
     * Display the "new vehicle" form.
     */
    public function create()
    {
        if (!auth()->user()->can('vehicleidentification.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');
        $vehicle = new Vehicle();
        $banksModel = new BanksModel();
        $itemsModel = new ItemModel();

        $banks = $banksModel->orderBy('name', 'asc')->findAll();
        $items = $itemsModel->where('category_type', 'tractors')->orderBy('title', 'asc')->findAll();

        //helper('form');
        

        return $this->render($this->viewPrefix . 'form', [
            'vehicle' => $vehicle,
            'adminLink' => $this->adminLink,
            'banks' => $banks,
            'items' => $items,
        ]);
    }

    /**
     * Display the Edit form for a single vehicle.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('vehicleidentification.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehiclesIdentificationModel');
        helper('form');

        $banksModel = new BanksModel();
        $itemsModel = new ItemModel();

        $banks = $banksModel->orderBy('name', 'asc')->findAll();
        $items = $itemsModel->where('category_type', 'tractors')->orderBy('title', 'asc')->findAll();

        
        $vehicle = $vehicleModel->where('hash_id', $hashId)->first();

        if ($vehicle === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('VehiclesIdentification.vehicle')]),
                );
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'vehicle' => $vehicle,
            'adminLink' => $this->adminLink,
            'banks' => $banks,
            'items' => $items,
        ]);
    }

    /**
     * Creates new or saves an edited a vehicle.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $vehicleId = $this->request->getPost('id');
        $vehicleHashId = $this->request->getPost('hash_id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($vehicleId ?: 'new');

        if (!auth()->user()->can('vehicleidentification.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehiclesIdentificationModel');

        $vehicle = $vehicleId !== null ? $vehicleModel->find($vehicleId) : new Vehicle();

        /**
         * if there is a vehicle id (so we run an update operation)
         * but such vehicle is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($vehicle === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('VehiclesIdentification.vehicle')]),
                );
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $vehicle->$key = $value;
        // }
        $vehicle->fill($this->request->getPost());

        $vehicle->year_of_manufacture = $this->request->getPost('year_of_manufacture') ?: NULL;
        $vehicle->merchandise_amount = $this->request->getPost('merchandise_amount') ?: NULL;
        $vehicle->merchandise_date = $this->request->getPost('merchandise_date') ?: NULL;
        $vehicle->maturity_date = $this->request->getPost('maturity_date') ?: NULL;
        $vehicle->purchase_date = $this->request->getPost('purchase_date') ?: NULL;

        
        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $vehicleModel->validationRules,
                $vehicle->validationRules('meta'),
            ),
        );

        //$vehicleModel->checkRules();

        /** attempt validate */
        if (!$validation->run($vehicle->toArray())) {
            //dd($validation->getErrors());
           /* return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
                */

                foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();


        }

        /** `item_id`, `bank_id`, `under_merchandise`, `merchandise_amount`, `chassis_number`, `engine_number`, `vehicle_type`, `make`, `model`, `year_of_manufacture`, `purchase_date`, `registration_number`, `color`, `status`, `notes` */

        /** do the saving */
        if (
            $vehicle->hasChanged('hash_id') ||
            $vehicle->hasChanged('item_id') ||
            $vehicle->hasChanged('bank_id') ||
            $vehicle->hasChanged('under_merchandise') ||
            $vehicle->hasChanged('merchandise_amount') ||
            $vehicle->hasChanged('merchandise_date') ||
            $vehicle->hasChanged('maturity_date') ||
            $vehicle->hasChanged('chassis_number') ||
            $vehicle->hasChanged('engine_number') ||
            $vehicle->hasChanged('vehicle_type') ||
            $vehicle->hasChanged('make') ||
            $vehicle->hasChanged('model') ||
            $vehicle->hasChanged('year_of_manufacture') ||
            $vehicle->hasChanged('purchase_date') ||
            $vehicle->hasChanged('registration_number') ||
            $vehicle->hasChanged('status') ||
            $vehicle->hasChanged('notes')
        ) {
            $vehicleModel->save($vehicle);
        }

        if (!isset($vehicle->id)) {
            $vehicle->id = $vehicleModel->getInsertID();
            $hashId = $this->generateUniqueHashId();

            $vehicleModel->update($vehicle->id, ['hash_id' => $hashId]);
        } else {
            $hashId = $this->request->getPost('hash_id');

        }

      
        session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [lang('VehiclesIdentification.vehicle')] ));

                

           return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'edit/' .$hashId)
            ->setStatusCode(200);
            
            

    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $vehicleId)
    {
        if (!auth()->user()->can('VehiclesIdentification.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehiclesIdentificationModel');
        /** @var User|null $user */
        $vehicle = $vehicleModel->find($vehicleId);

        if ($vehicle === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('VehiclesIdentification.vehicle')]),
                );
        }

        if (!$vehicleModel->delete($vehicle->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('VehiclesIdentification.vehicle')]),
            );
    }

    /**
     * Deletes multiple vehicles from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('vehicles.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourcesNotSelected', [lang('VehiclesIdentification.vehicles')]),
                );
        }
        $ids = array_keys($ids);

        $vehicleModel = model($this->modelPrefix . 'VehiclesIdentificationModel');

        if (!$vehicleModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('VehiclesIdentification.vehicles')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $vehicleModel = model($this->modelPrefix . 'VehiclesIdentificationModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $vehicleModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with vehicle slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $vehicleModel = model($this->modelPrefix . 'VehiclesIdentificationModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $vehicleModel
                ->asArray()
                ->select('slug')
                ->like('slug', $slug, 'after')
                ->where('id !=', $pgId)
                ->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? $slug . $sep . $i : $slug;
        }
        return $inputSlug;
    }

    private function flattenArray($array, $key)
    {
        $result = [];
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    private function getTinyMCE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' =>
                'https://cdn.tiny.cloud/1/' .
                config('VehiclesIdentification')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\VehiclesIdentification\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    // Generate unique hash id
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    

}
