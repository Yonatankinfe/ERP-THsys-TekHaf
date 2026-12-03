<?php

namespace App\Modules\Items\Services;

use App\Modules\Items\Models\ItemModel;
use App\Modules\Items\Models\ItemCategoryModel;
use App\Modules\Items\Models\ItemSpecificationModel;
use App\Modules\Items\Models\SpecificationGroupModel;
use App\Modules\Items\Models\SpecificationParameterModel;
use App\Modules\Items\Constants\ItemStatus;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;


use App\Modules\Items\Entities\Item;
use CodeIgniter\I18n\Time;
use Exception;

class ItemService
{
    private ItemModel $itemModel;
    private ItemCategoryModel $categoryModel;
    private ItemSpecificationModel $itemSpecModel;
    private SpecificationGroupModel $groupModel;
    private SpecificationParameterModel $parameterModel;
    private string $importProgressKey = "import_progress";

    public function __construct(
        ItemModel $itemModel,
        ItemCategoryModel $categoryModel,
        ItemSpecificationModel $itemSpecModel,
        SpecificationGroupModel $groupModel,
        SpecificationParameterModel $parameterModel
    ) {
        $this->itemModel = $itemModel;
        $this->categoryModel = $categoryModel;
        $this->itemSpecModel = $itemSpecModel;
        $this->groupModel = $groupModel;
        $this->parameterModel = $parameterModel;
    }

    /**
     * Get filtered Items for DataTables
     */
    public function getItems(array $filters = []): array
    {
        
        return $this->itemModel->getItemsByFilters($filters);       
    }

    /**
     * Get single item by ID
     */
    public function getItemById(int $itemId): ?object
    {
        return $this->itemModel->find($itemId);
    }

    /**
     * Get item by hash ID
     */
    public function getItemByHash(string $hashId): ?object
    {
        return $this->itemModel->where("hash_id", $hashId)->first();
    }

    /**
     * Get item with all details
     */
    public function getItemDetails(int $itemId): array
    {
        $item = $this->getItemById($itemId);

        if (!$item) {
            return [
                "item" => null,
                "category" => null,
                "specs" => []
            ];
        }

        return [
            "item" => $item,
            "category" => $this->categoryModel->find($item->category_id),
            "specs" => $this->itemSpecModel
                ->where("item_id", $itemId)
                ->findAll()
        ];
    }

    /**
     * Validation rules for item
     */
    protected function validationRules(): array
    {
        return [
            "id" => ["label" => "ID", "rules" => "permit_empty|numeric"],
            "code" => [
                "label" => "Item code",
                "rules" =>
                    "required|min_length[4]|is_unique[items.code,id,{id}]",
                "errors" => [
                    "is_unique" =>
                        'The Code "{value}" already exists. Please use another code.',
                    "required" => "The Code is required and cannot be empty.",
                    "min_length" =>
                        "The Code must be at least 4 characters long."
                ]
            ],
            "title" => [
                "label" => "Item name",
                "rules" => "required|min_length[4]|max_length[250]",
                "errors" => [
                    "required" => "The Item name is required.",
                    "min_length" =>
                        "The Item name must be at least 4 characters long.",
                    "max_length" =>
                        "The Item name cannot exceed 250 characters."
                ]
            ],
            "price" => [
                "label" => "Selling price",
                "rules" => "required|numeric|greater_than_equal_to[0]",
                "errors" => [
                    "required" => "The Selling price is required.",
                    "numeric" => "The Selling price must be a number.",
                    "greater_than_equal_to" =>
                        "The Selling price must be greater than or equal to 0."
                ]
            ],
            "category_type" => [
                "label" => "Category",
                "rules" => "required",
                "errors" => ["required" => "Please select a Category."]
            ],
            "type" => [
                "label" => "Item type",
                "rules" => "required",
                "errors" => ["required" => "Please select an Item type."]
            ],
            "is_in_active" => [
                "label" => "Item status",
                "rules" => "permit_empty|in_list[0,1]"
            ],
            "stocking_unit_measurement" => [
                "label" => "Unit of measure",
                "rules" => "required",
                "errors" => ["required" => "Please select a Unit of measure."]
            ],
            "default_tax_rate_id" => [
                "label" => "Tax rate",
                "rules" => "required",
                "errors" => ["required" => "Please select a Tax rate."]
            ]
        ];
    }

    /**
     * Validate and save item
     */
    public function validateAndSave(array $postData, ?int $itemId = null): array
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        if (!$validation->withRequest(service("request"))->run()) {
            return [
                "success" => false,
                "errors" => $validation->getErrors()
            ];
        }

        // Generate hash_id for new items
        if (!$itemId) {
            $postData["hash_id"] = $this->itemModel->generateUniqueHashId();
            $postData["slug"] = $postData["hash_id"];
        }

        $result = $this->saveItem($postData, $itemId);

        return $result;
    }

    /**
     * Save item
     */
    public function saveItem(array $data, ?int $itemId = null): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $item = $itemId ? $this->itemModel->find($itemId) : new Item();

            if ($item === null) {
                throw new Exception("Item not found");
            }

            $item->fill($data);
            if (! array_key_exists('is_in_active', $data) || $data['is_in_active'] === '') {
                $item->is_in_active = $itemId === null ? 1 : ($item->is_in_active ?? 1);
            }
            $item->excerpt =
                mb_substr(strip_tags($item->description ?? ""), 0, 100) . "...";

            // Generate slug if not set
            if (empty($item->slug)) {
                $item->slug =
                    $item->hash_id ?? $this->itemModel->generateUniqueHashId();
            }

            // Check duplicate code
            if (!$itemId) {
                $countCode = $this->itemModel->checkDuplicate(
                    "code",
                    $data["code"]
                );
            } else {
                $countCode = $this->itemModel->checkDuplicate(
                    "code",
                    $data["code"],
                    $itemId
                );
            }

            if ($countCode > 0) {
                throw new Exception("Item code already exists");
            }

            $saved = $this->itemModel->save($item);

            if (!$saved) {
                throw new Exception("Failed to save item");
            }

            $newId = $itemId ?? $this->itemModel->getInsertID();

            // Sync specifications if provided
            if (!empty($data["specs"])) {
                $this->saveSpecifications($newId, $data["specs"]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return [
                    "success" => false,
                    "message" => "Database transaction failed"
                ];
            }

            $db->transComplete();

            return [
                "success" => true,
                "item_id" => $newId,
                "hash_id" => $item->hash_id ?? null
            ];
        } catch (Exception $e) {
            $db->transRollback();
            log_message("error", "Item save failed: " . $e->getMessage());
            return ["success" => false, "message" => $e->getMessage()];
        }
    }

    /**
     * Save item specifications
     */
    public function saveSpecifications(int $itemId, array $specs): bool
    {
        // Delete existing specs
        $this->itemSpecModel->where("item_id", $itemId)->delete();

        foreach ($specs as $paramId => $value) {
            $trimmedValue = trim((string) $value);
            if ($trimmedValue === '') {
                continue;
            }

            $this->itemSpecModel->insert([
                "item_id" => $itemId,
                "specification_parameter_id" => (int) $paramId,
                "specification_value" => $trimmedValue
            ]);
        }

        return true;
    }

    /**
     * Delete item
     */
    public function deleteItem(int $itemId): bool
    {
        $item = $this->itemModel->find($itemId);
        if (!$item) {
            return false;
        }

        // Delete specifications first
        $this->itemSpecModel->where("item_id", $itemId)->delete();

        return $this->itemModel->delete($itemId);
    }

    /**
     * Get item statistics
     */
    public function getStatistics(): array
    {
        return [
            "total" => $this->itemModel->countAll(),
            "active" => $this->itemModel
                ->where("is_in_active", 1)
                ->countAllResults(),
            "inactive" => $this->itemModel
                ->where("is_in_active", 0)
                ->countAllResults(),
            "low_stock" => $this->itemModel
                ->where("current_quantity <=", 10)
                ->where("current_quantity >", 0)
                ->countAllResults(),
            "out_of_stock" => $this->itemModel
                ->where("current_quantity", 0)
                ->countAllResults(),
            "today" => $this->itemModel->countItemsToday(),
            "past7Days" => $this->itemModel->countItemsPast7Days(),
            "past30Days" => $this->itemModel->countItemsPast30Days()
        ];
    }

    /**
     * Search items for autocomplete
     */
    public function searchItems(string $searchTerm): array
    {
        return $this->itemModel->searchItems($searchTerm);
    }

    /**
     * Get item by code
     */
    public function getItemByCode(string $code): ?object
    {
        return $this->itemModel->where("code", $code)->first();
    }

    /**
     * Get items by category
     */
    public function getItemsByCategory(int $categoryId): array
    {
        return $this->itemModel->where("category_id", $categoryId)->findAll();
    }

    /**
     * Get item specifications
     */
    public function getItemSpecifications(int $itemId): array
    {
        $specs = $this->itemSpecModel->where("item_id", $itemId)->findAll();
        $result = [];

        foreach ($specs as $spec) {
            $result[$spec->specification_parameter_id] =
                $spec->specification_value;
        }

        return $result;
    }

    /**
     * Get category with its specification structure
     */
    public function getCategorySpecStructure(int $categoryId): array
    {
        $category = $this->categoryModel->find($categoryId);
        if (!$category) {
            return ["category" => null, "groups" => [], "parameters" => []];
        }

        $groups = $this->groupModel
            ->where("item_category_id", $categoryId)
            ->orderBy("display_order", "ASC")
            ->orderBy("group_name", "ASC")
            ->findAll();

        $parameters = $this->parameterModel
            ->where("item_category_id", $categoryId)
            ->orderBy("display_order", "ASC")
            ->orderBy("parameter_name", "ASC")
            ->findAll();

        return [
            "category" => $category,
            "groups" => $groups,
            "parameters" => $parameters
        ];
    }

    /**
     * Get specification entities for an item keyed by parameter ID.
     *
     * @return array<int, object>
     */
    public function getItemSpecEntitiesByParameterId(int $itemId): array
    {
        $itemSpecs = $this->itemSpecModel->where("item_id", $itemId)->findAll();
        $valuesByParameterId = [];

        foreach ($itemSpecs as $spec) {
            $valuesByParameterId[(int) $spec->specification_parameter_id] = $spec;
        }

        return $valuesByParameterId;
    }

    /**
     * Build structured specification view data expected by item show/modal/print views.
     */
    public function getItemSpecsViewData(int $itemId, bool $includeDeleted = false): ?array
    {
        $item = $includeDeleted
            ? $this->itemModel->withDeleted()->find($itemId)
            : $this->itemModel->find($itemId);

        if ($item === null) {
            return null;
        }

        $categoryId = (int) ($item->category_id ?? 0);
        if ($categoryId <= 0) {
            return [
                "item" => $item,
                "category" => null,
                "groups" => [],
                "generalParameters" => [],
                "parametersByGroup" => [],
                "valuesByParameterId" => [],
            ];
        }

        $structure = $this->getCategorySpecStructure($categoryId);
        if ($structure["category"] === null) {
            return [
                "item" => $item,
                "category" => null,
                "groups" => [],
                "generalParameters" => [],
                "parametersByGroup" => [],
                "valuesByParameterId" => [],
            ];
        }

        $generalParameters = [];
        $parametersByGroup = [];

        foreach ($structure["parameters"] as $parameter) {
            $groupId = (int) ($parameter->specification_group_id ?? 0);

            if ($groupId === 0) {
                $generalParameters[] = $parameter;
                continue;
            }

            $parametersByGroup[$groupId][] = $parameter;
        }

        return [
            "item" => $item,
            "category" => $structure["category"],
            "groups" => $structure["groups"],
            "generalParameters" => $generalParameters,
            "parametersByGroup" => $parametersByGroup,
            "valuesByParameterId" => $this->getItemSpecEntitiesByParameterId($itemId),
        ];
    }

    /**
     * Resolve copy-from item ID and prefilled specification values for the specs modal.
     *
     * @param array<int, object> $copyItems
     * @return array{copiedFromId: int|null, valuesByParameterId: array<int, object>|null}
     */
    public function resolveSpecsCopySource(int $categoryId, array $copyItems, string $rawCopyFrom): array
    {
        $rawCopyFrom = trim($rawCopyFrom);
        if ($rawCopyFrom === '') {
            return ["copiedFromId" => null, "valuesByParameterId" => null];
        }

        $copiedFromId = null;
        if (ctype_digit($rawCopyFrom)) {
            $copiedFromId = (int) $rawCopyFrom;
        } else {
            foreach ($copyItems as $copyItem) {
                $display = trim(($copyItem->code ?? '') . ' - ' . ($copyItem->title ?? ''));
                if ($display === $rawCopyFrom) {
                    $copiedFromId = (int) ($copyItem->id ?? 0);
                    break;
                }
            }
        }

        if ($copiedFromId === null || $copiedFromId <= 0) {
            return ["copiedFromId" => null, "valuesByParameterId" => null];
        }

        $sourceItem = $this->itemModel
            ->where("category_id", $categoryId)
            ->find($copiedFromId);

        if ($sourceItem === null) {
            return ["copiedFromId" => null, "valuesByParameterId" => null];
        }

        return [
            "copiedFromId" => $copiedFromId,
            "valuesByParameterId" => $this->getItemSpecEntitiesByParameterId($copiedFromId),
        ];
    }

    /**
     * Get similar items for copy
     */
    public function getSimilarItems(int $categoryId, int $excludeItemId): array
    {
        return $this->itemModel
            ->where("category_id", $categoryId)
            ->where("id !=", $excludeItemId)
            ->orderBy("code", "ASC")
            ->orderBy("title", "ASC")
            ->findAll();
    }
   // ==================== IMPORT METHODS ====================
    
    /**
     * Process import from Excel/CSV file
     */
    public function processImport($file, int $userId): array
    {
        // Validate file
        if (!$file->isValid()) {
            return [
                'success' => false,
                'message' => 'Please upload a valid file'
            ];
        }
        
        // Check file extension
        $extension = $file->getExtension();
        $allowedExtensions = ['xlsx', 'xls', 'csv'];
        
        if (!in_array($extension, $allowedExtensions)) {
            return [
                'success' => false,
                'message' => 'Please upload an Excel file (.xlsx, .xls) or CSV (.csv)'
            ];
        }
        
        try {
            // Parse file based on type
            if ($extension === 'csv') {
                $data = $this->parseCSV($file);
            } else {
                $data = $this->parseExcel($file, $extension);
            }
            
            if (!$data['success']) {
                return $data;
            }
            
            $rows = $data['rows'];
            $header = $data['header'];
            $totalRows = $data['total_rows'];
            
            // Validate header
            $expectedHeaders = ['Code', 'Title', 'Description', 'Current quantity', 'Selling Price'];
            if (!$this->validateHeader($header, $expectedHeaders)) {
                return [
                    'success' => false,
                    'message' => 'Invalid file format. Expected columns: Code, Title, Description, Current quantity, Selling Price',
                    'found_headers' => $header
                ];
            }
            
            // Map column indices
            $columnMap = $this->mapColumns($header);
            
            // Process data
            $result = $this->processImportData($rows, $columnMap, $totalRows);
            
            // Clear progress after completion
            $this->clearImportProgress();
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'Import failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error processing file: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Process import data in batches
     */
    private function processImportData(array $rows, array $columnMap, int $totalRows): array
    {
        $batchSize = 50;
        $batch = [];
        $totalProcessed = 0;
        $errors = [];
        $duplicates = [];
        $existingCodes = [];
        $allCodes = [];
        $rowNumber = 1;
        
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
        $hashId = $this->generateHashId();
        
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
            'type' => 'stock_item',  // <-- Add this required field
            'default_tax_rate_id' => 2,
            'created_at' => Time::now()->toDateTimeString(),
            'updated_at' => Time::now()->toDateTimeString(),
        ];
            
            // Process batch when it reaches batch size
            if (count($batch) >= $batchSize) {
                $result = $this->insertBatch($batch);
                if ($result['success']) {
                    $totalProcessed += count($batch);
                } else {
                    $errors[] = "Failed to insert batch starting at row " . ($rowNumber - count($batch)) . ": " . $result['message'];
                }
                $batch = [];
                
                // Update progress
                $this->updateImportProgress($totalProcessed, $totalRows, count($errors));
            }
        }
        
        // Process remaining batch
        if (!empty($batch)) {
            $result = $this->insertBatch($batch);
            if ($result['success']) {
                $totalProcessed += count($batch);
            } else {
                $errors[] = "Failed to insert final batch: " . $result['message'];
            }
        }
        
        // Final progress update
        $this->updateImportProgress($totalProcessed, $totalRows, count($errors));
        
        return [
            'success' => empty($errors) || $totalProcessed > 0,
            'processed' => $totalProcessed,
            'total' => $totalRows,
            'errors' => $errors,
            'duplicates' => $duplicates,
            'message' => $totalProcessed > 0 
                ? "Successfully imported $totalProcessed items" 
                : "No items were imported"
        ];
    }
    

/**
 * Batch insert items (for import)
 */
public function insertBatch(array $data): array
{
    if (empty($data)) {
        return ['success' => false, 'message' => 'No data to insert'];
    }
    
    $db = \Config\Database::connect();
    $db->transStart();
    
    try {
        // Process in smaller chunks for better reliability
        $chunkSize = 25;
        $chunks = array_chunk($data, $chunkSize);
        $inserted = 0;
        $errors = [];
        
        foreach ($chunks as $chunk) {
            // Clean data - only keep allowed fields
            $cleanedChunk = [];
            foreach ($chunk as $row) {
                $cleanedRow = [];
                foreach ($this->itemModel->allowedFields as $field) {
                    if (array_key_exists($field, $row)) {
                        $cleanedRow[$field] = $row[$field];
                    }
                }
                
                // Ensure required fields have values
                if (empty($cleanedRow['code'])) {
                    $errors[] = 'Code is required for row: ' . json_encode($row);
                    continue;
                }
                if (empty($cleanedRow['title'])) {
                    $errors[] = 'Title is required for row: ' . $cleanedRow['code'];
                    continue;
                }
                
                // Set defaults for required fields if not set
                if (!isset($cleanedRow['category_type']) || empty($cleanedRow['category_type'])) {
                    $cleanedRow['category_type'] = 'other';
                }
                if (!isset($cleanedRow['type']) || empty($cleanedRow['type'])) {
                    $cleanedRow['type'] = 'stock_item';
                }
                if (!isset($cleanedRow['stocking_unit_measurement']) || empty($cleanedRow['stocking_unit_measurement'])) {
                    $cleanedRow['stocking_unit_measurement'] = 'PCS';
                }
                if (!isset($cleanedRow['default_tax_rate_id']) || empty($cleanedRow['default_tax_rate_id'])) {
                    $cleanedRow['default_tax_rate_id'] = 2;
                }
                if (!isset($cleanedRow['category_id'])) {
                    $cleanedRow['category_id'] = 0;
                }
                
                $cleanedChunk[] = $cleanedRow;
            }
            
            if (!empty($cleanedChunk)) {
                // Use direct insert without validation
                $result = $this->insertBatchDirect($cleanedChunk);
                if (!$result['success']) {
                    throw new \Exception($result['message']);
                }
                $inserted += count($cleanedChunk);
            }
        }
        
        if ($db->transStatus() === false) {
            $db->transRollback();
            return ['success' => false, 'message' => 'Database transaction failed'];
        }
        
        $db->transComplete();
        
        return ['success' => true, 'inserted' => $inserted, 'errors' => $errors];
        
    } catch (\Exception $e) {
        $db->transRollback();
        log_message('error', 'Batch insert failed: ' . $e->getMessage());
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Direct batch insert using DB builder (bypasses model validation)
 */
private function insertBatchDirect(array $data): array
{
    if (empty($data)) {
        return ['success' => false, 'message' => 'No data to insert'];
    }
    
    try {
        $db = \Config\Database::connect();
        $builder = $db->table('items');
        
        // Process in smaller chunks for better reliability
        $chunkSize = 25;
        $chunks = array_chunk($data, $chunkSize);
        
        $db->transStart();
        
        foreach ($chunks as $chunk) {
            if (!$builder->insertBatch($chunk)) {
                $db->transRollback();
                $error = $db->error();
                log_message('error', 'InsertBatchDirect: Failed to insert chunk: ' . json_encode($error));
                return ['success' => false, 'message' => 'Failed to insert batch: ' . ($error['message'] ?? 'Unknown error')];
            }
        }
        
        $db->transComplete();
        
        if ($db->transStatus() === false) {
            $error = $db->error();
            log_message('error', 'InsertBatchDirect: Transaction failed: ' . json_encode($error));
            return ['success' => false, 'message' => 'Transaction failed: ' . ($error['message'] ?? 'Unknown error')];
        }
        
        return ['success' => true, 'message' => 'Batch inserted successfully'];
        
    } catch (\Exception $e) {
        log_message('error', 'Direct batch insert failed: ' . $e->getMessage());
        return ['success' => false, 'message' => $e->getMessage()];
    }
}
    
    /**
     * Parse Excel file
     */
    private function parseExcel($file, $extension): array
    {
        try {
            $filePath = $file->getTempName();
            
            if ($extension === 'xlsx') {
                $reader = new Xlsx();
            } else {
                $reader = new Xls();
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
     * Generate unique hash ID
     */
    public function generateHashId(): string
    {
        return $this->itemModel->generateUniqueHashId();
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
     * Clear import progress
     */
    private function clearImportProgress(): void
    {
        session()->remove($this->importProgressKey);
    }
    
    /**
     * Get import progress
     */
    public function getImportProgress(): array
    {
        if (!session()->has($this->importProgressKey)) {
            return [
                'progress' => 0,
                'processed' => 0,
                'total' => 0,
                'errors' => 0,
                'completed' => false
            ];
        }
        
        return session()->get($this->importProgressKey);
    }

}
