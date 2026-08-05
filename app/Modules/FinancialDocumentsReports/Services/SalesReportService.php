<?php

namespace App\Modules\FinancialDocumentsReports\Services;

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Items\Models\ItemCategoryModel;

class SalesReportService
{
    protected $financialDocumentModel;
    protected $itemCategoryModel;

    public function __construct()
    {
        $this->financialDocumentModel = new FinancialDocumentModel();
        $this->itemCategoryModel = new ItemCategoryModel();
    }

    /**
     * Get active category IDs
     * 
     * @return array
     */
    public function getActiveCategoryIds(): array
    {
        $categories = $this->itemCategoryModel
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->findAll();

        return array_column($categories, 'id');
    }

    /**
     * Get active categories with full details
     * 
     * @return array
     */
    public function getActiveCategories(): array
    {
        return $this->itemCategoryModel
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Get top performing products by category using category IDs
     * 
     * @param array $documentTypes
     * @param array $categoryIds
     * @param string|null $startDate
     * @param string|null $endDate
     * @param int $limitItemsPerCategory
     * @return array
     */
    public function getTopPerformingProductsByCategory(
        array $documentTypes,
        array $categoryIds = null,
        $startDate = null,
        $endDate = null,
        $limitItemsPerCategory = 10
    ): array {
        // If no category IDs provided, get all active category IDs
        if (empty($categoryIds)) {
            $categoryIds = $this->getActiveCategoryIds();
        }
        
        if (empty($categoryIds)) {
            return [];
        }

        return $this->financialDocumentModel->getTopPerformingProductsByCategory(
            $documentTypes,
            $categoryIds,
            $startDate,
            $endDate,
            $limitItemsPerCategory
        );
    }

    /**
     * Get detailed top performing products by category with full category data
     * 
     * @param array $documentTypes
     * @param string|null $startDate
     * @param string|null $endDate
     * @param int $limitItemsPerCategory
     * @return array
     */
    public function getDetailedTopPerformingProductsByCategory(
        array $documentTypes,
        $startDate = null,
        $endDate = null,
        $limitItemsPerCategory = 10
    ): array {
        $categoryIds = $this->getActiveCategoryIds();
        
        if (empty($categoryIds)) {
            return [];
        }

        $results = $this->financialDocumentModel->getTopPerformingProductsByCategory(
            $documentTypes,
            $categoryIds,
            $startDate,
            $endDate,
            $limitItemsPerCategory
        );

        return $results;
    }

    /**
     * Get category summary statistics
     * 
     * @param array $documentTypes
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getCategorySummaryStatistics(
        array $documentTypes,
        $startDate = null,
        $endDate = null
    ): array {
        $categoryIds = $this->getActiveCategoryIds();
        $statistics = [];

        foreach ($categoryIds as $categoryId) {
            $categoryData = $this->financialDocumentModel->getTopPerformingProductsByCategory(
                $documentTypes,
                [$categoryId],
                $startDate,
                $endDate,
                PHP_INT_MAX
            );

            // Get category details
            $category = $this->itemCategoryModel->find($categoryId);
            
            $items = $categoryData[$category->name] ?? [];
            
            $statistics[] = [
                'category_id' => $categoryId,
                'category_name' => $category->name ?? 'Unknown',
                'category_type' => $category->category_type ?? '',
                'total_items_sold' => count($items),
                'total_quantity' => array_sum(array_column($items, 'total_quantity')),
                'total_revenue' => array_sum(array_column($items, 'revenue_potential')),
                'average_price' => count($items) > 0 
                    ? array_sum(array_column($items, 'avg_selling_price')) / count($items)
                    : 0,
                'top_performing_item' => !empty($items) 
                    ? $items[0]['title'] ?? 'N/A'
                    : 'N/A'
            ];
        }

        return $statistics;
    }
}