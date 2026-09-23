<?php

namespace App\Modules\Items\Repositories;

use App\Modules\Items\Models\ItemCategoryModel;

class ItemCategoryRepository
{
    protected $itemCategoryModel;

    public function __construct()
    {
        $this->itemCategoryModel = new ItemCategoryModel();
    }


    /**
     * Get active category IDs
     * 
     * @return array
     */
    public function getActiveCategoryIds(): array
    {
        return $this->itemCategoryModel
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->findColumn('id') ?? [];
    }    

    /**
     * Get all active categories with their items count
     * 
     * @return array
     */
    public function getActiveCategoriesWithStats(): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('item_categories');

        $results = $builder
            ->select('
                item_categories.id,
                item_categories.name,
                item_categories.category_type,
                item_categories.description,
                item_categories.is_active,
                COUNT(items.id) as items_count
            ')
            ->join('items', 'items.category_id = item_categories.id', 'left')
            ->where('item_categories.is_active', 1)
            ->where('item_categories.deleted_at', null)
            ->groupBy('item_categories.id')
            ->orderBy('item_categories.name', 'ASC')
            ->get()
            ->getResultArray();

        return $results;
    }
    /**
     * Get category tree with parent-child relationships
     * 
     * @return array
     */
    public function getCategoryTree(): array
    {
        $categories = $this->itemCategoryModel
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('parent_id', 'ASC')
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->buildCategoryTree($categories);
    }

    /**
     * Build category tree
     * 
     * @param array $categories
     * @param int|null $parentId
     * @return array
     */
    protected function buildCategoryTree(array $categories, $parentId = null): array
    {
        $branch = [];

        foreach ($categories as $category) {
            if ($category->parent_id === $parentId) {
                $children = $this->buildCategoryTree($categories, $category->id);
                
                $branch[] = [
                    'category' => $category,
                    'children' => $children
                ];
            }
        }

        return $branch;
    }

    /**
     * Get category by name with validation
     * 
     * @param string $categoryName
     * @return array|null
     */
    public function getCategoryByName(string $categoryName): ?array
    {
        $category = $this->itemCategoryModel
            ->where('name', $categoryName)
            ->where('is_active', 1)
            ->first();

        return $category ? $category->toArray() : null;
    }

    /**
     * Check if category exists and is active
     * 
     * @param string $categoryName
     * @return bool
     */
    public function isActiveCategory(string $categoryName): bool
    {
        return $this->itemCategoryModel
            ->where('name', $categoryName)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->countAllResults() > 0;
    }

    /**
     * Get category by ID with validation
     * 
     * @param int $categoryId
     * @return array|null
     */
    public function getCategoryById(int $categoryId): ?array
    {
        $category = $this->itemCategoryModel
            ->where('id', $categoryId)
            ->where('is_active', 1)
            ->first();

        return $category ? $category->toArray() : null;
    }


}