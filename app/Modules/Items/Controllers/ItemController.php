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
use App\Modules\Items\Models\ItemModel;
use App\Modules\Items\Models\ItemSpecificationModel;
use App\Modules\Items\Models\SpecificationGroupModel;
use App\Modules\Items\Models\SpecificationParameterModel;
use App\Modules\Items\Models\ItemCategoryModel;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;

class ItemController extends AdminController
{
    protected $itemModel;
    protected $itemFilter;
    protected $adminLink;
    protected $backLink;
    //protected $inventoryTransactionsModel;
    public $now;

    protected $theme = "Admin";
    protected $viewPrefix = "App\Modules\Items\Views\\";
    protected $modelPrefix = "App\Modules\Items\Models\\";

    protected $importProgressKey = "import_progress";

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->itemFilter = model($this->modelPrefix . "ItemFilter");
        $this->itemModel = new ItemModel();
        $this->now = date("Y-m-d H:i:s");
        $this->adminLink = site_url(ADMIN_AREA . "/items/");
        $this->backLink = site_url(ADMIN_AREA . "/items");

        // Initialize import progress key if not set
        if (!isset($this->importProgressKey)) {
            $this->importProgressKey = "import_progress";
        }
    }

    /**
     *
     */
    public function list()
    {
        if (!auth()->user()->can("items.list")) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $itemModel = model($this->modelPrefix . "ItemModel");
        $items = $this->itemModel->findAll();

        // will need to replace next with
        $this->itemFilter->filter($this->request->getPost("filters"));

        $view = $this->request->is("post")
            ? $this->viewPrefix . "_table"
            : $this->viewPrefix . "list";

        $data = [
            "items" => $items,
            "itemCategories" => $this->itemModel->itemCategories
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
        if (!auth()->user()->can("items.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $itemModel = model($this->modelPrefix . "ItemModel");

        $item = $this->itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Items.item")])
                );
        }

        $specsData = $this->buildItemSpecsData($itemId);

        if ($specsData === null) {
            $specsData = [
                "category" => null,
                "groups" => [],
                "generalParameters" => [],
                "parametersByGroup" => [],
                "valuesByParameterId" => []
            ];
        } else {
            unset($specsData["item"]);
        }

        helper("form");

        $view = $this->viewPrefix . "show";

        return $this->render(
            $view,
            array_merge(
                [
                    "item" => $item,
                    "adminLink" => $this->adminLink,
                    "itemCategories" => $this->itemModel->itemCategories,
                    "itemCategoryTypes" => $this->itemModel->itemCategoryTypes,
                    "itemStockingUnitMeasurements" =>
                        $this->itemModel->itemStockingUnitMeasurements,
                    "itemTypes" => $this->itemModel->itemTypes,
                    "taxRates" => $this->itemModel->taxRates
                ],
                $specsData
            )
        );
    }

    /**
     * Display the "new item" form.
     */
    public function create()
    {
        if (!auth()->user()->can("items.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $itemModel = model($this->modelPrefix . "ItemModel");
        $item = new Item();

        $view = $this->viewPrefix . "form";
        $data = [
            "item" => $item,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
            "itemCategories" => $this->itemModel->itemCategories,
            "itemCategoryTypes" => $this->itemModel->itemCategoryTypes,
            "itemStockingUnitMeasurements" => config("Uom"),
            "itemTypes" => $this->itemModel->itemTypes,
            "taxRates" => $this->itemModel->taxRates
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
        if (!auth()->user()->can("items.edit")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $itemModel = model($this->modelPrefix . "ItemModel");

        $item = $this->itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Items.item")])
                );
        }

        $view = $this->viewPrefix . "form";
        $data = [
            "item" => $item,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
            "itemCategories" => $this->itemModel->itemCategories,
            "itemCategoryTypes" => $this->itemModel->itemCategoryTypes,
            "itemStockingUnitMeasurements" => config("Uom"),
            "itemTypes" => $this->itemModel->itemTypes,
            "taxRates" => $this->itemModel->taxRates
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
        $itemId = $this->request->getPost("id");
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($itemId ?: "new");

        if (!auth()->user()->can("items.edit")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $itemModel = model($this->modelPrefix . "ItemModel");
        $item = $itemId !== null ? $this->itemModel->find($itemId) : new Item();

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
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Items.item")])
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
            $item->id ?? null
        );
        $item->excerpt =
            mb_substr(strip_tags($item->description), 0, 100) . "...";

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $this->itemModel->validationRules,
                $item->validationRules("meta")
            )
        );

        /** attempt validate */
        if (!$validation->run($item->toArray())) {
            foreach ($validation->getErrors() as $message) {
                echo alert("danger", "$message");
            }
            exit();
        }

        // Get the fields that are allowed to be updated from your model
        $fieldsToWatch = $this->itemModel->allowedFields;

        $hasChanged = false;

        foreach ($fieldsToWatch as $field) {
            if ($item->hasChanged($field)) {
                $hasChanged = true;
                break; // Stop looking once we find one change
            }
        }

        if ($hasChanged) {
            $this->itemModel->save($item);
        }

        if (!isset($item->id) || !is_numeric($item->id)) {
            $item->id = $this->itemModel->getInsertID();
        }

        $item->syncMeta($this->request->getPost("meta") ?? []);

        session()->setFlashdata(
            "primary",
            lang("Bonfire.resourceSaved", [lang("Items.item")])
        );

        // Recalculate and update `current_quantity`
        //$newCurrentQuantity = $this->itemModel->recalculateCurrentQuantity($item->id);

        return $this->response
            ->setHeader("HX-Redirect", $this->adminLink . $item->id)
            ->setStatusCode(200);
    }

    /**
     * Display the "import" form.
     */
    public function importForm()
    {
        if (!auth()->user()->can("items.import")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $view = $this->viewPrefix . "import";
        $data = [
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Save imported items from Excel/CSV - FIXED VERSION
     */
    public function saveImport(): ResponseInterface
    {
        $file = $this->request->getFile("import_file");

        // Validate file
        if (!$file->isValid()) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Please upload a valid file"
            ]);
        }

        // Check file extension
        $extension = $file->getExtension();
        $allowedExtensions = ["xlsx", "xls", "csv"];

        if (!in_array($extension, $allowedExtensions)) {
            return $this->response->setJSON([
                "success" => false,
                "message" =>
                    "Please upload an Excel file (.xlsx, .xls) or CSV (.csv)"
            ]);
        }

        try {
            // Parse file based on type
            if ($extension === "csv") {
                $data = $this->parseCSV($file);
            } else {
                $data = $this->parseExcel($file, $extension);
            }

            if (!$data["success"]) {
                return $this->response->setJSON($data);
            }

            $rows = $data["rows"];
            $header = $data["header"];
            $totalRows = $data["total_rows"];

            // Validate header
            $expectedHeaders = [
                "Code",
                "Title",
                "Description",
                "Current quantity",
                "Selling Price"
            ];
            if (!$this->validateHeader($header, $expectedHeaders)) {
                return $this->response->setJSON([
                    "success" => false,
                    "message" =>
                        "Invalid file format. Expected columns: Code, Title, Description, Current quantity, Selling Price",
                    "found_headers" => $header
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

                $codeIndex = $columnMap["code"];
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
                $existingCodes =
                    $this->itemModel
                        ->whereIn("code", array_unique($allCodes))
                        ->findColumn("code") ?:
                    [];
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
                $code = isset($row[$columnMap["code"]])
                    ? trim($row[$columnMap["code"]])
                    : "";
                $title = isset($row[$columnMap["title"]])
                    ? trim($row[$columnMap["title"]])
                    : "";
                $description = isset($row[$columnMap["description"]])
                    ? trim($row[$columnMap["description"]])
                    : "";
                $quantity = isset($row[$columnMap["quantity"]])
                    ? $this->parseNumber($row[$columnMap["quantity"]])
                    : 0;
                $price = isset($row[$columnMap["price"]])
                    ? $this->parseNumber($row[$columnMap["price"]])
                    : 0;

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
                $hashId = $this->itemModel->generateUniqueHashId();

                $batch[] = [
                    "code" => $code,
                    "title" => $title,
                    "description" => $description,
                    "current_quantity" => (int) $quantity,
                    "quantity" => (int) $quantity,
                    "selling_price" => (float) $price,
                    "price" => (float) $price,
                    "weighted_average_cost" => 0.0,
                    "stocking_unit_measurement" => "PCS",
                    "opening_balance" => 0,
                    "reorder_quantity" => 5,
                    "category_id " => 0,
                    "category_type " => 'other',
                    "default_tax_rate_id" => 2,
                    "hash_id" => $hashId,
                    "slug" => $hashId,
                    "created_at" => $this->now,
                    "updated_at" => $this->now
                ];

                $processedCount++;

                // Process batch when it reaches batch size
                if (count($batch) >= $batchSize) {
                    try {
                        // Use direct DB insert (bypasses model validation)
                        if ($this->insertBatchDirect($batch)) {
                            $totalProcessed += count($batch);
                        } else {
                            $errors[] =
                                "Failed to insert batch starting at row " .
                                ($rowNumber - count($batch));
                        }
                        $batch = [];

                        // Update progress
                        $this->updateImportProgress(
                            $totalProcessed,
                            $totalRows,
                            count($errors)
                        );
                    } catch (\Exception $e) {
                        $errors[] =
                            "Error processing batch: " . $e->getMessage();
                        $batch = [];
                    }
                }
            }

            // Process remaining batch
            if (!empty($batch)) {
                try {
                    if ($this->insertBatchDirect($batch)) {
                        $totalProcessed += count($batch);
                    } else {
                        $errors[] = "Failed to insert final batch";
                    }
                } catch (\Exception $e) {
                    $errors[] =
                        "Error processing final batch: " . $e->getMessage();
                }
            }

            // Final progress update
            $this->updateImportProgress(
                $totalProcessed,
                $totalRows,
                count($errors)
            );

            // Clear progress after a delay so the frontend can see it
            $this->clearImportProgressDelayed();

            $response = [
                "success" => empty($errors) || $totalProcessed > 0,
                "processed" => $totalProcessed,
                "total" => $totalRows,
                "errors" => $errors,
                "duplicates" => $duplicates,
                "message" =>
                    $totalProcessed > 0
                        ? "Successfully imported $totalProcessed items"
                        : "No items were imported"
            ];

            return $this->response->setJSON($response);
        } catch (\Exception $e) {
            log_message("error", "Import failed: " . $e->getMessage());
            return $this->response->setJSON([
                "success" => false,
                "message" => "Error processing file: " . $e->getMessage()
            ]);
        }
    }

    /**
     * Direct batch insert using DB builder (bypasses model validation)
     */
    private function insertBatchDirect(array $data): bool
    {
        if (empty($data)) {
            return false;
        }

        try {
            $db = \Config\Database::connect();
            $builder = $db->table("items");

            // Process in smaller chunks for better reliability
            $chunkSize = 25;
            $chunks = array_chunk($data, $chunkSize);

            $db->transStart();

            foreach ($chunks as $chunk) {
                if (!$builder->insertBatch($chunk)) {
                    $db->transRollback();
                    log_message(
                        "error",
                        "InsertBatchDirect: Failed to insert chunk"
                    );
                    return false;
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                log_message("error", "InsertBatchDirect: Transaction failed");
                return false;
            }

            return true;
        } catch (\Exception $e) {
            log_message(
                "error",
                "Direct batch insert failed: " . $e->getMessage()
            );
            return false;
        }
    }

    /**
     * Clear import progress after a short delay
     */
    private function clearImportProgressDelayed(): void
    {
        // Store a flag to clear progress on next request
        session()->set("clear_progress_on_next_request", true);
    }

    /**
     * Get import progress - FIXED to handle completion properly
     */
    public function getImportProgress(): ResponseInterface
    {
        // Check if we need to clear progress
        if (session()->get("clear_progress_on_next_request")) {
            session()->remove($this->importProgressKey);
            session()->remove("clear_progress_on_next_request");

            return $this->response->setJSON([
                "progress" => 100,
                "processed" => 0,
                "total" => 0,
                "errors" => 0,
                "completed" => true,
                "cleared" => true
            ]);
        }

        // Make sure session is started
        if (!session()->has($this->importProgressKey)) {
            return $this->response->setJSON([
                "progress" => 0,
                "processed" => 0,
                "total" => 0,
                "errors" => 0,
                "completed" => false
            ]);
        }

        $progress = session()->get($this->importProgressKey);

        return $this->response->setJSON([
            "progress" => $progress["progress"] ?? 0,
            "processed" => $progress["processed"] ?? 0,
            "total" => $progress["total"] ?? 0,
            "errors" => $progress["errors"] ?? 0,
            "completed" => $progress["completed"] ?? false
        ]);
    }

    /**
     * Update import progress in session
     */
    private function updateImportProgress($processed, $total, $errors = 0)
    {
        $progress = [
            "processed" => $processed,
            "total" => $total,
            "progress" => $total > 0 ? round(($processed / $total) * 100) : 0,
            "errors" => $errors,
            "completed" => $processed >= $total && $total > 0,
            "timestamp" => time()
        ];

        session()->set($this->importProgressKey, $progress);
    }

    /**
     * Parse Excel file
     */
    private function parseExcel($file, $extension): array
    {
        try {
            $filePath = $file->getTempName();

            if ($extension === "xlsx") {
                $reader = new Xlsx();
            } else {
                $reader = new Xls();
            }

            $spreadsheet = $reader->load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            $header = array_shift($rows);
            $header = array_map("trim", $header);

            return [
                "success" => true,
                "header" => $header,
                "rows" => $rows,
                "total_rows" => count($rows)
            ];
        } catch (\Exception $e) {
            return [
                "success" => false,
                "message" => "Error reading Excel file: " . $e->getMessage()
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
            $handle = fopen($filePath, "r");

            if (!$handle) {
                return [
                    "success" => false,
                    "message" => "Could not open CSV file"
                ];
            }

            // Detect delimiter
            $delimiter = $this->detectDelimiter($handle);

            // Read header
            $header = fgetcsv($handle, 0, $delimiter);
            $header = array_map("trim", $header);

            // Read all rows
            $rows = [];
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (!empty(array_filter($row))) {
                    $rows[] = $row;
                }
            }

            fclose($handle);

            return [
                "success" => true,
                "header" => $header,
                "rows" => $rows,
                "total_rows" => count($rows)
            ];
        } catch (\Exception $e) {
            return [
                "success" => false,
                "message" => "Error reading CSV file: " . $e->getMessage()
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

        $delimiters = [",", ";", "\t", "|"];
        $counts = [];

        foreach ($delimiters as $delimiter) {
            $counts[$delimiter] = substr_count($firstLine, $delimiter);
        }

        arsort($counts);
        return key($counts) ?: ",";
    }

    /**
     * Clear import progress
     */
    public function clearImportProgress(): ResponseInterface
    {
        session()->remove($this->importProgressKey);

        return $this->response->setJSON([
            "success" => true,
            "message" => "Import progress cleared"
        ]);
    }

    /**
     * Validate header
     */
    private function validateHeader(array $header, array $expected): bool
    {
        $header = array_map("trim", $header);
        $headerLower = array_map("strtolower", $header);
        $expectedLower = array_map("strtolower", $expected);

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
        $header = array_map("trim", $header);
        $map = [];

        foreach ($header as $index => $column) {
            $columnLower = strtolower($column);

            if (
                strpos($columnLower, "code") !== false ||
                strpos($columnLower, "item") !== false
            ) {
                $map["code"] = $index;
            } elseif (
                strpos($columnLower, "title") !== false ||
                strpos($columnLower, "name") !== false
            ) {
                $map["title"] = $index;
            } elseif (
                strpos($columnLower, "description") !== false ||
                strpos($columnLower, "desc") !== false
            ) {
                $map["description"] = $index;
            } elseif (
                strpos($columnLower, "quantity") !== false ||
                strpos($columnLower, "qty") !== false ||
                strpos($columnLower, "current") !== false
            ) {
                $map["quantity"] = $index;
            } elseif (
                strpos($columnLower, "price") !== false ||
                strpos($columnLower, "selling") !== false ||
                strpos($columnLower, "cost") !== false
            ) {
                $map["price"] = $index;
            }
        }

        // Set defaults if not found
        if (!isset($map["code"])) {
            $map["code"] = 0;
        }
        if (!isset($map["title"])) {
            $map["title"] = 1;
        }
        if (!isset($map["description"])) {
            $map["description"] = 2;
        }
        if (!isset($map["quantity"])) {
            $map["quantity"] = 3;
        }
        if (!isset($map["price"])) {
            $map["price"] = 4;
        }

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
        $value = preg_replace("/[^0-9.,-]/", "", $value);

        // Handle European format (comma as decimal)
        if (strpos($value, ",") !== false && strpos($value, ".") === false) {
            $value = str_replace(",", ".", $value);
        }

        // Handle numbers with both comma and dot (e.g., 1,234.56)
        if (strpos($value, ",") !== false && strpos($value, ".") !== false) {
            $value = str_replace(",", "", $value);
        }

        return (float) $value;
    }

    /**
     * Load the item specifications modal body for a single item.
     *
     * Uses the item's category to determine which parameters to show,
     * and loads any existing values from item_specifications.
     */
    public function specs(int $itemId)
    {
        if (!auth()->user()->can("items.edit")) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->buildItemSpecsData($itemId);

        if ($data === null) {
            return $this->response->setStatusCode(404);
        }

        // Build list of other items in the same category for "copy from" dropdown
        $currentItem = $data["item"] ?? null;
        $currentCat = $data["category"] ?? null;
        $copyItems = [];
        $copiedFromId = null;

        if (
            $currentItem !== null &&
            $currentCat !== null &&
            !empty($currentCat->id)
        ) {
            $itemModel = model($this->modelPrefix . "ItemModel");
            $categoryId = (int) $currentCat->id;

            $copyItems = $itemModel
                ->where("category_id", $categoryId)
                ->where("id !=", $currentItem->id)
                ->orderBy("code", "ASC")
                ->orderBy("title", "ASC")
                ->findAll();

            // If requested, prefill values from another item in the same category
            $rawCopyFrom = trim(
                (string) ($this->request->getGet("copy_from") ?? "")
            );

            if ($rawCopyFrom !== "") {
                // If numeric, treat as direct item ID
                if (ctype_digit($rawCopyFrom)) {
                    $copiedFromId = (int) $rawCopyFrom;
                } else {
                    // Otherwise, match against the display text "CODE - Title" from the datalist
                    foreach ($copyItems as $copyItem) {
                        $display = trim(
                            ($copyItem->code ?? "") .
                                " - " .
                                ($copyItem->title ?? "")
                        );
                        if ($display === $rawCopyFrom) {
                            $copiedFromId = (int) ($copyItem->id ?? 0);
                            break;
                        }
                    }
                }
            }

            if ($copiedFromId !== null && $copiedFromId > 0) {
                $sourceItem = $itemModel
                    ->where("category_id", $categoryId)
                    ->find($copiedFromId);

                if ($sourceItem !== null) {
                    $itemSpecModel = model(ItemSpecificationModel::class);

                    $sourceSpecs = $itemSpecModel
                        ->where("item_id", $copiedFromId)
                        ->findAll();

                    $valuesByParameterId = [];
                    foreach ($sourceSpecs as $spec) {
                        $valuesByParameterId[
                            (int) $spec->specification_parameter_id
                        ] = $spec;
                    }

                    $data["valuesByParameterId"] = $valuesByParameterId;
                } else {
                    $copiedFromId = null;
                }
            }
        }

        $data["copyItems"] = $copyItems;
        $data["copiedFromId"] = $copiedFromId;

        return view($this->viewPrefix . "_item_specs_modal_body", $data);
    }

    /**
     * Save item specification values for all parameters in the item's category.
     *
     * Expects POST data in the form of spec_values[parameter_id] => value.
     */
    public function saveSpecs(int $itemId)
    {
        if (!auth()->user()->can("items.edit")) {
            return $this->response->setStatusCode(403);
        }

        $itemModel = model($this->modelPrefix . "ItemModel");
        $item = $this->itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return $this->response->setStatusCode(404);
        }

        $categoryId = (int) ($item->category_id ?? 0);
        if ($categoryId === 0) {
            return $this->response->setStatusCode(400);
        }

        $parameterModel = model(SpecificationParameterModel::class);
        $parameters = $parameterModel
            ->where("item_category_id", $categoryId)
            ->findAll();

        $validParamIds = [];
        foreach ($parameters as $parameter) {
            $validParamIds[] = (int) $parameter->id;
        }

        $specValues = (array) $this->request->getPost("spec_values");

        $itemSpecModel = model(ItemSpecificationModel::class);

        foreach ($validParamIds as $paramId) {
            $rawValue = $specValues[$paramId] ?? "";
            $value = trim((string) $rawValue);

            $existing = $itemSpecModel
                ->where("item_id", $itemId)
                ->where("specification_parameter_id", $paramId)
                ->first();

            if ($value === "") {
                if ($existing !== null) {
                    $itemSpecModel->delete($existing->id);
                }
                continue;
            }

            $data = [
                "item_id" => $itemId,
                "specification_parameter_id" => $paramId,
                "specification_value" => $value
            ];

            if ($existing !== null) {
                $data["id"] = $existing->id;
            }

            $itemSpecModel->save($data);
        }
        $redirectUrl = $this->adminLink . "show/" . $itemId;

        return $this->response
            ->setHeader("HX-Redirect", $redirectUrl)
            ->setStatusCode(200);
    }

    /**
     * Read-only view of item specifications for use in modals.
     */
    public function viewSpecs(int $itemId)
    {
        if (!auth()->user()->can("items.view")) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->buildItemSpecsData($itemId);

        if ($data === null) {
            return $this->response->setStatusCode(404);
        }

        return view($this->viewPrefix . "_item_specs_view_body", $data);
    }

    /**
     * Printable view of item specifications for a single item.
     */
    public function printSpecs(int $itemId)
    {
        if (!auth()->user()->can("items.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $data = $this->buildItemSpecsData($itemId);

        if ($data === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Items.item")])
                );
        }

        return view($this->viewPrefix . "item_specs_print", $data);
    }

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function history(int $itemId)
    {
        $itemModel = model($this->modelPrefix . "ItemModel");

        //$item = $this->itemModel->withDeleted()->find($itemId);
        $history = $this->itemModel->getItemSalesHistory($itemId);

        return $this->render($this->viewPrefix . "_history", [
            "history" => $history,
            "adminLink" => $this->adminLink
        ]);
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $itemId)
    {
        if (!auth()->user()->can("items.delete")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $itemModel = model($this->modelPrefix . "ItemModel");
        /** @var User|null $user */
        $item = $this->itemModel->find($itemId);

        if ($item === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Items.item")])
                );
        }

        if (!$this->itemModel->delete($item->id)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->back()
            ->with(
                "message",
                lang("Bonfire.resourceDeleted", [lang("Items.item")])
            );
    }

    /**
     * Deletes multiple items from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can("items.delete")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $ids = $this->request->getPost("selects");

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourcesNotSelected", [lang("Items.items")])
                );
        }
        $ids = array_keys($ids);

        $itemModel = model($this->modelPrefix . "ItemModel");

        if (!$this->itemModel->delete($ids)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->back()
            ->with(
                "message",
                lang("Bonfire.resourcesDeleted", [lang("Items.items")])
            );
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

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = "-";
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $itemModel = model($this->modelPrefix . "ItemModel");
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $itemModel
                ->asArray()
                ->select("slug")
                ->like("slug", $slug, "after")
                ->where("id !=", $pgId)
                ->findAll();
            $flatList = $this->flattenArray($list, "slug");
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
        $viewMeta = service("viewMeta");
        $viewMeta->addScript([
            "src" =>
                "https://cdn.tiny.cloud/1/" .
                config("Items")->tinymceApiKey .
                "/tinymce/6/tinymce.min.js",
            "referrerpolicy" => "origin"
        ]);
        $script = view("\App\Modules\Items\Views\_tinymce", [
            "locale" => $this->request->getLocale(),
            "url" => $this->adminLink . "validateField/content"
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Validation for any field
     */
    public function saveAjax()
    {
        $itemId = $this->request->getPost("id");
        $code = $this->request->getPost("code");
        $title = $this->request->getPost("title");
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($itemId ?: "new");

        if (!auth()->user()->can("items.edit")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $itemModel = model($this->modelPrefix . "ItemModel");

        $item = $itemId !== null ? $this->itemModel->find($itemId) : new Item();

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
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Items.item")])
                );
        }

        $item->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $item->slug = $this->updateSlug(
            $item->slug,
            $item->title,
            $item->id ?? null
        );
        $item->excerpt =
            mb_substr(strip_tags($item->description), 0, 100) . "...";

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $this->itemModel->validationRules,
                $item->validationRules("meta")
            )
        );

        if (!$validation->run($item->toArray())) {
            foreach ($validation->getErrors() as $message) {
                echo alert("danger", "$message");
            }
            exit();
        }

        /** do the saving */

        if ($item->hasChanged()) {
            if ($itemId > 0) {
                $countCode = $this->itemModel->checkDuplicate(
                    "code",
                    $code,
                    $itemId
                );
            } else {
                $countCode = $this->itemModel->checkDuplicate("code", $code);
            }

            if ($countCode === 0) {
                $this->itemModel->save($item);
                //echo alert('primary', "Count code: $countCode");
            } else {
                echo alert("danger", lang("Items.codeAlreadyExists"));
                exit();
            }
        }

        if (!isset($item->id) || !is_numeric($item->id)) {
            $item->id = $this->itemModel->getInsertID();
        }

        $item->syncMeta($this->request->getPost("meta") ?? []);

        echo alert(
            "primary",
            lang("Bonfire.resourceSaved", [lang("Items.item")])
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
        $itemModel = model($this->modelPrefix . "ItemModel");
        $item = $this->itemModel->withDeleted()->find($itemId);

        if ($item === null) {
            return null;
        }

        $categoryId = (int) ($item->category_id ?? 0);
        if ($categoryId === 0) {
            return null;
        }

        $categoryModel = model(ItemCategoryModel::class);
        $category = $categoryModel->find($categoryId);

        if ($category === null) {
            return null;
        }

        $groupModel = model(SpecificationGroupModel::class);
        $parameterModel = model(SpecificationParameterModel::class);
        $itemSpecModel = model(ItemSpecificationModel::class);

        $groups = $groupModel
            ->where("item_category_id", $categoryId)
            ->orderBy("display_order", "ASC")
            ->orderBy("group_name", "ASC")
            ->findAll();

        $allParameters = $parameterModel
            ->where("item_category_id", $categoryId)
            ->orderBy("display_order", "ASC")
            ->orderBy("parameter_name", "ASC")
            ->findAll();

        $generalParameters = [];
        $parametersByGroup = [];

        foreach ($allParameters as $parameter) {
            $groupId = (int) ($parameter->specification_group_id ?? 0);

            if ($groupId === 0) {
                $generalParameters[] = $parameter;
                continue;
            }

            if (!isset($parametersByGroup[$groupId])) {
                $parametersByGroup[$groupId] = [];
            }

            $parametersByGroup[$groupId][] = $parameter;
        }

        $itemSpecs = $itemSpecModel->where("item_id", $itemId)->findAll();

        $valuesByParameterId = [];
        foreach ($itemSpecs as $spec) {
            $valuesByParameterId[
                (int) $spec->specification_parameter_id
            ] = $spec;
        }

        return [
            "item" => $item,
            "category" => $category,
            "groups" => $groups,
            "generalParameters" => $generalParameters,
            "parametersByGroup" => $parametersByGroup,
            "valuesByParameterId" => $valuesByParameterId
        ];
    }
}
