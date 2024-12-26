<?php 
namespace App\Modules\InventoryTransactions\Controllers;

use App\Modules\InventoryTransactions\Models\InventoryTransactionsModel;
use App\Modules\Items\Models\ItemModel;


use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;




class InventoryTransactionsController extends Controller
{
    protected $inventoryTransactionsModel;
    protected $itemsModel;

    public function __construct()
    {
        $this->inventoryTransactionsModel = new InventoryTransactionsModel();
        $this->itemsModel = new ItemModel();
    }

    // Handle Stock Addition (e.g., Purchase)
    public function addStock($itemId, $quantity, $reference, $remarks)
    {
        $db = \Config\Database::connect();
        $db->transStart(); // Start Transaction

        // Record the purchase/stock addition
        $this->inventoryTransactionsModel->save([
            'item_id' => $itemId,
            'transaction_type' => 'purchase', 
            'quantity' => $quantity,
            'reference' => $reference,
            'remarks' => $remarks
        ]);

        // Update the item's stock if necessary (if you want to update the current quantity directly)
        $currentStock = $this->inventoryTransactionsModel->getCurrentStock($itemId);
        $this->itemsModel->update($itemId, [
            'current_quantity' => $currentStock
        ]);

        $db->transComplete(); // Complete Transaction

        if ($db->transStatus() === false) {
            // Transaction failed
            return redirect()->back()->with('error', 'Error adding stock');
        }

        return redirect()->to('/inventory/view/'.$itemId)->with('success', 'Stock added successfully');
    }

    // Handle Stock Deduction (e.g., Sale)
    public function deductStock($itemId, $quantity, $reference, $remarks)
    {
        $db = \Config\Database::connect();
        $db->transStart(); // Start Transaction

        // Record the sale/stock deduction
        $this->inventoryTransactionsModel->save([
            'item_id' => $itemId,
            'transaction_type' => 'sale',
            'quantity' => -$quantity, // Deduct quantity
            'reference' => $reference,
            'remarks' => $remarks
        ]);

        // Update the item's stock if necessary
        $currentStock = $this->inventoryTransactionsModel->getCurrentStock($itemId);
        $this->itemsModel->update($itemId, [
            'current_quantity' => $currentStock
        ]);

        $db->transComplete(); // Complete Transaction

        if ($db->transStatus() === false) {
            // Transaction failed
            return redirect()->back()->with('error', 'Error deducting stock');
        }

        return redirect()->to('/inventory/view/'.$itemId)->with('success', 'Stock deducted successfully');
    }

    // Handle Adjustments
    public function adjustStock($itemId, $quantity, $reference, $remarks)
    {
        $db = \Config\Database::connect();
        $db->transStart(); // Start Transaction

        // Record the adjustment
        $this->inventoryTransactionsModel->save([
            'item_id' => $itemId,
            'transaction_type' => 'adjustment',
            'quantity' => $quantity, // Adjust quantity (positive or negative)
            'reference' => $reference,
            'remarks' => $remarks
        ]);

        // Update the item's stock if necessary
        $currentStock = $this->inventoryTransactionsModel->getCurrentStock($itemId);
        $this->itemsModel->update($itemId, [
            'current_quantity' => $currentStock
        ]);

        $db->transComplete(); // Complete Transaction

        if ($db->transStatus() === false) {
            // Transaction failed
            return redirect()->back()->with('error', 'Error adjusting stock');
        }

        return redirect()->to('/inventory/view/'.$itemId)->with('success', 'Stock adjusted successfully');
    }
}
