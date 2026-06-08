<?php

namespace App\Modules\Items\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;

use App\Modules\Items\Entities\Item;
use App\Modules\Items\Models\ItemSpecificationModel;
use App\Modules\Items\Models\SpecificationGroupModel;
use App\Modules\Items\Models\SpecificationParameterModel;
use App\Modules\Items\Models\ItemCategoryModel;

class ItemController extends AdminController
{
    protected $itemFilter;
    protected $itemModel;
    protected $adminLink;
    protected $inventoryTransactionsModel;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Items\Views\\';
    protected $modelPrefix = 'App\Modules\Items\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->itemFilter = model($this->modelPrefix . 'ItemFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/items/');        
    }

    /**
     * 
     */
    public function list()
    {
        if (!auth()->user()->can('items.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');
        //$items = $itemModel->getItems();
        $items = $itemModel->findAll();

        // will need to replace next with
        $this->itemFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        $data = [
            'items' => $items,
            'itemCategories' => $itemModel->itemCategories,
        ];

        return $this->render($view, $data);
    }


    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(int $itemId)
    {
        if (!auth()->user()->can('items.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');

        $item = $itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Items.item')]),
                );
        }
        
        $specsData = $this->buildItemSpecsData($itemId);

        if ($specsData === null) {
            $specsData = [
                'category'            => null,
                'groups'              => [],
                'generalParameters'   => [],
                'parametersByGroup'   => [],
                'valuesByParameterId' => [],
            ];
        } else {
            unset($specsData['item']);
        }

        helper('form');

        $view = $this->viewPrefix . 'show';        

        return $this->render($view, array_merge([
            'item' => $item,
            'adminLink' => $this->adminLink,
            'itemCategories' => $itemModel->itemCategories,
            'itemCategoryTypes' => $itemModel->itemCategoryTypes,
            'itemStockingUnitMeasurements' =>
                $itemModel->itemStockingUnitMeasurements,
            'itemTypes' => $itemModel->itemTypes,
            'taxRates' => $itemModel->taxRates,
        ], $specsData));

    }



    /**
     * Display the "new item" form.
     */
    public function create()
    {
        if (!auth()->user()->can('items.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');
        $item = new Item();

        $view = $this->viewPrefix . 'form';
        $data = [
            'item' => $item,
            'adminLink' => $this->adminLink,
            'itemCategories' => $itemModel->itemCategories,
            'itemCategoryTypes' => $itemModel->itemCategoryTypes,
            /*'itemStockingUnitMeasurements' =>
                $itemModel->itemStockingUnitMeasurements,*/
            'itemStockingUnitMeasurements' => config('Uom'),
            'itemTypes' => $itemModel->itemTypes,
            'taxRates' => $itemModel->taxRates,
        ];

        return $this->render($view, $data);
        
    }

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $itemId)
    {
        if (!auth()->user()->can('items.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');

        $item = $itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Items.item')]),
                );
        }

        
        $view = $this->viewPrefix . 'form';
        $data = [
            'item' => $item,
            'adminLink' => $this->adminLink,
            'itemCategories' => $itemModel->itemCategories,
            'itemCategoryTypes' => $itemModel->itemCategoryTypes,
           /* 'itemStockingUnitMeasurements' =>
                $itemModel->itemStockingUnitMeasurements,*/
            'itemStockingUnitMeasurements' => config('Uom'),
            'itemTypes' => $itemModel->itemTypes,
            'taxRates' => $itemModel->taxRates,
        ];
        
        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited a item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $itemId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($itemId ?: 'new');

        if (!auth()->user()->can('items.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');

        $item = $itemId !== null ? $itemModel->find($itemId) : new Item();

        /**
         * if there is a item id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($item === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Items.item')]),
                );
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $item->$key = $value;
        // }
        $item->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $item->slug = $this->updateSlug(
            $item->slug,
            $item->title,
            $item->id ?? null,
        );
        $item->excerpt =
            mb_substr(strip_tags($item->description), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $itemModel->validationRules,
                $item->validationRules('meta'),
            ),
        );

        /** attempt validate */
        if (!$validation->run($item->toArray())) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

            // Get the fields that are allowed to be updated from your model
            $fieldsToWatch = $itemModel->allowedFields;

            $hasChanged = false;

            foreach ($fieldsToWatch as $field) {
                if ($item->hasChanged($field)) {
                    $hasChanged = true;
                    break; // Stop looking once we find one change
                }
            }

            if ($hasChanged) {
                $itemModel->save($item);
            }


        if (!isset($item->id) || !is_numeric($item->id)) {
            $item->id = $itemModel->getInsertID();
        }

        $item->syncMeta($this->request->getPost('meta') ?? []);

        session()->setFlashdata(
            'primary',
            lang('Bonfire.resourceSaved', [lang('Items.item')]),
        );


        // Recalculate and update `current_quantity`
        //$newCurrentQuantity = $itemModel->recalculateCurrentQuantity($item->id);

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . $item->id)
            ->setStatusCode(200);
    }



   /**
     * Load the item specifications modal body for a single item.
     *
     * Uses the item's category to determine which parameters to show,
     * and loads any existing values from item_specifications.
     */
    public function specs(int $itemId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->buildItemSpecsData($itemId);

        if ($data === null) {
            return $this->response->setStatusCode(404);
        }

        // Build list of other items in the same category for "copy from" dropdown
        $currentItem   = $data['item'] ?? null;
        $currentCat    = $data['category'] ?? null;
        $copyItems     = [];
        $copiedFromId  = null;

        if ($currentItem !== null && $currentCat !== null && ! empty($currentCat->id)) {
            $itemModel  = model($this->modelPrefix . 'ItemModel');
            $categoryId = (int) $currentCat->id;

            $copyItems = $itemModel
                ->where('category_id', $categoryId)
                ->where('id !=', $currentItem->id)
                ->orderBy('code', 'ASC')
                ->orderBy('title', 'ASC')
                ->findAll();

            // If requested, prefill values from another item in the same category
            $rawCopyFrom = trim((string) ($this->request->getGet('copy_from') ?? ''));

            if ($rawCopyFrom !== '') {
                // If numeric, treat as direct item ID
                if (ctype_digit($rawCopyFrom)) {
                    $copiedFromId = (int) $rawCopyFrom;
                } else {
                    // Otherwise, match against the display text "CODE - Title" from the datalist
                    foreach ($copyItems as $copyItem) {
                        $display = trim(($copyItem->code ?? '') . ' - ' . ($copyItem->title ?? ''));
                        if ($display === $rawCopyFrom) {
                            $copiedFromId = (int) ($copyItem->id ?? 0);
                            break;
                        }
                    }
                }
            }

            if ($copiedFromId !== null && $copiedFromId > 0) {
                $sourceItem = $itemModel
                    ->where('category_id', $categoryId)
                    ->find($copiedFromId);

                if ($sourceItem !== null) {
                    $itemSpecModel = model(ItemSpecificationModel::class);

                    $sourceSpecs = $itemSpecModel
                        ->where('item_id', $copiedFromId)
                        ->findAll();

                    $valuesByParameterId = [];
                    foreach ($sourceSpecs as $spec) {
                        $valuesByParameterId[(int) $spec->specification_parameter_id] = $spec;
                    }

                    $data['valuesByParameterId'] = $valuesByParameterId;
                } else {
                    $copiedFromId = null;
                }
            }
        }

        $data['copyItems']    = $copyItems;
        $data['copiedFromId'] = $copiedFromId;

        return view($this->viewPrefix . '_item_specs_modal_body', $data);
    }

    /**
     * Save item specification values for all parameters in the item's category.
     *
     * Expects POST data in the form of spec_values[parameter_id] => value.
     */
    public function saveSpecs(int $itemId)
    {
        if (! auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');
        $item      = $itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return $this->response->setStatusCode(404);
        }

        $categoryId = (int) ($item->category_id ?? 0);
        if ($categoryId === 0) {
            return $this->response->setStatusCode(400);
        }

        $parameterModel = model(SpecificationParameterModel::class);
        $parameters     = $parameterModel
            ->where('item_category_id', $categoryId)
            ->findAll();

        $validParamIds = [];
        foreach ($parameters as $parameter) {
            $validParamIds[] = (int) $parameter->id;
        }

        $specValues = (array) $this->request->getPost('spec_values');

        $itemSpecModel = model(ItemSpecificationModel::class);

        foreach ($validParamIds as $paramId) {
            $rawValue = $specValues[$paramId] ?? '';
            $value    = trim((string) $rawValue);

            $existing = $itemSpecModel
                ->where('item_id', $itemId)
                ->where('specification_parameter_id', $paramId)
                ->first();

            if ($value === '') {
                if ($existing !== null) {
                    $itemSpecModel->delete($existing->id);
                }
                continue;
            }

            $data = [
                'item_id'                   => $itemId,
                'specification_parameter_id'=> $paramId,
                'specification_value'       => $value,
            ];

            if ($existing !== null) {
                $data['id'] = $existing->id;
            }

            $itemSpecModel->save($data);
        }
        $redirectUrl = $this->adminLink . 'show/' . $itemId;

        return $this->response
            ->setHeader('HX-Redirect', $redirectUrl)
            ->setStatusCode(200);
    }


    /**
     * Read-only view of item specifications for use in modals.
     */
    public function viewSpecs(int $itemId)
    {
        if (! auth()->user()->can('items.view')) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->buildItemSpecsData($itemId);

        if ($data === null) {
            return $this->response->setStatusCode(404);
        }

        return view($this->viewPrefix . '_item_specs_view_body', $data);
    }


    /**
     * Printable view of item specifications for a single item.
     */
    public function printSpecs(int $itemId)
    {
        if (! auth()->user()->can('items.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = $this->buildItemSpecsData($itemId);

        if ($data === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Items.item')]),
                );
        }

        return view($this->viewPrefix . 'item_specs_print', $data);
    }


    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function history(int $itemId)
    {
        
        $itemModel = model($this->modelPrefix . 'ItemModel');

        //$item = $itemModel->withDeleted()->find($itemId);
        $history = $itemModel->getItemSalesHistory($itemId);

                                
        return $this->render($this->viewPrefix . '_history', [
            'history' => $history,
            'adminLink' => $this->adminLink,
            
        ]);

    }


    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $itemId)
    {
        if (!auth()->user()->can('items.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');
        /** @var User|null $user */
        $item = $itemModel->find($itemId);

        if ($item === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Items.item')]),
                );
        }

        if (!$itemModel->delete($item->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('Items.item')]),
            );
    }

    /**
     * Deletes multiple items from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('items.delete')) {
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
                    lang('Bonfire.resourcesNotSelected', [lang('Items.items')]),
                );
        }
        $ids = array_keys($ids);

        $itemModel = model($this->modelPrefix . 'ItemModel');

        if (!$itemModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Items.items')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $itemModel = model($this->modelPrefix . 'ItemModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $itemModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $itemModel = model($this->modelPrefix . 'ItemModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $itemModel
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
                config('Items')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Items\Views\_tinymce', [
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
        $itemId = $this->request->getPost('id');
        $code = $this->request->getPost('code');
        $title = $this->request->getPost('title');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($itemId ?: 'new');

        if (!auth()->user()->can('items.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $itemModel = model($this->modelPrefix . 'ItemModel');

        $item = $itemId !== null ? $itemModel->find($itemId) : new Item();

        /**
         * if there is a item id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($item === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Items.item')]),
                );
        }

        $item->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $item->slug = $this->updateSlug(
            $item->slug,
            $item->title,
            $item->id ?? null,
        );
        $item->excerpt =
            mb_substr(strip_tags($item->description), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $itemModel->validationRules,
                $item->validationRules('meta'),
            ),
        );

        if (!$validation->run($item->toArray())) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        /** do the saving */

        if ($item->hasChanged()) {
            if ($itemId > 0) {
                $countCode = $itemModel->checkDuplicate('code', $code, $itemId);
            } else {
                $countCode = $itemModel->checkDuplicate('code', $code);
            }

            if ($countCode === 0) {
                $itemModel->save($item);
                //echo alert('primary', "Count code: $countCode");
            } else {
                echo alert('danger', lang('Items.codeAlreadyExists'));
                exit();
            }
        }

        if (!isset($item->id) || !is_numeric($item->id)) {
            $item->id = $itemModel->getInsertID();
        }

        $item->syncMeta($this->request->getPost('meta') ?? []);

        echo alert(
            'primary',
            lang('Bonfire.resourceSaved', [lang('Items.item')]),
        );
        exit();
    }

    /**
     * Build data array for item specs views (modal body).
     *
     * Uses the item's category to determine which parameters to show,
     * and combines them with any existing item_specifications records.
     */
    protected function buildItemSpecsData(int $itemId): ?array
    {
        $itemModel = model($this->modelPrefix . 'ItemModel');
        $item      = $itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return null;
        }

        $categoryId = (int) ($item->category_id ?? 0);
        if ($categoryId === 0) {
            return null;
        }

        $categoryModel = model(ItemCategoryModel::class);
        $category      = $categoryModel->find($categoryId);

        if ($category === null) {
            return null;
        }

        $groupModel     = model(SpecificationGroupModel::class);
        $parameterModel = model(SpecificationParameterModel::class);
        $itemSpecModel  = model(ItemSpecificationModel::class);

        $groups = $groupModel
            ->where('item_category_id', $categoryId)
            ->orderBy('display_order', 'ASC')
            ->orderBy('group_name', 'ASC')
            ->findAll();

        $allParameters = $parameterModel
            ->where('item_category_id', $categoryId)
            ->orderBy('display_order', 'ASC')
            ->orderBy('parameter_name', 'ASC')
            ->findAll();

        $generalParameters = [];
        $parametersByGroup = [];

        foreach ($allParameters as $parameter) {
            $groupId = (int) ($parameter->specification_group_id ?? 0);

            if ($groupId === 0) {
                $generalParameters[] = $parameter;
                continue;
            }

            if (! isset($parametersByGroup[$groupId])) {
                $parametersByGroup[$groupId] = [];
            }

            $parametersByGroup[$groupId][] = $parameter;
        }

        $itemSpecs = $itemSpecModel
            ->where('item_id', $itemId)
            ->findAll();

        $valuesByParameterId = [];
        foreach ($itemSpecs as $spec) {
            $valuesByParameterId[(int) $spec->specification_parameter_id] = $spec;
        }

        return [
            'item'                 => $item,
            'category'             => $category,
            'groups'               => $groups,
            'generalParameters'    => $generalParameters,
            'parametersByGroup'    => $parametersByGroup,
            'valuesByParameterId'  => $valuesByParameterId,
        ];
    }
}
