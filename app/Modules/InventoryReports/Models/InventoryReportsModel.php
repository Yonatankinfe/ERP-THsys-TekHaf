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
        $chartData = [['Date', 'Inventory value']];

        $start = Time::parse($startDate)->setTime(0, 0, 0);
        $end   = Time::parse($endDate)->setTime(23, 59, 59);

        $itemCosts = [];
        $items = $this->itemModel->select('id, weighted_average_cost')->where('type = ', 'stock_item')->findAll();
        foreach ($items as $item) {
            $itemCosts[$item->id] = (float) $item->weighted_average_cost;
        }

        $runningItemQuantities = [];
        foreach ($itemCosts as $itemId => $cost) {
            $runningItemQuantities[$itemId] = 1;
        }

        // CORRECTED: Direct date comparison for YYYY-MM-DD format
        $transactionsUpToStartDate = $this->inventoryTransactionModel
            ->where("transaction_date <", $start->toDateString())
            ->orderBy("transaction_date", 'asc')
            ->orderBy('id', 'asc')
            ->findAll();

        foreach ($transactionsUpToStartDate as $transaction) {

            if (isset($runningItemQuantities[$transaction->item_id])) {
                $runningItemQuantities[$transaction->item_id] += (int) $transaction->quantity;
            } else {
                // If item not in initial list, it's a new item (or historical data issue).
                // For simplicity, we assume all relevant items exist in $itemCosts and are active.
                // In a real system, you might fetch the item or default its quantity.
            }
        }

        $currentInventoryValue = 0;
        foreach ($runningItemQuantities as $itemId => $quantity) {
            if (isset($itemCosts[$itemId]) && $itemCosts[$itemId] > 0) {
                $currentInventoryValue += max(0, $quantity) * $itemCosts[$itemId];
            }
        }
        $chartData[] = [$start->format('Y-m-d'), $currentInventoryValue];

        $currentDate = clone $start;
        // CORRECTED: Direct date comparison for YYYY-MM-DD format
        $allTransactionsInPeriod = $this->inventoryTransactionModel
            ->where("transaction_date >=", $start->toDateString())
            ->where("transaction_date <=", $end->toDateString())
            ->orderBy("transaction_date", 'asc')
            ->orderBy('id', 'asc')
            ->findAll();
        
        $transactionPointer = 0; 

        $currentDate->addDays(1); 
        while ($currentDate->getTimestamp() <= $end->getTimestamp()) {
            $currentDateString = $currentDate->toDateString(); 

            while ($transactionPointer < count($allTransactionsInPeriod)) {
                $transaction = $allTransactionsInPeriod[$transactionPointer];
                // CORRECTED: Direct use of $transaction->transaction_date as it's already YYYY-MM-DD
                $transactionDateString = $transaction->transaction_date; 

                if ($transactionDateString <= $currentDateString) { // Logic: <= current day
                    if (isset($runningItemQuantities[$transaction->item_id])) {
                        $runningItemQuantities[$transaction->item_id] += (int) $transaction->quantity;
                    } else {
                        $runningItemQuantities[$transaction->item_id] = (int) $transaction->quantity;
                    }
                    $transactionPointer++;
                } else {
                    break;
                }
            }

            $currentInventoryValue = 0;
            foreach ($runningItemQuantities as $itemId => $quantity) {
                if (isset($itemCosts[$itemId]) && $itemCosts[$itemId] > 0) {
                    $currentInventoryValue += max(0, $quantity) * $itemCosts[$itemId];
                }
            }

            $chartData[] = [$currentDate->format('Y-m-d'), $currentInventoryValue];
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

        $itemCategoryTypes = $this->itemModel->stockItemCategoryTypes;

        $chartHeaders = ['Date'];
        $categoryKeys = [];
        foreach ($itemCategoryTypes as $key => $label) {
            $chartHeaders[] = $label . ' quantity';
            $categoryKeys[] = $key;
        }
        $chartData = [$chartHeaders];

        $initialItemQuantities = [];
        $itemCategoryTypesMap = [];
        $items = $this->itemModel->select('id, opening_balance, category_type')->where('type = ', 'stock_item')->findAll();
        foreach ($items as $item) {
            $initialItemQuantities[$item->id] = (int) $item->opening_balance;
            $itemCategoryTypesMap[$item->id] = $item->category_type;
        }

        // CORRECTED: Direct date comparison for YYYY-MM-DD format
        $transactionsUpToStartDate = $this->inventoryTransactionModel
            ->where("transaction_date <", $start->toDateString())
            ->orderBy("transaction_date", 'asc')
            ->orderBy('id', 'asc')
            ->findAll();

        $runningQuantitiesByItem = $initialItemQuantities;
        foreach ($transactionsUpToStartDate as $transaction) {
            if (isset($runningQuantitiesByItem[$transaction->item_id])) {
                $runningQuantitiesByItem[$transaction->item_id] += (int) $transaction->quantity;
            } else {
                $runningQuantitiesByItem[$transaction->item_id] = (int) $transaction->quantity;
                if (!isset($itemCategoryTypesMap[$transaction->item_id])) {
                    $item = $this->itemModel->select('category_type')->find($transaction->item_id);
                    if ($item) {
                        $itemCategoryTypesMap[$transaction->item_id] = $item->category_type;
                    }
                }
            }
        }
        
        // CORRECTED: Direct date comparison for YYYY-MM-DD format
        $allTransactionsInPeriod = $this->inventoryTransactionModel
            ->where("transaction_date >=", $start->toDateString())
            ->where("transaction_date <=", $end->toDateString())
            ->orderBy("transaction_date", 'asc')
            ->orderBy('id', 'asc')
            ->findAll();
        
        $transactionPointer = 0;

        $currentDate = clone $start;
        while ($currentDate->getTimestamp() <= $end->getTimestamp()) {
            $currentDateString = $currentDate->toDateString();

            while ($transactionPointer < count($allTransactionsInPeriod)) {
                $transaction = $allTransactionsInPeriod[$transactionPointer];
                // CORRECTED: Direct use of $transaction->transaction_date as it's already YYYY-MM-DD
                $transactionDateString = $transaction->transaction_date;

                if ($transactionDateString <= $currentDateString) {
                    if (isset($runningQuantitiesByItem[$transaction->item_id])) {
                        $runningQuantitiesByItem[$transaction->item_id] += (int) $transaction->quantity;
                    } else {
                        $runningQuantitiesByItem[$transaction->item_id] = (int) $transaction->quantity;
                        if (!isset($itemCategoryTypesMap[$transaction->item_id])) {
                            $item = $this->itemModel->select('category_type')->find($transaction->item_id);
                            if ($item) {
                                $itemCategoryTypesMap[$transaction->item_id] = $item->category_type;
                            }
                        }
                    }
                    $transactionPointer++;
                } else {
                    break;
                }
            }

            $dailyCategoryQuantities = array_fill_keys($categoryKeys, 0);

            foreach ($runningQuantitiesByItem as $itemId => $quantity) {
                if (isset($itemCategoryTypesMap[$itemId])) {
                    $categoryTypeKey = $itemCategoryTypesMap[$itemId];
                    if (array_key_exists($categoryTypeKey, $dailyCategoryQuantities)) {
                        $dailyCategoryQuantities[$categoryTypeKey] += max(0, $quantity);
                    }
                }
            }

            $row = [$currentDate->format('Y-m-d')];
            foreach ($categoryKeys as $key) {
                $row[] = $dailyCategoryQuantities[$key];
            }
            $chartData[] = $row;

            $currentDate = $currentDate->addDays(1);
        }

        return $chartData;
    }

    /**
     * Fetches current stock quantity for each category for a Column Chart.
     *
     * @return array Google Chart compatible data array (e.g., [['Category', 'Quantity'], ['Tractors', 15], ...])
     */
    public function getCurrentStockQuantityByCategory(): array
    {
        // Get the hardcoded category types from the ItemModel instance
        $itemCategoryTypes = $this->itemModel->stockItemCategoryTypes;

        // Start with the chart headers
        $chartData = [['Category', 'Quantity']];

        // Perform a database query to sum current_quantity by category_type
        // Assuming 'category_type' column stores the string key (e.g., 'tractors', 'spareparts')
        $results = $this->itemModel
                        ->select('category_type, SUM(current_quantity) as total_quantity')
                        ->groupBy('category_type')
                        ->orderBy('category_type', 'asc') // Order for consistent chart display
                        ->findAll();

        // Create a map from category_type key to its total quantity
        $categoryQuantities = [];
        foreach ($results as $row) {
            // Ensure $row is treated as an array if InventoryModel returns arrays, or object if it returns objects
            $categoryKey = is_array($row) ? $row['category_type'] : $row->category_type;
            $totalQuantity = is_array($row) ? (int)$row['total_quantity'] : (int)$row->total_quantity;
            $categoryQuantities[$categoryKey] = max(0, $totalQuantity); // Ensure non-negative
        }

        // Now, populate the chart data using your defined order from $itemCategoryTypes
        foreach ($itemCategoryTypes as $key => $label) {
            $quantity = $categoryQuantities[$key] ?? 0; // Use 0 if no items for this category
            $chartData[] = [$label, $quantity];
        }

        return $chartData;
    }  

    /**
     * Fetches the top 10 most sold/quantity out items within a date range for a Material Bar Chart.
     * Considers transactions with negative quantity as "quantity out".
     *
     * @param string $startDate 'YYYY-MM-DD'
     * @param string $endDate   'YYYY-MM-DD'
     * @return array Google Chart compatible data array
     */
    public function getTop10ItemsByQuantityOut(string $startDate, string $endDate): array
    {
        $chartData = [['Item name', 'Quantity out']];

        $results = $this->inventoryTransactionModel
                        ->select('items.title AS item_name, SUM(ABS(inventory_transactions.quantity)) AS total_quantity_out')
                        ->join('items', 'items.id = inventory_transactions.item_id')
                        ->where('items.type = ', 'stock_item')
                        ->where("inventory_transactions.transaction_date >=", $startDate)
                        ->where("inventory_transactions.transaction_date <=", $endDate)
                        ->where('inventory_transactions.quantity <', 0) // Only count outflows (negative quantities)
                        ->groupBy('items.id, items.title') // Group by item ID and title
                        ->orderBy('total_quantity_out', 'DESC')
                        ->limit(10)
                        ->findAll();

        foreach ($results as $row) {
            // Ensure $row is treated as an array or object based on your model's returnType
            $itemName = is_array($row) ? $row['item_name'] : $row->item_name;
            $itemName = mb_strtoupper(mb_strtolower($itemName));
            $quantityOut = is_array($row) ? (int)$row['total_quantity_out'] : (int)$row->total_quantity_out;
            $chartData[] = [$itemName, $quantityOut];
        }

        return $chartData;
    }      



    /**
     * Fetches the count of low stock items for each category for a Column Chart.
     * An item is considered low stock if current_quantity is less than minimum_stock.
     *
     * @return array Google Chart compatible data array (e.g., [['Category', 'Low stock count'], ['Tractors', 2], ...])
     */
    public function getLowStockItemsByCategory(): array
    {
        // Get the hardcoded category types from the ItemModel instance
        $itemCategoryTypes = $this->itemModel->stockItemCategoryTypes;

        // Start with the chart headers
        $chartData = [['Category', 'Low stock count']];

        // Perform a database query to count items where current_quantity < minimum_stock
        $results = $this->itemModel
                        ->select('category_type, COUNT(id) as low_stock_count')
                        ->where('current_quantity < minimum_stock')
                        ->where('minimum_stock >', 0) // Only consider items with a defined minimum stock
                        ->groupBy('category_type')
                        ->orderBy('category_type', 'asc')
                        ->findAll();

        // Create a map from category_type key to its low stock count
        $lowStockCounts = [];
        foreach ($results as $row) {
            $categoryKey = is_array($row) ? $row['category_type'] : $row->category_type;
            $count = is_array($row) ? (int)$row['low_stock_count'] : (int)$row->low_stock_count;
            $lowStockCounts[$categoryKey] = $count;
        }

        // Now, populate the chart data using your defined order from $stockItemCategoryTypes
        foreach ($itemCategoryTypes as $key => $label) {
            $count = $lowStockCounts[$key] ?? 0; // Use 0 if no low stock items for this category
            $chartData[] = [$label, $count];
        }

        return $chartData;
    }    


    /**
     * Calculates the current inventory value distribution by category for a Pie Chart.
     * Value is based on current_quantity * weighted_average_cost.
     *
     * @return array Google Chart compatible data array (e.g., [['Category', 'Total Value'], ['Tractors', 150000], ...])
     */
    public function getInventoryValueDistributionByCategory(): array
    {
        // Get the hardcoded category types from the ItemModel instance
        $itemCategoryTypes = $this->itemModel->stockItemCategoryTypes;

        // Start with the chart headers
        $chartData = [['Category', 'Total Value']];

        // Perform a database query to sum (current_quantity * weighted_average_cost) by category_type
        $results = $this->itemModel
                        ->select('category_type, SUM(current_quantity * weighted_average_cost) as total_current_value')
                        ->groupBy('category_type')
                        ->orderBy('category_type', 'asc') // Order for consistent display
                        ->findAll();

        // Create a map from category_type key to its total value
        $categoryValues = [];
        foreach ($results as $row) {
            $categoryKey = is_array($row) ? $row['category_type'] : $row->category_type;
            $totalValue = is_array($row) ? (float)$row['total_current_value'] : (float)$row->total_current_value;
            $categoryValues[$categoryKey] = $totalValue;
        }

        // Now, populate the chart data using your defined order from $itemCategoryTypes
        foreach ($itemCategoryTypes as $key => $label) {
            $value = $categoryValues[$key] ?? 0.00; // Use 0 if no value for this category
            $chartData[] = [$label, $value];
        }

        return $chartData;
    }    


    /**
     * Calculates the distribution of transaction counts by category within a date range for a Pie Chart.
     *
     * @param string $startDate 'YYYY-MM-DD'
     * @param string $endDate   'YYYY-MM-DD'
     * @return array Google Chart compatible data array (e.g., [['Category', 'Transaction Count'], ['Tractors', 120], ...])
     */
    public function getTransactionCountDistributionByCategory(string $startDate, string $endDate): array
    {
        // Get the hardcoded category types from the ItemModel instance to ensure all categories are listed
        $itemCategoryTypes = $this->itemModel->stockItemCategoryTypes;

        // Start with the chart headers
        $chartData = [['Category', 'Transaction count']];

        // Perform a database query to count transactions by category_type
        $results = $this->inventoryTransactionModel
                        ->select('items.category_type, COUNT(inventory_transactions.id) as transaction_count')
                        ->join('items', 'items.id = inventory_transactions.item_id')
                        ->where("inventory_transactions.transaction_date >=", $startDate)
                        ->where("inventory_transactions.transaction_date <=", $endDate)
                        ->groupBy('items.category_type')
                        ->orderBy('items.category_type', 'asc')
                        ->findAll();

        // Create a map from category_type key to its transaction count
        $transactionCounts = [];
        foreach ($results as $row) {
            $categoryKey = is_array($row) ? $row['category_type'] : $row->category_type;
            $count = is_array($row) ? (int)$row['transaction_count'] : (int)$row->transaction_count;
            $transactionCounts[$categoryKey] = $count;
        }

        // Now, populate the chart data using your defined order from $itemCategoryTypes
        // This ensures all categories are present, even if their count is 0
        foreach ($itemCategoryTypes as $key => $label) {
            $count = $transactionCounts[$key] ?? 0; // Use 0 if no transactions for this category
            $chartData[] = [$label, $count];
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
                    ->select('items.code, items.title, items.category_type AS category, brands.name AS brand_name, items.current_quantity,items.selling_price, items.price, items.weighted_average_cost, (items.current_quantity * items.weighted_average_cost) AS total_value, items.location, items.minimum_stock, items.reorder_quantity, items.created_at AS last_incoming_date')
                    ->where("items.type = ", 'stock_item')
                    ->join('brands', 'brands.id = items.brand_id', 'left')
                    ->findAll();
    }    




    /**
     * Calculates the total monetary value of all issued inventory within a date range.
     * Assumes you have a `inventory_transactions` table and an `items` table.
     * `transaction_type` should be 'sale',.
     *
     * @param string $startDate
     * @param string $endDate
     * @return float The total value.
     */
    public function getTotalIssuedValue(string $startDate, string $endDate): float
    {
        $builder = $this->db->table('inventory_transactions as transactions');

        $builder->select('SUM(transactions.quantity * items.weighted_average_cost) as total_issued_value', false);        
        $builder->join('items', 'items.id = transactions.item_id');       
        $builder->where("items.type = ", 'stock_item');
        $builder->where('transactions.transaction_date >=', $startDate);
        $builder->where('transactions.transaction_date <=', $endDate);    
        $builder->where('transactions.transaction_type', 'sale');
        
        $query = $builder->get();
        $result = $query->getRow();
        
        return $result->total_issued_value ?? 0.00;
    }   

}