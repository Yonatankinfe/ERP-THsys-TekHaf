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

class VehicleController extends AdminController
{
    protected $vehicleFilter;
    protected $vehicleModel;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Vehicles\Views\\';
    protected $modelPrefix = 'App\Modules\Vehicles\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->vehicleFilter = model($this->modelPrefix . 'VehicleFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/tractors/');
    }

    public function list()
    {
        if (!auth()->user()->can('vehicleidentification.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');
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
        //dd($vehicle->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

        //  $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'vehicle' => $vehicle,
            'adminLink' => $this->adminLink,
            'vehicleCategories' => $vehicleModel->vehicleCategories,
            'vehicleCategoryTypes' => $vehicleModel->vehicleCategoryTypes,
            'vehicleStockingUnitMeasurements' =>
                $vehicleModel->vehicleStockingUnitMeasurements,
            'vehicleTypes' => $vehicleModel->vehicleTypes,
            'taxRates' => $vehicleModel->taxRates,
        ]);
    }

    /**
     * Display the Edit form for a single vehicle.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $vehicleId)
    {
        if (!auth()->user()->can('vehicleidentification.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');

        $vehicle = $vehicleModel->withDeleted()->find($vehicleId);

        if ($vehicle === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Vehicles.vehicle')]),
                );
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'vehicle' => $vehicle,
            'adminLink' => $this->adminLink,
            'vehicleCategories' => $vehicleModel->vehicleCategories,
            'vehicleCategoryTypes' => $vehicleModel->vehicleCategoryTypes,
            'vehicleStockingUnitMeasurements' =>
                $vehicleModel->vehicleStockingUnitMeasurements,
            'vehicleTypes' => $vehicleModel->vehicleTypes,
            'taxRates' => $vehicleModel->taxRates,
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
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');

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
                    lang('Bonfire.resourceNotFound', [lang('Vehicles.vehicle')]),
                );
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $vehicle->$key = $value;
        // }
        $vehicle->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $vehicle->slug = $this->updateSlug(
            $vehicle->slug,
            $vehicle->title,
            $vehicle->id ?? null,
        );
        $vehicle->excerpt =
            mb_substr(strip_tags($vehicle->description), 0, 100) . '...';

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
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if (
            $vehicle->hasChanged('code') ||
            $vehicle->hasChanged('title') ||
            $vehicle->hasChanged('description') ||
            $vehicle->hasChanged('category_type') ||
            $vehicle->hasChanged('price') ||
            $vehicle->hasChanged('part_number') ||
            $vehicle->hasChanged('type') ||
            $vehicle->hasChanged('stocking_unit_measurement') ||
            $vehicle->hasChanged('minimum_stock') ||
            $vehicle->hasChanged('reorder_quantity') ||
            $vehicle->hasChanged('location')
        ) {
            $vehicleModel->save($vehicle);
        }

        if (!isset($vehicle->id) || !is_numeric($vehicle->id)) {
            $vehicle->id = $vehicleModel->getInsertID();
        }

        $vehicle->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()
            ->to($this->adminLink . $vehicle->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', [lang('Vehicles.vehicle')]),
            );
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $vehicleId)
    {
        if (!auth()->user()->can('vehicles.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');
        /** @var User|null $user */
        $vehicle = $vehicleModel->find($vehicleId);

        if ($vehicle === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Vehicles.vehicle')]),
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
                lang('Bonfire.resourceDeleted', [lang('Vehicles.vehicle')]),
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
                    lang('Bonfire.resourcesNotSelected', [lang('Vehicles.vehicles')]),
                );
        }
        $ids = array_keys($ids);

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');

        if (!$vehicleModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Vehicles.vehicles')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $vehicleModel = model($this->modelPrefix . 'VehicleModel');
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
            $vehicleModel = model($this->modelPrefix . 'VehicleModel');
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
                config('Vehicles')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Vehicles\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Validation for any field
     */
    public function saveAjax()
    {
        $vehicleId = $this->request->getPost('id');
        $code = $this->request->getPost('code');
        $title = $this->request->getPost('title');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($vehicleId ?: 'new');

        if (!auth()->user()->can('vehicles.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $vehicleModel = model($this->modelPrefix . 'VehicleModel');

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
                    lang('Bonfire.resourceNotFound', [lang('Vehicles.vehicle')]),
                );
        }

        $vehicle->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $vehicle->slug = $this->updateSlug(
            $vehicle->slug,
            $vehicle->title,
            $vehicle->id ?? null,
        );
        $vehicle->excerpt =
            mb_substr(strip_tags($vehicle->description), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $vehicleModel->validationRules,
                $vehicle->validationRules('meta'),
            ),
        );

        if (!$validation->run($vehicle->toArray())) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        /** do the saving */

        if ($vehicle->hasChanged()) {
            
            if ($vehicleId > 0) {
                $countCode = $vehicleModel->checkDuplicate('code', $code, $vehicleId);
            } else {
                $countCode = $vehicleModel->checkDuplicate('code', $code);
            }

            if ($countCode === 0) {
                $vehicleModel->save($vehicle);
                //echo alert('primary', "Count code: $countCode");
            } else {
                echo alert('danger', lang('Vehicles.codeAlreadyExists'));
                exit();
            }
        }

        if (!isset($vehicle->id) || !is_numeric($vehicle->id)) {
            $vehicle->id = $vehicleModel->getInsertID();
        }

        $vehicle->syncMeta($this->request->getPost('meta') ?? []);

        echo alert(
            'primary',
            lang('Bonfire.resourceSaved', [lang('Vehicles.vehicle')]),
        );
        exit();
    }
}
