<?php
// app/Controllers/Purchasing/ItemConversionController.php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;



use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;


use App\Modules\Purchasing\Models\PurchaseRequisitionItemModel;
use App\Modules\Items\Models\ItemModel;

class ItemConversionController extends AdminController
{
    protected $prItemsModel;
    protected $itemsMasterModel;
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';

    public function __construct()
    {
        $this->prItemsModel = new PurchaseRequisitionItemModel();
        $this->itemsMasterModel = new ItemModel();
    }

    /**
     * Show conversion modal for a PR item
     * GET /item-conversion/show-modal/{pr_item_id}
     */
    public function showModal(int $prItemId)
    {
        // Get PR item details
        $prItem = $this->prItemsModel->find($prItemId);

        if (!$prItem) {
            return $this->response->setStatusCode(404)->setBody('Item not found');
        }

        // Find similar items in master
        $similarItems = $this->itemsMasterModel->findSimilarItems(
            $prItem->description, 
            60 // 60% similarity threshold
        );


        $view = $this->viewPrefix . 'purchase_requisitions/modals/item_conversion_modal';

        $data = [
            'pr_item' => $prItem,
            'similar_items' => $similarItems
        ];

        return $this->render($view, $data);

    }

    /**
     * Search items via HTMX
     * GET /item-conversion/search?q=query
     */
    public function searchItems()
    {
        $query = $this->request->getGet('q');

        if (strlen($query) < 2) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Query too short',
                'data' => []
            ]);
        }

        $results = $this->itemsMasterModel->searchItems($query, null, 20);

        $view = $this->viewPrefix . 'purchase_requisitions/partials/item_search_results';

        $data = [
            'items' => $results
        ];

        return $this->render($view, $data);



    }



    /**
     * Link PR item to existing master item
     * POST /item-conversion/link-existing
     */
    public function linkExisting()
    {
        $prItemId = $this->request->getPost('pr_item_id');
        $itemId = $this->request->getPost('item_id');

        // Validate
        $prItem = $this->prItemsModel->find($prItemId);
        $masterItem = $this->itemsMasterModel->find($itemId);

        if (!$prItem || !$masterItem) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid item selection'
            ]);
        }



        // Update PR item
        $updateData = [
            'item_id' => $itemId,
            'code' => $masterItem->code,
            'description' => $masterItem->title,
            'unit_of_measure' => $masterItem->stocking_unit_measurement,
            'is_matched' => 1,
            'matched_by' => auth()->id(),
            'matched_date' => date('Y-m-d H:i:s')
        ];

        $this->prItemsModel->update($prItemId, $updateData);

        // Create alias for future matching (learning system)
        if ($prItem->description !== $masterItem->title) {
            $this->createItemAlias($itemId, $prItem->description);
        }

        // Update item usage stats
        $this->itemsMasterModel->updateUsageStats($itemId);

        // Return updated row HTML
        $updatedItem = $this->prItemsModel->find($prItemId);
        
        $view = $this->viewPrefix . 'purchase_requisitions/partials/pr_item_row';

        $data = [
            'pr_item' => $updatedItem,
            'serialNumber' => $this->request->getPost('row_number') ?? 1            
        ];

            
        return $this->render($view, $data);
    }

    

    /**
     * Create new master item and link
     * POST /item-conversion/create-new
     */
    public function createNew()
    {
        $prItemId = $this->request->getPost('pr_item_id');
        $itemName = $this->request->getPost('item_name');
        $itemCode = $this->request->getPost('item_code');
        $uom = $this->request->getPost('uom');
        $categoryId = $this->request->getPost('category_id');
        $specifications = $this->request->getPost('specifications');

        // Validate
        if (empty($itemName) || empty($uom)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Item name and UOM are required'
            ]);
        }

        $prItem = $this->prItemsModel->find($prItemId);
        if (!$prItem) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'PR item not found'
            ]);
        }

        // Generate item code if not provided
        if (empty($itemCode)) {
            $itemCode = $this->itemsMasterModel->generateItemCode();
        }

        // Create new master item
        $newItemData = [
            'item_code' => $itemCode,
            'item_name' => $itemName,
            'uom' => $uom,
            'category_id' => $categoryId ?? null,
            'specifications' => $specifications,
            'is_active' => 1,
            'created_by' => auth()->id(),
            'usage_count' => 1,
            'last_used_date' => date('Y-m-d H:i:s')
        ];

        $newItemId = $this->itemsMasterModel->insert($newItemData);

        // Link to PR item
        $updateData = [
            'item_id' => $newItemId,
            'code' => $itemCode,
            'description' => $itemName,
            'unit_of_measure' => $uom,
            'is_matched' => 1,
            'matched_by' => auth()->id(),
            'matched_date' => date('Y-m-d H:i:s')
        ];

        $this->prItemsModel->update($prItemId, $updateData);

        // Create alias if different
        if ($prItem->description !== $itemName) {
            $this->createItemAlias($newItemId, $prItem->description);
        }

        // Return updated row HTML
        $updatedItem = $this->prItemsModel->find($prItemId);
        
        $view = $this->viewPrefix . 'purchase_requisitions/partials/pr_item_row';

        $data = [
            'pr_item' => $updatedItem,
            'serialNumber' => $this->request->getPost('row_number') ?? 1          
        ];

        return $this->render($view, $data);        



    }

    /**
     * Helper: Create item alias
     */
    private function createItemAlias($itemId, $aliasName)
    {
        if (empty($aliasName)) return;

        $db = \Config\Database::connect();
        
        // Check if alias exists
        $exists = $db->table('item_aliases')
            ->where('item_id', $itemId)
            ->where('alias_name', $aliasName)
            ->countAllResults();

        if ($exists === 0) {
            $db->table('item_aliases')->insert([
                'item_id' => $itemId,
                'alias_name' => $aliasName,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}