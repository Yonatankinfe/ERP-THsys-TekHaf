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
        $statistics = $this->itemService->getStatistics();
        
        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';
        
        return $this->render(
            $view,
            array_merge($this->commonData, [
                'items' => $items,
                'statistics' => $statistics,
                'search' => $search,
                'category_type' => $categoryType,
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
                'category_type' => $item->category_type,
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
        
        // Get specifications with structure
        $specStructure = $this->itemService->getCategorySpecStructure($item->category_id);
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
        
        // Validate file
        if (!$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please upload a valid file'
            ]);
        }
        
        // Check file extension
        $extension = $file->getExtension();
        $allowedExtensions = ['xlsx', 'xls', 'csv'];
        
        if (!in_array($extension, $allowedExtensions)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please upload an Excel file (.xlsx, .xls) or CSV (.csv)'
            ]);
        }
        
        try {
            // Parse file based on type
            if ($extension === 'csv') {
                $data = $this->parseCSV($file);
            } else {
                $data = $this->parseExcel($file, $extension);
            }
            
            if (!$data['success']) {
                return $this->response->setJSON($data);
            }
            
            $rows = $data['rows'];
            $header = $data['header'];
            $totalRows = $data['total_rows'];
            
            // Validate header
            $expectedHeaders = ['Code', 'Title', 'Description', 'Current quantity', 'Selling Price'];
            if (!$this->validateHeader($header, $expectedHeaders)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid file format. Expected columns: Code, Title, Description, Current quantity, Selling Price',
                    'found_headers' => $header
                ]);
            }
            
            // Map column indices
            $columnMap = $this->mapColumns($header);
            
            // Process data
            $batchSize = 50;
            $batch = [];
            $totalProcessed = 0;
            $errors = [];
            $duplicates = [];
            $existingCodes = [];
            $allCodes = [];
            
            // First pass: collect all codes for duplicate checking
            foreach ($rows as $row) {
                if (empty(array_filter($row))) {
                    continue;
                }
                
                $codeIndex = $columnMap['code'];
                if (isset($row[$codeIndex]) && !empty(trim($row[$codeIndex]))) {
                    $code = trim($row[$codeIndex]);
                    $allCodes[] = $code;
                }
            }
            
            // Check for duplicate codes in file
            $codeCounts = array_count_values($allCodes);
            foreach ($codeCounts as $code => $count) {
                if ($count > 1) {
                    $duplicates[] = "Duplicate code '$code' found $count times";
                }
            }
            
            // Check existing codes in database
            if (!empty($allCodes)) {
                $existingCodes = $this->itemModel
                    ->whereIn('code', array_unique($allCodes))
                    ->findColumn('code') ?? [];
            }
            
            // Second pass: process data
            $rowNumber = 1;
            $processedCount = 0;
            
            foreach ($rows as $row) {
                $rowNumber++;
                
                if (empty(array_filter($row))) {
                    continue;
                }
                
                // Get data using mapped columns
                $code = isset($row[$columnMap['code']]) ? trim($row[$columnMap['code']]) : '';
                $title = isset($row[$columnMap['title']]) ? trim($row[$columnMap['title']]) : '';
                $description = isset($row[$columnMap['description']]) ? trim($row[$columnMap['description']]) : '';
                $quantity = isset($row[$columnMap['quantity']]) ? $this->parseNumber($row[$columnMap['quantity']]) : 0;
                $price = isset($row[$columnMap['price']]) ? $this->parseNumber($row[$columnMap['price']]) : 0;
                
                // Skip rows with empty code
                if (empty($code)) {
                    $errors[] = "Row $rowNumber: Code is empty";
                    continue;
                }
                
                // Check if code already exists in database
                if (in_array($code, $existingCodes)) {
                    $errors[] = "Row $rowNumber: Code '$code' already exists in database";
                    continue;
                }
                
                // Generate hash
                $hashId = $this->itemService->generateHashId();
                
                $batch[] = [
                    'hash_id' => $hashId,
                    'slug' => $hashId,
                    'code' => $code,
                    'title' => $title,
                    'description' => $description,
                    'current_quantity' => (int) $quantity,
                    'quantity' => (int) $quantity,
                    'selling_price' => (float) $price,
                    'price' => (float) $price,
                    'weighted_average_cost' => 0.0,
                    'stocking_unit_measurement' => 'PCS',
                    'opening_balance' => 0,
                    'reorder_quantity' => 5,
                    'category_id' => 0,
                    'category_type' => 'other',
                    'default_tax_rate_id' => 2,
                    'created_at' => Time::now()->toDateTimeString(),
                    'updated_at' => Time::now()->toDateTimeString(),
                ];
                
                $processedCount++;
                
                // Process batch when it reaches batch size
                if (count($batch) >= $batchSize) {
                    try {
                        $result = $this->itemService->insertBatch($batch);
                        if ($result['success']) {
                            $totalProcessed += count($batch);
                        } else {
                            $errors[] = "Failed to insert batch starting at row " . ($rowNumber - count($batch)) . ": " . $result['message'];
                        }
                        $batch = [];
                        
                        // Update progress
                        $this->updateImportProgress($totalProcessed, $totalRows, count($errors));
                    } catch (\Exception $e) {
                        $errors[] = 'Error processing batch: ' . $e->getMessage();
                        $batch = [];
                    }
                }
            }
            
            // Process remaining batch
            if (!empty($batch)) {
                try {
                    $result = $this->itemService->insertBatch($batch);
                    if ($result['success']) {
                        $totalProcessed += count($batch);
                    } else {
                        $errors[] = "Failed to insert final batch: " . $result['message'];
                    }
                } catch (\Exception $e) {
                    $errors[] = 'Error processing final batch: ' . $e->getMessage();
                }
            }
            
            // Final progress update
            $this->updateImportProgress($totalProcessed, $totalRows, count($errors));
            
            // Clear progress after a delay so the frontend can see it
            $this->clearImportProgressDelayed();
            
            $response = [
                'success' => empty($errors) || $totalProcessed > 0,
                'processed' => $totalProcessed,
                'total' => $totalRows,
                'errors' => $errors,
                'duplicates' => $duplicates,
                'message' => $totalProcessed > 0 
                    ? "Successfully imported $totalProcessed items" 
                    : "No items were imported"
            ];
            
            return $this->response->setJSON($response);
            
        } catch (\Exception $e) {
            log_message('error', 'Import failed: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error processing file: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Get import progress
     */
    public function getImportProgress(): ResponseInterface
    {
        // Check if we need to clear progress
        if (session()->get('clear_progress_on_next_request')) {
            session()->remove($this->importProgressKey);
            session()->remove('clear_progress_on_next_request');
            
            return $this->response->setJSON([
                'progress' => 100,
                'processed' => 0,
                'total' => 0,
                'errors' => 0,
                'completed' => true,
                'cleared' => true
            ]);
        }
        
        if (!session()->has($this->importProgressKey)) {
            return $this->response->setJSON([
                'progress' => 0,
                'processed' => 0,
                'total' => 0,
                'errors' => 0,
                'completed' => false
            ]);
        }
        
        $progress = session()->get($this->importProgressKey);
        
        return $this->response->setJSON([
            'progress' => $progress['progress'] ?? 0,
            'processed' => $progress['processed'] ?? 0,
            'total' => $progress['total'] ?? 0,
            'errors' => $progress['errors'] ?? 0,
            'completed' => $progress['completed'] ?? false
        ]);
    }
    
    /**
     * Clear import progress
     */
    public function clearImportProgress(): ResponseInterface
    {
        session()->remove($this->importProgressKey);
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Import progress cleared'
        ]);
    }
    
    // ==================== IMPORT HELPER METHODS ====================
    
    /**
     * Parse Excel file
     */
    private function parseExcel($file, $extension): array
    {
        try {
            $filePath = $file->getTempName();
            
            if ($extension === 'xlsx') {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            } else {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
            }
            
            $spreadsheet = $reader->load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            $header = array_shift($rows);
            $header = array_map('trim', $header);
            
            return [
                'success' => true,
                'header' => $header,
                'rows' => $rows,
                'total_rows' => count($rows)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error reading Excel file: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Parse CSV file
     */
    private function parseCSV($file): array
    {
        try {
            $filePath = $file->getTempName();
            $handle = fopen($filePath, 'r');
            
            if (!$handle) {
                return [
                    'success' => false,
                    'message' => 'Could not open CSV file'
                ];
            }
            
            // Detect delimiter
            $delimiter = $this->detectDelimiter($handle);
            
            // Read header
            $header = fgetcsv($handle, 0, $delimiter);
            $header = array_map('trim', $header);
            
            // Read all rows
            $rows = [];
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (!empty(array_filter($row))) {
                    $rows[] = $row;
                }
            }
            
            fclose($handle);
            
            return [
                'success' => true,
                'header' => $header,
                'rows' => $rows,
                'total_rows' => count($rows)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error reading CSV file: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Detect CSV delimiter
     */
    private function detectDelimiter($handle): string
    {
        $firstLine = fgets($handle);
        rewind($handle);
        
        $delimiters = [',', ';', "\t", '|'];
        $counts = [];
        
        foreach ($delimiters as $delimiter) {
            $counts[$delimiter] = substr_count($firstLine, $delimiter);
        }
        
        arsort($counts);
        return key($counts) ?: ',';
    }
    
    /**
     * Validate header
     */
    private function validateHeader(array $header, array $expected): bool
    {
        $header = array_map('trim', $header);
        $headerLower = array_map('strtolower', $header);
        $expectedLower = array_map('strtolower', $expected);
        
        foreach ($expectedLower as $expectedCol) {
            if (!in_array($expectedCol, $headerLower)) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Map column names to indices
     */
    private function mapColumns(array $header): array
    {
        $header = array_map('trim', $header);
        $map = [];
        
        foreach ($header as $index => $column) {
            $columnLower = strtolower($column);
            
            if (strpos($columnLower, 'code') !== false || strpos($columnLower, 'item') !== false) {
                $map['code'] = $index;
            } elseif (strpos($columnLower, 'title') !== false || strpos($columnLower, 'name') !== false) {
                $map['title'] = $index;
            } elseif (strpos($columnLower, 'description') !== false || strpos($columnLower, 'desc') !== false) {
                $map['description'] = $index;
            } elseif (strpos($columnLower, 'quantity') !== false || strpos($columnLower, 'qty') !== false || strpos($columnLower, 'current') !== false) {
                $map['quantity'] = $index;
            } elseif (strpos($columnLower, 'price') !== false || strpos($columnLower, 'selling') !== false || strpos($columnLower, 'cost') !== false) {
                $map['price'] = $index;
            }
        }
        
        // Set defaults if not found
        if (!isset($map['code'])) $map['code'] = 0;
        if (!isset($map['title'])) $map['title'] = 1;
        if (!isset($map['description'])) $map['description'] = 2;
        if (!isset($map['quantity'])) $map['quantity'] = 3;
        if (!isset($map['price'])) $map['price'] = 4;
        
        return $map;
    }
    
    /**
     * Parse numbers from cells
     */
    private function parseNumber($value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }
        
        // Remove currency symbols and spaces
        $value = preg_replace('/[^0-9.,-]/', '', $value);
        
        // Handle European format (comma as decimal)
        if (strpos($value, ',') !== false && strpos($value, '.') === false) {
            $value = str_replace(',', '.', $value);
        }
        
        // Handle numbers with both comma and dot (e.g., 1,234.56)
        if (strpos($value, ',') !== false && strpos($value, '.') !== false) {
            $value = str_replace(',', '', $value);
        }
        
        return (float) $value;
    }
    
    /**
     * Update import progress in session
     */
    private function updateImportProgress($processed, $total, $errors = 0)
    {
        $progress = [
            'processed' => $processed,
            'total' => $total,
            'progress' => $total > 0 ? round(($processed / $total) * 100) : 0,
            'errors' => $errors,
            'completed' => $processed >= $total && $total > 0,
            'timestamp' => time()
        ];
        
        session()->set($this->importProgressKey, $progress);
    }
    
    /**
     * Clear import progress after a short delay
     */
    private function clearImportProgressDelayed(): void
    {
        session()->set('clear_progress_on_next_request', true);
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