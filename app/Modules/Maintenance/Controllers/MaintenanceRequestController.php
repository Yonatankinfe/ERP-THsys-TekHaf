<?php

namespace App\Modules\Maintenance\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Maintenance\Entities\MaintenanceRequest;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Banks\Models\BanksModel;

//use CodeIgniter\Database\Exceptions\DataException;

class MaintenanceRequestController extends AdminController
{
    protected $maintenanceRequestFilter;
    protected $maintenanceRequestModel;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Maintenance\Views\\';
    protected $modelPrefix = 'App\Modules\Maintenance\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->maintenanceRequestFilter = model($this->modelPrefix . 'MaintenanceRequestFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/tractors/');
    }

    public function list()
    {
        if (!auth()->user()->can('maintenancerequest.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        $maintenanceRequests = $maintenanceRequestModel->findAll();

        // will need to replace next with
        $this->maintenanceRequestFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
         
            'maintenanceRequests' => $maintenanceRequests,
        ]);
    }


    /**
     * Display the Edit form for a single maintenance.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!auth()->user()->can('maintenance.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        helper('form');

        
        $itemModel = new ItemModel();
        $banksModel = new BanksModel();

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        $maintenanceRequest = $maintenanceRequestModel->where('hash_id', $hashId)->first();

        $itemId = $maintenance->item_id;
        $bankId = $maintenance->bank_id;

        $item = $itemModel->find($itemId);
        $bank = $banksModel->find($bankId);


        $itemName = esc($item->title);

        if ($bank === null) {
            $bankName = NULL;
        } else {

            $bankName = esc($bank->name);
        }

        if ($maintenance === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Maintenance.maintenance')]),
                );
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'show', [
            'maintenanceRequest' => $maintenanceRequest,
            'adminLink' => $this->adminLink,
            'itemName' => $itemName,
            'bankName' => $bankName,
        ]);
    }


    /**
     * Display the "new maintenance" form.
     */
    public function create()
    {
        if (!auth()->user()->can('maintenance.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        $maintenance = new MaintenanceRequest();
        $banksModel = new BanksModel();
        $itemsModel = new ItemModel();

        $banks = $banksModel->orderBy('name', 'asc')->findAll();
        $items = $itemsModel->where('category_type', 'tractors')->orderBy('title', 'asc')->findAll();

        //helper('form');
        

        return $this->render($this->viewPrefix . 'form', [
            'maintenanceRequest' => $maintenanceRequest,
            'adminLink' => $this->adminLink,
            'banks' => $banks,
            'items' => $items,
        ]);
    }

    /**
     * Display the Edit form for a single maintenance.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('maintenance.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        helper('form');

        $banksModel = new BanksModel();
        $itemsModel = new ItemModel();

        $banks = $banksModel->orderBy('name', 'asc')->findAll();
        $items = $itemsModel->where('category_type', 'tractors')->orderBy('title', 'asc')->findAll();

        
        $maintenanceRequest = $maintenanceRequestModel->where('hash_id', $hashId)->first();

        if ($maintenanceRequest === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Maintenance.maintenance')]),
                );
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'maintenanceRequest' => $maintenanceRequest,
            'adminLink' => $this->adminLink,
            'banks' => $banks,
            'items' => $items,
        ]);
    }

    /**
     * Creates new or saves an edited a maintenance.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $maintenanceRequestId = $this->request->getPost('id');
        $maintenanceHashId = $this->request->getPost('hash_id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($maintenanceRequestId ?: 'new');

        if (!auth()->user()->can('maintenance.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');

        $maintenanceRequest = $maintenanceId !== null ? $maintenanceRequestModel->find($maintenanceId) : new Maintenance();

        /**
         * if there is a maintenance id (so we run an update operation)
         * but such maintenance is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($maintenanceRequest === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Maintenance.maintenance')]),
                );
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $maintenance->$key = $value;
        // }
        $maintenanceRequest->fill($this->request->getPost());

        $maintenanceRequest->year_of_manufacture = $this->request->getPost('year_of_manufacture') ?: NULL;
        $maintenanceRequest->merchandise_amount = $this->request->getPost('merchandise_amount') ?: NULL;
        $maintenanceRequest->merchandise_date = $this->request->getPost('merchandise_date') ?: NULL;
        $maintenanceRequest->maturity_date = $this->request->getPost('maturity_date') ?: NULL;
        $maintenanceRequest->purchase_date = $this->request->getPost('purchase_date') ?: NULL;

        
        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $maintenanceRequestModel->validationRules,
                $maintenanceRequest->validationRules('meta'),
            ),
        );

       

        /** attempt validate */
        if (!$validation->run($maintenanceRequest->toArray())) {
            
          
                foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();


        }

       

        /** do the saving */
        if (
            $maintenanceRequest->hasChanged('hash_id') ||
            $maintenanceRequest->hasChanged('item_id') ||
            $maintenanceRequest->hasChanged('bank_id') ||
            $maintenanceRequest->hasChanged('under_merchandise') ||
            $maintenanceRequest->hasChanged('merchandise_amount') ||
            $maintenanceRequest->hasChanged('merchandise_date') ||
            $maintenanceRequest->hasChanged('maturity_date') ||
            $maintenanceRequest->hasChanged('chassis_number') ||
            $maintenanceRequest->hasChanged('engine_number') ||
            $maintenanceRequest->hasChanged('maintenance_type') ||
            $maintenanceRequest->hasChanged('make') ||
            $maintenanceRequest->hasChanged('model') ||
            $maintenanceRequest->hasChanged('year_of_manufacture') ||
            $maintenanceRequest->hasChanged('purchase_date') ||
            $maintenanceRequest->hasChanged('registration_number') ||
            $maintenanceRequest->hasChanged('status') ||
            $maintenanceRequest->hasChanged('notes')
        ) {
            $maintenanceRequestModel->save($maintenanceRequest);
        }

        if (!isset($maintenanceRequest->id)) {
            $maintenanceRequest->id = $maintenanceRequestModel->getInsertID();
            $hashId = $this->generateUniqueHashId();

            $maintenanceRequestModel->update($maintenanceRequest->id, ['hash_id' => $hashId]);
        } else {
            $hashId = $this->request->getPost('hash_id');

        }

      
        session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [lang('Maintenance.maintenance')] ));

                

           return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'edit/' .$hashId)
            ->setStatusCode(200);
            
            

    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $maintenanceRequestId)
    {
        if (!auth()->user()->can('Maintenance.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        /** @var User|null $user */
        $maintenanceRequest = $maintenanceRequestModel->find($maintenanceRequestId);

        if ($maintenanceRequest === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Maintenance.maintenance')]),
                );
        }

        if (!$maintenanceRequestModel->delete($maintenanceRequest->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('Maintenance.maintenance')]),
            );
    }

    /**
     * Deletes multiple maintenanceRequests from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('maintenancerequest.delete')) {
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
                    lang('Bonfire.resourcesNotSelected', [lang('Maintenance.maintenanceRequests')]),
                );
        }
        $ids = array_keys($ids);

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');

        if (!$maintenanceRequestModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Maintenance.maintenanceRequests')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $maintenanceRequestModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with maintenance slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $maintenanceRequestModel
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
                config('Maintenance')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Maintenance\Views\_tinymce', [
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
