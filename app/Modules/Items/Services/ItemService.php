<?php

namespace App\Modules\Items\Services;

use App\Modules\Items\Models\ItemModel;
use App\Modules\Items\Models\ItemCategoryModel;
use App\Modules\Items\Models\ItemSpecificationModel;
use App\Modules\Items\Models\SpecificationGroupModel;
use App\Modules\Items\Models\SpecificationParameterModel;
use App\Modules\Items\Constants\ItemStatus;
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
     * Get all items with optional filtering
     */
    public function getItems(array $filters = []): array
    {
        $builder = $this->itemModel;

        if (!empty($filters["category_type"])) {
            $builder = $builder->where(
                "category_type",
                $filters["category_type"]
            );
        }

        if (!empty($filters["type"])) {
            $builder = $builder->where("type", $filters["type"]);
        }

        // Handle stock status filter
        if (!empty($filters["stock_status"])) {
            switch ($filters["stock_status"]) {
                case "in_stock":
                    $builder = $builder->where("current_quantity >", 10);
                    break;
                case "low_stock":
                    $builder = $builder
                        ->where("current_quantity <=", 10)
                        ->where("current_quantity >", 0);
                    break;
                case "out_of_stock":
                    $builder = $builder->where("current_quantity", 0);
                    break;
            }
        }

        if (!empty($filters["search"])) {
            $search = $filters["search"];
            $builder = $builder
                ->groupStart()
                ->like("code", $search)
                ->orLike("title", $search)
                ->orLike("description", $search)
                ->groupEnd();
        }

        return $builder->orderBy("code", "ASC")->findAll();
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
            if (empty($value)) {
                continue;
            }

            $this->itemSpecModel->insert([
                "item_id" => $itemId,
                "specification_parameter_id" => $paramId,
                "specification_value" => $value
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
            ->findAll();

        $parameters = $this->parameterModel
            ->where("item_category_id", $categoryId)
            ->orderBy("display_order", "ASC")
            ->findAll();

        return [
            "category" => $category,
            "groups" => $groups,
            "parameters" => $parameters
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
            ->findAll();
    }

    /**
     * Batch insert items (for import)
     */
    public function insertBatch(array $data): array
    {
        if (empty($data)) {
            return ["success" => false, "message" => "No data to insert"];
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Process in smaller chunks for better reliability
            $chunkSize = 25;
            $chunks = array_chunk($data, $chunkSize);
            $inserted = 0;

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
                    if (!empty($cleanedRow)) {
                        $cleanedChunk[] = $cleanedRow;
                    }
                }

                if (!empty($cleanedChunk)) {
                    if (!$this->itemModel->insertBatch($cleanedChunk)) {
                        throw new Exception("Failed to insert batch");
                    }
                    $inserted += count($cleanedChunk);
                }
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return [
                    "success" => false,
                    "message" => "Database transaction failed"
                ];
            }

            $db->transComplete();

            return ["success" => true, "inserted" => $inserted];
        } catch (\Exception $e) {
            $db->transRollback();
            log_message("error", "Batch insert failed: " . $e->getMessage());
            return ["success" => false, "message" => $e->getMessage()];
        }
    }

    /**
     * Generate unique hash ID
     */
    public function generateHashId(): string
    {
        return $this->itemModel->generateUniqueHashId();
    }
}
