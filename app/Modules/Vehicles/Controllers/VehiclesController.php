<?php

namespace App\Modules\Vehicles\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Vehicles\Entities\Vehicle;

//use CodeIgniter\Database\Exceptions\DataException;

class VehiclesController extends AdminController
{
    protected $vehiclesFilter;
    protected $vehiclesModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Vehicles\Views\\';
    protected $modelPrefix = 'App\Modules\Vehicles\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->vehiclesFilter = model($this->modelPrefix . 'VehiclesFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/vehicles/');
    }

    public function list()
    {

      

        if (!auth()->user()->can('vehicles.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->vehiclesFilter->filter($this->request->getGet('filters'));

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';


        return $this->render($view, [
            'headers' => [
                'plate_number'         => lang('Vehicles.plateNumber'),
                'brand'       => lang('Vehicles.brand'),
                'vehicle_type'      => lang('Vehicles.vehicleType'),
                'status'      => lang('Vehicles.status'),
                'updated_at'    => lang('Vehicles.updated'),
            ],
            'showSelectAll' => true,
            'vehicles'         => $this->vehiclesFilter->paginate(setting('Site.perPage')),
            'pager'         => $this->vehiclesFilter->pager,
        ]);
    }


    /**
     * Display the "new vehicle" form.
     */
    public function create()
    {
        if (!auth()->user()->can('vehicles.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehiclesModel = model($this->modelPrefix . 'VehiclesModel');
        $vehicle       = new Vehicle();
        

       // $this->getTinyMCE();
        $hash_id = $this->generateUniqueHashId();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'vehicle' => $vehicle,
            'hash_id' => $hash_id,
            'adminLink' => $this->adminLink,
            'vehicleTypes' => $vehiclesModel->vehicleTypes,
            'vehicleStatus' => $vehiclesModel->vehicleStatus,
            'vehicleOwnerType' => $vehiclesModel->vehicleOwnerType,
        ]);
    }

    /**
     * Display the Edit form for a single vehicle.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $vehicleId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehiclesModel = model($this->modelPrefix . 'VehiclesModel');

        $vehicle = $vehiclesModel->withDeleted()->find($vehicleId);
        if ($vehicle === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Vehicles.vehicle')]));
        }

       // $this->getTinyMCE();

        // Assigned HashId
        if (!empty($vehicle->hash_id)) {
            $hash_id = $vehicle->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'vehicle'   => $vehicle,
            'hash_id' => $hash_id,
            'adminLink' => $this->adminLink,
            'vehicleTypes' => $vehiclesModel->vehicleTypes,
            'vehicleStatus' => $vehiclesModel->vehicleStatus,
            'vehicleOwnerType' => $vehiclesModel->vehicleOwnerType,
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
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($vehicleId ?: 'new');

        if (!auth()->user()->can('vehicles.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehiclesModel = model($this->modelPrefix . 'VehiclesModel');

        $vehicle = $vehicleId !== null
            ? $vehiclesModel->find($vehicleId)
            : new Vehicle();

        /**
         * if there is a vehicle id (so we run an update operation)
         * but such vehicle is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($vehicle === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Vehicles.vehicle')]));
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $vehicle->$key = $value;
        // }
        $vehicle->fill($this->request->getPost());

       

        /** update slug if needed; should this go into entity? */
        $vehicle->slug = $this->updateSlug($vehicle->slug, $vehicle->plate_number, ($vehicle->id ?? null));
        //$vehicle->excerpt = mb_substr(strip_tags($vehicle->content), 0, 100) . '...';
        
         // Check if hash_id is null or empty
        if (empty($vehicle->hash_id)) {

            $vehicle->hash_id = $this->generateUniqueHashId();
        }

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($vehiclesModel->validationRules, $vehicle->validationRules('meta')));

        //$vehiclesModel->checkRules();

        /** attempt validate */
        if (! $validation->run($vehicle->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($vehicle->hasChanged('plate_number') || $vehicle->hasChanged('hash_id') || $vehicle->hasChanged('slug') || $vehicle->hasChanged('brand') || $vehicle->hasChanged('model') || $vehicle->hasChanged('year') || $vehicle->hasChanged('vehicle_type') || $vehicle->hasChanged('owner_type') || $vehicle->hasChanged('owner_id') || $vehicle->hasChanged('chassis_number') || $vehicle->hasChanged('engine_number') || $vehicle->hasChanged('status')) {
            $vehiclesModel->save($vehicle);
        }

        if (!isset($vehicle->id) || !is_numeric(($vehicle->id))) {
            $vehicle->id = $vehiclesModel->getInsertID();
        }

        $vehicle->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . $vehicle->id)->with('message', lang('Bonfire.resourceSaved', [lang('Vehicles.vehicle')]));
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $vehicleId)
    {
        if (!auth()->user()->can('vehicles.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehiclesModel = model($this->modelPrefix . 'VehiclesModel');
        /** @var User|null $user */
        $vehicle = $vehiclesModel->find($vehicleId);

        if ($vehicle === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Vehicles.vehicle')]));
        }

        if (!$vehiclesModel->delete($vehicle->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Vehicles.vehicle')]));
    }


    /**
     * Deletes multiple vehicles from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('vehicles.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Vehicles.vehicles')]));
        }
        $ids = array_keys($ids);

        $vehiclesModel = model($this->modelPrefix . 'VehiclesModel');

        if (!$vehiclesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Vehicles.vehicles')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $vehiclesModel = model($this->modelPrefix . 'VehiclesModel');
        $validation = \Config\Services::validation();
        $validation->setRules($vehiclesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    // deal with page slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $vehiclesModel = model($this->modelPrefix . 'VehiclesModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $vehiclesModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? ($slug . $sep . $i) : $slug;
        }
        return $inputSlug;
    }

    private function flattenArray($array, $key)
    {
        $result = array();
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    private function getTinyMCE()
    {

        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' => 'https://cdn.tiny.cloud/1/' . config('Vehicles')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\Vehicles\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }


    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}
