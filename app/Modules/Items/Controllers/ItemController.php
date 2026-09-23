<?php
// app/Modules/Items/Controllers/ItemController.php

namespace App\Modules\Items\Controllers;

use Bonfire\Core\AdminController;
use App\Modules\Items\Services\ItemService;
use App\Modules\Items\Services\ItemPermissionService;
use App\Modules\Items\Constants\ItemStatus;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Items\Models\ItemCategoryModel;
use App\Modules\Items\Models\ItemSpecificationModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;

class ItemController extends AdminController
{
    private ItemService $itemService;
    private ItemPermissionService $permissionService;
    
    protected $adminLink;
    protected $backLink;
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Items\Views\\';
    protected $modelPrefix = 'App\Modules\Items\Models\\';
    
    
    // Models for direct access (legacy support)
    private $itemModel;
    private $categoryModel;
    
    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        
        $this->itemService = service('itemService');
        $this->permissionService = service('itemPermissionService');
        
        $this->adminLink = site_url(ADMIN_AREA . '/items/');
        $this->backLink = site_url(ADMIN_AREA . '/items');
        
        $this->itemModel = new ItemModel();
        $this->categoryModel = new ItemCategoryModel();
        
        $this->commonData = [
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
            'now' => Time::now()->toDateTimeString(),
            'today' => Time::now()->toDateString(),
        ];
    }
    
    /**
     * List all items
     */
    public function list()
    {
        $userId = auth()->id();
        
        if (!$this->permissionService->canList($userId)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        
        // Get search value from request
        $search = $this->request->getGet('search') ?? '';
        $categories = $this->itemModel->getCategoriesForFilters();

        $type = $this->request->getGet('type') ?? '';
        $stockStatus = $this->request->getGet('stock_status') ?? '';
        
        $filters = [
            'search' => $search,
            'categories' => $categories,
            'type' => $type,
            'stock_status' => $stockStatus,
        ];
        
        $statistics = $this->itemService->getStatistics();
        
        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';
        
        return $this->render(
            $view,
            array_merge($this->commonData, [
                'statistics' => $statistics,
                'search' => $search,
                'categories' => $categories,
                'type' => $type,
                'stock_status' => $stockStatus,
                'itemCategories' => $this->itemModel->itemCategories,
                'itemCategoryTypes' => $this->itemModel->itemCategoryTypes,
                'itemTypes' => $this->itemModel->itemTypes,
                'canCreate' => $this->permissionService->canCreate($userId),
                'canEdit' => $this->permissionService->hasPermission($userId, 'items.edit'),
                'canDelete' => $this->permissionService->canDelete($userId),
                'canImport' => $this->permissionService->canImport($userId),
                'canExport' => $this->permissionService->canExport($userId),
                // Pass route URLs
                'routeShow' => site_url(ADMIN_AREA . '/items/show'),
                'routeEdit' => site_url(ADMIN_AREA . '/items/edit'),
                'routeDelete' => site_url(ADMIN_AREA . '/items/delete'),
            ])
        );
    }



    /**
     * Get items data for DataTables
     */
    public function getTableData(): ResponseInterface
    {
        $userId = auth()->id();
        
        if (!$this->permissionService->canList($userId)) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON(['error' => 'Not authorized']);
        }
        
        // Get filters from request
        $search = $this->request->getGet('search') ?? '';
        $categoryType = $this->request->getGet('category_type') ?? '';
        $type = $this->request->getGet('type') ?? '';
        $stockStatus = $this->request->getGet('stock_status') ?? '';
        
        $filters = [
            'search' => $search,
            'category_type' => $categoryType,
            'type' => $type,
            'stock_status' => $stockStatus,
        ];
        
        $items = $this->itemService->getItems($filters);
        
        $dataSet = [];
        foreach ($items as $item) {
            // Get category label
            $categoryLabels = $this->itemModel->itemCategoryTypes;
            $categoryLabel = $categoryLabels[$item->category_type] ?? $item->category_type;
            
            $dataSet[] = [
                'id' => $item->id,
                'code' => $item->code,
                'title' => $item->title,
                'category_type' => $item->category_name,
                'category_label' => $categoryLabel,
                'type' => $item->type,
                'price' => $item->price ?? 0,
                'current_quantity' => $item->current_quantity ?? 0,
            ];
        }
        
        return $this->response->setJSON(['data' => $dataSet]);
    }    
    
    /**
     * Show item details
     */
    public function show(int $itemId)
    {
        $userId = auth()->id();
        
        if (!$this->permissionService->canView($userId, 0)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $details = $this->itemService->getItemDetails($itemId);
        $item = $details['item'];
        
        if (!$item) {
            return redirect()
                ->back()
                ->with('error', 'Item not found.');
        }

        $specStructure = null;
        if (!empty($item->category_id)) {
            $specStructure = $this->itemService->getCategorySpecStructure($item->category_id);
        }
        // Handle the case when $specStructure is null        
        
        // Get specifications with structure
        //$specStructure = $this->itemService->getCategorySpecStructure($item->category_id);
        $specs = $this->itemService->getItemSpecifications($itemId);
        
        return $this->render(
            $this->viewPrefix . 'show',
            array_merge($this->commonData, [
                'item' => $item,
                'category' => $details['category'],
                'specs' => $specs,
                'specStructure' => $specStructure,
                'itemCategories' => $this->itemModel->itemCategories,
                'itemCategoryTypes' => $this->itemModel->itemCategoryTypes,
                'itemStockingUnitMeasurements' => $this->itemModel->itemStockingUnitMeasurements,
                'itemTypes' => $this->itemModel->itemTypes,
                'taxRates' => $this->itemModel->taxRates,
                'canEdit' => $this->permissionService->canEdit($userId, $item),
                'canDelete' => $this->permissionService->canDelete($userId),
            ])
        );
    }
    
    /**
     * Create new item
     */
    public function create()
    {
        $userId = auth()->id();
        
        if (!$this->permissionService->canCreate($userId)) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $item = new \App\Modules\Items\Entities\Item();
        
        return $this->renderForm($item);
    }
    
    /**
     * Edit existing item
     */
    public function edit(int $itemId)
    {
        $userId = auth()->id();
        
        if (!$this->permissionService->canEdit($userId, (object) ['user_id' => 0])) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $item = $this->itemService->getItemById($itemId);
        
        if (!$item) {
            return redirect()
                ->back()
                ->with('error', 'Item not found.');
        }
        
        if (!$this->permissionService->canEdit($userId, $item)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', 'Not authorized to edit this item.');
        }
        
        return $this->renderForm($item);
    }
    
    /**
     * Render item form
     */
    private function renderForm($item)
    {
        $userId = auth()->id();
        $canEdit = $this->permissionService->canEdit($userId, $item);
        
        return $this->render(
            $this->viewPrefix . 'form',
            array_merge($this->commonData, [
                'item' => $item,
                'itemCategories' => $this->itemModel->itemCategories,
                'itemCategoryTypes' => $this->itemModel->itemCategoryTypes,
                'itemStockingUnitMeasurements' => $this->itemModel->itemStockingUnitMeasurements,
                'itemTypes' => $this->itemModel->itemTypes,
                'taxRates' => $this->itemModel->taxRates,
                'canEdit' => $canEdit,
            ])
        );
    }
    
    /**
     * Save item
     */
    public function save(): ResponseInterface
    {
        $itemId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');
        $currentUrl = $this->adminLink . ($itemId ?: 'new');
        
        if (!auth()->user()->can('items.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $result = $this->itemService->validateAndSave(
            $this->request->getPost(),
            $itemId ? (int) $itemId : null
        );
        
        if (!$result['success']) {
            if (!empty($result['errors'])) {
                $errorHtml = '';
                foreach ($result['errors'] as $error) {
                    $errorHtml .= alert('danger', $error);
                }
                return $this->response->setStatusCode(200)->setBody($errorHtml);
            }
            
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', $result['message']));
        }
        
        session()->setFlashdata('primary', 'Item saved successfully.');
        
        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'edit/'  . $result['item_id'])
            ->setJSON(['success' => true]);
    }
    
    /**
     * Delete item
     */
    public function delete(int $itemId): ResponseInterface
    {
        if (!auth()->user()->can('items.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $result = $this->itemService->deleteItem($itemId);
        
        if (!$result) {
            return redirect()->back()->with('error', 'Failed to delete item.');
        }
        
        return redirect()->back()->with('message', 'Item deleted successfully.');
    }
    
    /**
     * Batch delete items
     */
    public function deleteBatch(): ResponseInterface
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
                ->with('error', 'No items selected.');
        }
        
        $ids = array_keys($ids);
        $deleted = 0;
        
        foreach ($ids as $id) {
            if ($this->itemService->deleteItem((int) $id)) {
                $deleted++;
            }
        }
        
        return redirect()
            ->back()
            ->with('message', "$deleted item(s) deleted successfully.");
    }

/**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $itemModel = model($this->modelPrefix . "ItemModel");
        $validation = \Config\Services::validation();
        $validation->setRules(
            $this->itemModel->getValidationRules(["only" => [$fieldName, "id"]])
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    // ==================== IMPORT/EXPORT METHODS ====================

/**
 * Display the "import" form.
 */
public function importForm()
{
    $userId = auth()->id();
    
    if (!$this->permissionService->canImport($userId)) {
        return redirect()
            ->to($this->adminLink)
            ->with('error', lang('Bonfire.notAuthorized'));
    }
    
    return $this->render(
        $this->viewPrefix . 'import',
        array_merge($this->commonData, [
            'canImport' => true,
        ])
    );
}

/**
 * Save imported items from Excel/CSV
 */
public function saveImport(): ResponseInterface
{
    $userId = auth()->id();
    
    if (!$this->permissionService->canImport($userId)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Not authorized to import items.'
        ])->setStatusCode(403);
    }
    
    $file = $this->request->getFile('import_file');
    
    // Delegate to service
    $result = $this->itemService->processImport($file, $userId);
    
    return $this->response->setJSON($result);
}

/**
 * Get import progress
 */
public function getImportProgress(): ResponseInterface
{
    $progress = $this->itemService->getImportProgress();
    
    return $this->response->setJSON($progress);
}

/**
 * Clear import progress
 */
public function clearImportProgress(): ResponseInterface
{
    $this->itemService->clearImportProgress();
    
    return $this->response->setJSON([
        'success' => true,
        'message' => 'Import progress cleared'
    ]);
}  


    /**
     * Get item specifications modal
     */
    public function specs(int $itemId)
    {
        if (!auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }
        
        $item = $this->itemService->getItemById($itemId);
        if (!$item) {
            return $this->response->setStatusCode(404);
        }
        
        $specStructure = $this->itemService->getCategorySpecStructure($item->category_id);
        $specs = $this->itemService->getItemSpecifications($itemId);
        $similarItems = $this->itemService->getSimilarItems($item->category_id, $itemId);
        
        return view($this->viewPrefix . '_item_specs_modal_body', [
            'item' => $item,
            'category' => $specStructure['category'],
            'groups' => $specStructure['groups'],
            'parameters' => $specStructure['parameters'],
            'specs' => $specs,
            'similarItems' => $similarItems,
            'adminLink' => $this->adminLink,
        ]);
    }
    
    /**
     * Save item specifications
     */
    public function saveSpecs(int $itemId): ResponseInterface
    {
        if (!auth()->user()->can('items.edit')) {
            return $this->response->setStatusCode(403);
        }
        
        $specs = (array) $this->request->getPost('spec_values');
        $result = $this->itemService->saveSpecifications($itemId, $specs);
        
        if (!$result) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to save specifications.'
            ]);
        }
        
        session()->setFlashdata('primary', 'Item specifications saved successfully.');
        
        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'show/' . $itemId)
            ->setJSON(['success' => true]);
    }
    
    /**
     * View item specifications (read-only)
     */
    public function viewSpecs(int $itemId)
    {
        if (!auth()->user()->can('items.view')) {
            return $this->response->setStatusCode(403);
        }
        
        $details = $this->itemService->getItemDetails($itemId);
        $item = $details['item'];
        
        if (!$item) {
            return $this->response->setStatusCode(404);
        }
        
        $specStructure = $this->itemService->getCategorySpecStructure($item->category_id);
        $specs = $this->itemService->getItemSpecifications($itemId);
        
        return view($this->viewPrefix . '_item_specs_view_body', [
            'item' => $item,
            'category' => $specStructure['category'],
            'groups' => $specStructure['groups'],
            'parameters' => $specStructure['parameters'],
            'specs' => $specs,
        ]);
    }
    
    /**
     * Print item specifications
     */
    public function printSpecs(int $itemId)
    {
        if (!auth()->user()->can('items.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $details = $this->itemService->getItemDetails($itemId);
        $item = $details['item'];
        
        if (!$item) {
            return redirect()
                ->back()
                ->with('error', 'Item not found.');
        }
        
        $specStructure = $this->itemService->getCategorySpecStructure($item->category_id);
        $specs = $this->itemService->getItemSpecifications($itemId);
        
        return view($this->viewPrefix . 'item_specs_print', [
            'item' => $item,
            'category' => $specStructure['category'],
            'groups' => $specStructure['groups'],
            'parameters' => $specStructure['parameters'],
            'specs' => $specs,
        ]);
    }
    
    /**
     * Get item history
     */
    public function history(int $itemId)
    {
        $history = $this->itemModel->getItemSalesHistory($itemId);
        
        return view($this->viewPrefix . '_history', [
            'history' => $history,
            'adminLink' => $this->adminLink,
        ]);
    }
    
    /**
     * Search items for autocomplete
     */
    public function searchItems(): ResponseInterface
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        
        $searchTerm = $this->request->getGet('term');
        $items = $this->itemService->searchItems($searchTerm);
        
        $data = [];
        foreach ($items as $item) {
            $data[] = [
                'id' => $item->id,
                'value' => $item->code . ' - ' . $item->title,
                'code' => $item->code,
                'title' => $item->title,
                'price' => $item->price,
                'unit_of_measure' => $item->stocking_unit_measurement,
                'current_quantity' => $item->current_quantity,
            ];
        }
        
        return $this->response->setJSON($data);
    }
}