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

//use CodeIgniter\Database\Exceptions\DataException;

class ItemController extends AdminController
{
    protected $itemFilter;
    protected $itemModel;
    protected $adminLink;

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
        $this->adminLink = site_url(ADMIN_AREA . '/settings/items/');
    }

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

        return $this->render($view, [
         
            'items' => $items,
        ]);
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
        //dd($item->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

        //  $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'item' => $item,
            'adminLink' => $this->adminLink,
            'itemCategories' => $itemModel->itemCategories,
            'itemCategoryTypes' => $itemModel->itemCategoryTypes,
            'itemStockingUnitMeasurements' =>
                $itemModel->itemStockingUnitMeasurements,
            'itemTypes' => $itemModel->itemTypes,
            'taxRates' => $itemModel->taxRates,
        ]);
    }

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $itemId)
    {
        if (!auth()->user()->can('users.edit')) {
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

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'item' => $item,
            'adminLink' => $this->adminLink,
            'itemCategories' => $itemModel->itemCategories,
            'itemCategoryTypes' => $itemModel->itemCategoryTypes,
            'itemStockingUnitMeasurements' =>
                $itemModel->itemStockingUnitMeasurements,
            'itemTypes' => $itemModel->itemTypes,
            'taxRates' => $itemModel->taxRates,
        ]);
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

        //$itemModel->checkRules();

        /** attempt validate */
        if (!$validation->run($item->toArray())) {
            //dd($validation->getErrors());
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if (
            $item->hasChanged('code') ||
            $item->hasChanged('title') ||
            $item->hasChanged('description') ||
            $item->hasChanged('category_type') ||
            $item->hasChanged('price') ||
            $item->hasChanged('part_number') ||
            $item->hasChanged('type') ||
            $item->hasChanged('stocking_unit_measurement') ||
            $item->hasChanged('minimum_stock') ||
            $item->hasChanged('reorder_quantity') ||
            $item->hasChanged('location')
        ) {
            $itemModel->save($item);
        }

        if (!isset($item->id) || !is_numeric($item->id)) {
            $item->id = $itemModel->getInsertID();
        }

        $item->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()
            ->to($this->adminLink . $item->id)
            ->with(
                'message',
                lang('Bonfire.resourceSaved', [lang('Items.item')]),
            );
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
}
