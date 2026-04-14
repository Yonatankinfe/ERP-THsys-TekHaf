<?php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Psr\Log\LoggerInterface;

use Bonfire\Users\Models\UserModel;
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Purchasing\Models\GoodsReceivingModel;
use App\Modules\Purchasing\Models\SupplierModel;
use App\Modules\Regions\Models\RegionsModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Purchasing\Entities\Supplier;

class SupplierController extends AdminController
{
    protected $supplierModel;
    protected $regionModel;
    protected $userModel;
    protected $poModel;
    protected $grvModel;
    

    public $now;
    public $today;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        /** user code below */
        $this->supplierModel = new SupplierModel();
        $this->regionModel = new RegionsModel();
        $this->userModel = new UserModel();
        $this->poModel = new PurchaseOrderModel();
        $this->grvModel = new GoodsReceivingModel();

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        $this->adminLink = site_url(ADMIN_AREA . '/purchasing/suppliers/');
    }

    /**
     * Display the "list" form.
     */
    public function list()
    {
        if (!auth()->user()->can('suppliers.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        return $this->render($this->viewPrefix . 'suppliers/' . 'list', [
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Fetches Goods Receiving Vouchers data for DataTables.
     * Returns JSON data. getPurchaseOrdersTableData
     */
    public function getSuppliersTableData()
    {
        $request = service('request');

        $suppliers = $this->supplierModel->getSuppliersByFilters();

        $dataSet = [];

        foreach ($suppliers as $record) {
            $id = $record->id;
            $hashId = $record->hash_id;
            $createdAt = format_timestamp($record->created_at);

            $supplierNameLink =
                "<a href='" .
                url_to('supplier-show', $hashId) .
                "'>" .
                esc(mb_strtoupper($record->name)) .
                '</a>';

            // Show link
            if (auth()->user()->can('suppliers.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('supplier-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link
            if (auth()->user()->can('suppliers.edit')) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('supplier-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = null;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                '</ul></div>';

            $dataSet[] = [
                $supplierNameLink,
                esc($record->tin),
                esc($record->contact_person),
                esc($record->phone),
                esc($createdAt),
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Display the Show form for a single supplier.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */

    public function show(string $hashId)
    {
        if (!auth()->user()->can('suppliers.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUserId = intval(auth()->id());

        $supplier = $this->supplierModel->getSupplierByHashId($hashId);
        $region = $this->regionModel->find($supplier->region_id);
        $agent = $this->userModel->find($supplier->user_id);
        $user = $this->userModel->find($currentUserId);

        if ($supplier === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.supplier'),
                    ]),
                );
        }

        if ($supplier->region_id > 0) {
            $regionTitle = $region->title;
        } else {
            $regionTitle = 'Not encoded';
        }

        // Get the total sum of purchasing for the supplier
        $poTotalAmountToDate = $this->poModel->getTotalPurchaseOrderAmountBySupplier($supplier->id);
        $grvTotalAmountToDate = $this->grvModel->sumGRVsBySupplierId($supplier->id);

        helper('form');
        return $this->render($this->viewPrefix . 'suppliers/' . 'show', [
            'supplier' => $supplier,
            'regionTitle' => $regionTitle,
            'agent' => $agent,
            'poTotalAmountToDate' => $poTotalAmountToDate,
            'grvTotalAmountToDate' => $grvTotalAmountToDate,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Display the "new supplier" form.
     */
    public function create()
    {
        if (!auth()->user()->can('suppliers.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $supplier = new Supplier();
        $regions = $this->regionModel->orderBy('title', 'asc')->findAll();
        $hashId = $this->generateUniqueHashId();
        helper('form');

        return $this->render($this->viewPrefix . 'suppliers/' . 'form', [
            'supplier' => $supplier,
            'regions' => $regions,
            'hashId' => $hashId,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Display the Edit form for a single page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(string $hashId)
    {
        if (!auth()->user()->can('suppliers.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $supplier = $this->supplierModel->getSupplierByHashId($hashId);
        $regions = $this->regionModel->orderBy('title', 'asc')->findAll();

        if ($supplier === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.supplier'),
                    ]),
                );
        }

        helper('form');
        return $this->render($this->viewPrefix . 'suppliers/' . 'form', [
            'supplier' => $supplier,
            'regions' => $regions,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a supplier.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $supplierId = $this->request->getPost('id');
        $supplierHashId = $this->request->getPost('hash_id');
        $supplierName = trim($this->request->getPost('name'));

        $currentUrl = $this->adminLink . ($supplierId ?: 'new');

        if (!auth()->user()->can('suppliers.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $db = \Config\Database::connect();

        $db->transStart(); // Start the transaction

        $supplier =
            $supplierId !== null
                ? $this->supplierModel->find($supplierId)
                : new Supplier();

        if ($supplier === null) {
            $db->transRollback(); // Rollback the transaction
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.supplier'),
                    ]),
                );
        }

        $supplier->fill($this->request->getPost());

        $validation = \Config\Services::validation();
        $validation->setRules(
            array_merge(
                $this->supplierModel->validationRules,
                $supplier->validationRules('meta'),
            ),
        );

        if (!$validation->run($supplier->toArray())) {
            $db->transRollback(); // Rollback the transaction

            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }

            exit();
        }

        if (
            $supplier->hasChanged('region_id') ||
            $supplier->hasChanged('name') ||
            $supplier->hasChanged('tin') ||
            $supplier->hasChanged('vat') ||
            $supplier->hasChanged('contact_person') ||
            $supplier->hasChanged('phone') ||
            $supplier->hasChanged('phone_secondary') ||
            $supplier->hasChanged('position') ||
            $supplier->hasChanged('primary_email') ||
            $supplier->hasChanged('secondary_email') ||
            $supplier->hasChanged('web') ||
            $supplier->hasChanged('address') ||
            $supplier->hasChanged('city') ||
            $supplier->hasChanged('sub_city') ||
            $supplier->hasChanged('place') ||
            $supplier->hasChanged('zone') ||
            $supplier->hasChanged('wereda') ||
            $supplier->hasChanged('kebele') ||
            $supplier->hasChanged('house_number') ||
            $supplier->hasChanged('notes')
        ) {
            if ($supplierId > 0) {
                /*
                $countSupplierName = $this->supplierModel->checkDuplicate(
                    'name',
                    $supplierName,
                    $supplierId,
                );*/

                $supplier->hash_id =
                    $supplier->hash_id ?: $this->generateUniqueHashId();
                $supplier->updated_at = date('Y-m-d H:i:s');
            } else {
                /*
                $countSupplierName = $this->supplierModel->checkDuplicate(
                    'name',
                    $supplierName,
                );
                */
                $supplier->hash_id = $this->generateUniqueHashId();
            }

            /*if ($countSupplierName === 0) {
                $this->supplierModel->save($supplier);
            } else {
                $db->transRollback(); // Rollback the transaction
                echo alert('danger', lang('Purchasing.titleAlreadyExists'));
                exit();
            }*/

            $this->supplierModel->save($supplier);
        }

        if (!isset($supplier->id) || !is_numeric($supplier->id)) {
            $supplier->id = $this->supplierModel->getInsertID();
        }

        $db->transComplete(); // Complete the transaction

        if ($db->transStatus() === false) {
            // Transaction failed
            throw new \RuntimeException('Save failed.');
        }

        session()->setFlashdata(
            'primary',
            lang('Bonfire.resourceSaved', [lang('Purchasing.supplier')]),
        );

        return $this->response
            ->setHeader(
                'HX-Redirect',
                $this->adminLink . 'edit/' . $supplier->hash_id,
            )
            ->setStatusCode(200);
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $supplierId)
    {
        if (!auth()->user()->can('pages.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        /** @var User|null $user */
        $supplier = $this->supplierModel->find($supplierId);

        if ($supplier === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Pages.page')]),
                );
        }

        if (!$this->supplierModel->delete($supplier->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('Pages.page')]),
            );
    }

    /**
     * Deletes multiple pages from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('pages.delete')) {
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
                    lang('Bonfire.resourcesNotSelected', [lang('Pages.pages')]),
                );
        }
        $ids = array_keys($ids);

        if (!$this->supplierModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Pages.pages')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $validation = \Config\Services::validation();
        $validation->setRules(
            $this->supplierModel->getValidationRules([
                'only' => [$fieldName, 'id'],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with page slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $this->supplierModel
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
                config('Pages')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Purchasing\Views\_tinymce', [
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
