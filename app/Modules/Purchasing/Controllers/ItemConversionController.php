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
    public $now;
    public $today;

    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';

    public function __construct()
    {
        $this->prItemsModel = new PurchaseRequisitionItemModel();
        $this->itemsMasterModel = new ItemModel();

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');        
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
        $prItemId = $this->request->getGet('pr_item_id'); // Get PR item ID


    if (strlen($query) < 2) {

        $view = $this->viewPrefix . 'purchase_requisitions/partials/item_search_results';
        $data = [
            'items' => [],
            'pr_item_id' => $prItemId // Pass it to view
        ];

        return $this->render($view, $data);

    }

        $results = $this->itemsMasterModel->searchItems($query, null, 20);

        $view = $this->viewPrefix . 'purchase_requisitions/partials/item_search_results';
        $data = [
            'items' => $results,
            'pr_item_id' => $prItemId // Pass it to view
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
        // if ($prItem->description !== $masterItem->title) {
        //     $this->createItemAlias($itemId, $prItem->description);
        // }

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
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            $validation = \Config\Services::validation();
            
            // Get form data
            $prItemId = $this->request->getPost('pr_item_id');
            $rowNumber = $this->request->getPost('row_number') ?? 1;
            $itemName = $this->request->getPost('item_name');
            $itemCode = $this->request->getPost('item_code');
            $itemClass = $this->request->getPost('item_class');
            $uom = $this->request->getPost('stocking_unit_measurement');
            $categoryType = $this->request->getPost('category_type');
            
            // Validation rules
            $validationRules = [
                'item_name' => [
                    'label' => 'Item name',
                    'rules' => 'required|min_length[3]|max_length[250]',
                ],
                /*'item_code' => [
                    'label' => 'Item code',
                    'rules' => 'required|min_length[4]',
                ], 
                */              
                'item_class' => [
                    'label' => 'Item class',
                    'rules' => 'required|in_list[' . implode(',', array_keys($this->itemsMasterModel->itemTypes)) . ']',
                ],            


            'stocking_unit_measurement' => [
                'label' => lang('Items.itemStockingUnitMeasurement'),
                'rules' =>
                    'required|in_list[' . implode(',', array_keys($this->itemsMasterModel->itemStockingUnitMeasurements)) . ']',
            ],                
                'category_type' => [
                        'label' => 'Category',
                        'rules' => 'required|in_list[' . implode(',', array_keys($this->itemsMasterModel->itemCategoryTypes)) . ']',
                    ],
            ];
            
            
            // ============ VALIDATION CHECK ============
            if (!$this->validate($validationRules)) {
                $db->transRollback();
                
                $errors = $validation->getErrors();
                
                $errorHtml = '<div id="validation-error-response">';
                $errorHtml .= '<div class="alert alert-danger alert-dismissible fade show">';
                $errorHtml .= '<strong><i class="bi bi-exclamation-triangle me-2"></i>Please fix:</strong>';
                $errorHtml .= '<ul class="mb-0 mt-2">';
                foreach ($errors as $field => $message) {
                    $errorHtml .= '<li>' . esc($message) . '</li>';
                }
                $errorHtml .= '</ul>';
                $errorHtml .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                $errorHtml .= '</div>';
                $errorHtml .= '</div>';
                
                return $this->response->setBody($errorHtml);
            }
            
            // ============ BUSINESS LOGIC ============
            
            // Check PR item exists
            $prItem = $this->prItemsModel->find($prItemId);
            if (!$prItem) {
                $db->transRollback();
                
                $errorHtml = '<div id="validation-error-response">';
                $errorHtml .= '<div class="alert alert-danger">PR item not found. Please refresh the page.</div>';
                $errorHtml .= '</div>';
                
                return $this->response->setBody($errorHtml);
            }
            
            // Generate item code if empty
            if (empty($itemCode)) {
                $itemCode = $this->itemsMasterModel->generateItemCode();
            }
            
            // Check duplicate code
            $existingItem = $this->itemsMasterModel->where('code', $itemCode)->orWhere('title', $itemName)->first();
            if ($existingItem) {
                $db->transRollback();
                
                $errorHtml = '<div id="validation-error-response">';
                $errorHtml .= '<div class="alert alert-warning">Item code <strong>' . esc($itemCode) . '</strong> or Item name <strong>' . esc($itemName) . '</strong>  already exists. Please use a different code.</div>';
                $errorHtml .= '</div>';
                
                return $this->response->setBody($errorHtml);
            }
            
            // Create new master item
            $newItemData = [
                'code' => $itemCode,
                'title' => $itemName,
                'type' => $itemClass,
                'stocking_unit_measurement' => $uom,
                'category_type' => $categoryType,
                'is_in_active' => 0,
                'created_at' => $this->now,
                'updated_at' => $this->now,
                'usage_count' => 1,
                'last_used_date' => $this->now,
                
                // Add required fields with default values
                'selling_price' => 0, // Required by model validation
                'price' => 0, // Required by model validation
                'default_tax_rate_id' => '2', // Required by model validation (15% VAT)
                'description' => $itemName, // Use item name as description
                'opening_balance' => 0,
                'minimum_stock' => 0,
                'reorder_quantity' => 0,

            ];
            
            $newItemId = $this->itemsMasterModel->insert($newItemData);
            
            if (!$newItemId) {
                $db->transRollback();
                
                $errorHtml = '<div id="validation-error-response">';
                $errorHtml .= '<div class="alert alert-danger">Failed to create master item. Please try again.</div>';
                $errorHtml .= '</div>';
                
                return $this->response->setBody($errorHtml);
            }
            
            // Link to PR item
            $updateData = [
                'item_id' => $newItemId,
                'code' => $itemCode,
                'description' => $itemName,
                'unit_of_measure' => $uom,
                'is_matched' => 1,
                'matched_by' => auth()->id(),
                'matched_date' => $this->now
            ];
            
            $this->prItemsModel->update($prItemId, $updateData);
            
            // Create alias            
        //   if ($prItem->description !== $itemName) {
        //         $this->createItemAlias($newItemId, $prItem->description);
        //     }
            
            
            // Commit transaction
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                $errorHtml = '<div id="validation-error-response">';
                $errorHtml .= '<div class="alert alert-danger">Database error. Please try again.</div>';
                $errorHtml .= '</div>';
                
                return $this->response->setBody($errorHtml);
            }
            
                    
            // ============ SUCCESS - RETURN ROW ============
            $updatedItem = $this->prItemsModel->find($prItemId);

            $view = $this->viewPrefix . 'purchase_requisitions/partials/pr_item_row';
            $rowHtml = view($view, [
                'pr_item' => $updatedItem,
                'serialNumber' => $rowNumber
            ]);

            // Instead of appending the alert, return JUST the row HTML
            // Add a data attribute to trigger modal close
            $rowHtml = str_replace(
                '<tr', 
                '<tr data-modal-close="true"', 
                $rowHtml
            );

            return $this->response->setBody($rowHtml);

            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Item creation error: ' . $e->getMessage());
            
            $errorHtml = '<div id="validation-error-response">';
            $errorHtml .= '<div class="alert alert-danger">System error: ' . esc($e->getMessage()) . '</div>';
            $errorHtml .= '</div>';
            
            return $this->response->setBody($errorHtml);
        }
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