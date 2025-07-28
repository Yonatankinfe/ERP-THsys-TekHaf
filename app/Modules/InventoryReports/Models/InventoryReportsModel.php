<?php

namespace App\Modules\InventoryReports\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\InventoryTransactions\Models\InventoryTransactionsModel;

class InventoryReportsModel extends Model
{
    
    protected $itemModel;
    protected $inventoryTransactionModel;

    public function __construct()
    {
        parent::__construct();
        $this->itemModel = new ItemModel();
        $this->inventoryTransactionModel = new InventoryTransactionsModel();
    }

    /**
     * Fetches data for the Inventory Value Trend Over Time chart.
     *
     * @param string $startDate 'YYYY-MM-DD'
     * @param string $endDate   'YYYY-MM-DD'
     * @return array Google Chart compatible data array
     */
    /**
     * Fetches data for the Inventory Value Trend Over Time chart.
     *
     * @param string $startDate 'YYYY-MM-DD'
     * @param string $endDate   'YYYY-MM-DD'
     * @return array Google Chart compatible data array
     */
    public function getInventoryValueTrend(string $startDate, string $endDate): array
    {
        // Initialize chart data with headers
        $chartData = [['Date', 'Inventory value']];

        // Convert string dates to Time objects for manipulation
        $start = Time::parse($startDate)->setTime(0, 0, 0);
        $end   = Time::parse($endDate)->setTime(23, 59, 59);

        // --- Step 1: Calculate initial inventory quantities at the very start of your data or earliest relevant date ---
        $initialItemQuantities = [];
        $items = $this->itemModel->select('id, opening_balance, price')->findAll();
        foreach ($items as $item) {
            $initialItemQuantities[$item->id] = (int) $item->opening_balance; // Ensure integer
        }

        // Apply all transactions *before* the actual $start date to get the true starting quantities
        $transactionsBeforeStartDate = $this->inventoryTransactionModel
            ->where("STR_TO_DATE(transaction_date, '%m-%d-%y') <=", $start->toDateString())
            ->orderBy("STR_TO_DATE(transaction_date, '%m-%d-%y')", 'asc', false) // <--- FIX HERE
            ->orderBy('id', 'asc')
            ->findAll();

        foreach ($transactionsBeforeStartDate as $transaction) {
            if (isset($initialItemQuantities[$transaction->item_id])) {
                $initialItemQuantities[$transaction->item_id] += (int) $transaction->quantity;
            } else {
                $initialItemQuantities[$transaction->item_id] = (int) $transaction->quantity;
            }
        }
        
        // --- Step 2: Simulate inventory day-by-day and calculate value ---
        $currentDate = clone $start;
        $runningItemQuantities = $initialItemQuantities; 
        
        // Fetch all relevant transactions once for the entire period to optimize
        $allTransactionsInPeriod = $this->inventoryTransactionModel
            ->where("STR_TO_DATE(transaction_date, '%m-%d-%y') >=", $start->toDateString())
            ->where("STR_TO_DATE(transaction_date, '%m-%d-%y') <=", $end->toDateString())
            ->orderBy("STR_TO_DATE(transaction_date, '%m-%d-%y')", 'asc', false) // <--- FIX HERE
            ->orderBy('id', 'asc')
            ->findAll();
        
        $transactionPointer = 0; 

        while ($currentDate->getTimestamp() <= $end->getTimestamp()) {
            $currentDateString = $currentDate->toDateString(); 

            // Apply transactions for the current day
            while ($transactionPointer < count($allTransactionsInPeriod)) {
                $transaction = $allTransactionsInPeriod[$transactionPointer];
                $transactionDate = Time::createFromFormat('m-d-y', $transaction->transaction_date)->toDateString();

                if ($transactionDate == $currentDateString) {
                    if (isset($runningItemQuantities[$transaction->item_id])) {
                        $runningItemQuantities[$transaction->item_id] += (int) $transaction->quantity;
                    } else {
                        $runningItemQuantities[$transaction->item_id] = (int) $transaction->quantity;
                    }
                    $transactionPointer++;
                } else if ($transactionDate < $currentDateString) {
                    $transactionPointer++; 
                } else {
                    break;
                }
            }

            // Calculate current inventory value based on running quantities
            $dailyInventoryValue = 0;
            foreach ($runningItemQuantities as $itemId => $quantity) {
                $item = $this->itemModel->select('price')->find($itemId);
                if ($item) {
                    $dailyInventoryValue += max(0, $quantity) * $item->price;
                }
            }

            // Add to chart data (format date for Google Charts: YYYY-MM-DD string or JS Date object)
            $chartData[] = [$currentDate->format('Y-m-d'), $dailyInventoryValue];

            // Move to the next day
            $currentDate = $currentDate->addDays(1);
        }

        return $chartData;
    }


    /**
     * Fetches data for the Stock Quantity Trend by Category Line Chart.
     * Simulates daily stock quantity for each relevant category using hardcoded types.
     *
     * @param string $startDate 'YYYY-MM-DD'
     * @param string $endDate   'YYYY-MM-DD'
     * @return array Google Chart compatible data array
     */
    public function getStockQuantityTrendByCategory(string $startDate, string $endDate): array
    {
        $start = Time::parse($startDate)->setTime(0, 0, 0);
        $end   = Time::parse($endDate)->setTime(23, 59, 59);

        // Get the hardcoded category types from the ItemModel instance
        // Assuming ItemModel has a method like getCategoryTypes() or the property is public
        // If it's protected, you might need a public getter method in ItemModel:
        // public function getCategoryTypes() { return $this->itemCategoryTypes; }
        $itemCategoryTypes = $this->itemModel->itemCategoryTypes; // Accessing the public property directly

        // Prepare chart headers: ['Date', 'Category A', 'Category B', ...]
        $chartHeaders = ['Date'];
        $categoryKeys = []; // To maintain order and map for the chart
        foreach ($itemCategoryTypes as $key => $label) {
            $chartHeaders[] = $label . ' Quantity';
            $categoryKeys[] = $key; // Store the key for mapping
        }
        $chartData = [$chartHeaders];

        // Fetch all items with their initial quantities (opening_balance) and category_type (the string key).
        $initialItemQuantities = []; // [item_id => quantity]
        $itemCategoryTypesMap = [];  // [item_id => category_type_key_string]
        $items = $this->itemModel->select('id, opening_balance, category_type')->findAll(); // Assuming 'category_type' column stores the string key
        foreach ($items as $item) {
            $initialItemQuantities[$item->id] = (int) $item->opening_balance;
            $itemCategoryTypesMap[$item->id] = $item->category_type; // Store the string key
        }

        // Apply all transactions BEFORE the start date to get the true initial quantities for the period
        $transactionsUpToStartDate = $this->inventoryTransactionModel
            ->where("STR_TO_DATE(transaction_date, '%m-%d-%y') <", $start->toDateString())
            ->orderBy("STR_TO_DATE(transaction_date, '%m-%d-%y')", 'asc', false)
            ->orderBy('id', 'asc')
            ->findAll();

        $runningQuantitiesByItem = $initialItemQuantities;
        foreach ($transactionsUpToStartDate as $transaction) {
            if (isset($runningQuantitiesByItem[$transaction->item_id])) {
                $runningQuantitiesByItem[$transaction->item_id] += (int) $transaction->quantity;
            } else {
                // If item not in initial list, add it and attempt to get its category type.
                $runningQuantitiesByItem[$transaction->item_id] = (int) $transaction->quantity;
                if (!isset($itemCategoryTypesMap[$transaction->item_id])) {
                    $item = $this->itemModel->select('category_type')->find($transaction->item_id); // Fetch category_type
                    if ($item) {
                        $itemCategoryTypesMap[$transaction->item_id] = $item->category_type;
                    }
                }
            }
        }
        
        // Fetch all transactions within the reporting period for optimization
        $allTransactionsInPeriod = $this->inventoryTransactionModel
            ->where("STR_TO_DATE(transaction_date, '%m-%d-%y') >= ", $start->toDateString())
            ->where("STR_TO_DATE(transaction_date, '%m-%d-%y') <= ", $end->toDateString())
            ->orderBy("STR_TO_DATE(transaction_date, '%m-%d-%y')", 'asc', false)
            ->orderBy('id', 'asc')
            ->findAll();
        
        $transactionPointer = 0;

        // Loop through each day in the period
        $currentDate = clone $start;
        while ($currentDate->getTimestamp() <= $end->getTimestamp()) {
            $currentDateString = $currentDate->toDateString();

            // Apply transactions for the current day
            while ($transactionPointer < count($allTransactionsInPeriod)) {
                $transaction = $allTransactionsInPeriod[$transactionPointer];
                $transactionDate = Time::createFromFormat('m-d-y', $transaction->transaction_date)->toDateString();

                if ($transactionDate == $currentDateString) {
                    if (isset($runningQuantitiesByItem[$transaction->item_id])) {
                        $runningQuantitiesByItem[$transaction->item_id] += (int) $transaction->quantity;
                    } else {
                        // New item appearing in transactions during the period
                        $runningQuantitiesByItem[$transaction->item_id] = (int) $transaction->quantity;
                        if (!isset($itemCategoryTypesMap[$transaction->item_id])) {
                            $item = $this->itemModel->select('category_type')->find($transaction->item_id);
                            if ($item) {
                                $itemCategoryTypesMap[$transaction->item_id] = $item->category_type;
                            }
                        }
                    }
                    $transactionPointer++;
                } else if ($transactionDate < $currentDateString) {
                    $transactionPointer++;
                }
                else {
                    break;
                }
            }

            // Calculate current total quantity for each category
            // Initialize daily quantities for all categories to 0
            $dailyCategoryQuantities = array_fill_keys($categoryKeys, 0);

            foreach ($runningQuantitiesByItem as $itemId => $quantity) {
                if (isset($itemCategoryTypesMap[$itemId])) {
                    $categoryTypeKey = $itemCategoryTypesMap[$itemId];
                    if (array_key_exists($categoryTypeKey, $dailyCategoryQuantities)) { // Ensure category key exists in our defined types
                        $dailyCategoryQuantities[$categoryTypeKey] += max(0, $quantity);
                    }
                }
            }

            // Prepare row for chart data, ensuring columns match header order
            $row = [$currentDate->format('Y-m-d')];
            foreach ($categoryKeys as $key) {
                $row[] = $dailyCategoryQuantities[$key];
            }
            $chartData[] = $row;

            // Move to the next day
            $currentDate = $currentDate->addDays(1);
        }

        return $chartData;
    }



    /**
     * Example method for getting current stock levels for a table report.
     * @return array
     */
    public function getCurrentStockDetailList(): array
    {
        return $this->itemModel
                    ->select('items.code, items.title, items.category_type AS category, brands.name AS brand_name, items.current_quantity, items.price, (items.current_quantity * items.weighted_average_cost) AS total_value, items.location, items.minimum_stock, items.reorder_quantity, items.created_at AS last_incoming_date')
                    ->join('brands', 'brands.id = items.brand_id', 'left')
                    ->findAll();
    }


    // You would add more methods for other reports here:
    // public function getLowStockItems(string $category = null): array { ... }
    // public function getSlowMovingItems(string $days = '90'): array { ... }
    // public function getInventoryValueDistributionByCategory(): array { ... }
    // ... etc.
}