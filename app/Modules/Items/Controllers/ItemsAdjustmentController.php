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

use App\Modules\Items\Models\ItemsAdjustmentModel;
use App\Modules\Items\Models\ItemModel;

class ItemsAdjustmentController extends AdminController
{
    protected $adjustmentModel;
    protected $itemModel;
    protected $adminLink;
    protected $backLink;
    protected $createLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Items\Views\\';
    protected $modelPrefix = 'App\Modules\Items\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */        
        $this->adjustmentModel = new ItemsAdjustmentModel();
        $this->itemModel = new ItemModel();
        helper(['form', 'url']);  
        
        $this->adminLink = site_url(ADMIN_AREA . '/items/adjustment/');              
        $this->backLink = site_url(ADMIN_AREA . '/items/adjustment');
        $this->createLink = site_url(ADMIN_AREA . "/items/adjustment/create");
    }


    /**
     * Display adjustments list
     */
    public function list()
    {
        if (!auth()->user()->can('itemsadjustment.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }        
        
        $view = $this->viewPrefix . 'adjustment/list';
        $data = [
            'title' => lang('Items.adjustmentTitle'),
            'adjustments' => $this->adjustmentModel->getAdjustmentsWithItems(100),
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];

        return $this->render($view, $data);
    }



    /**
     * Fetches raw materials data for DataTables.
     * Returns JSON data.
     */
    public function getItemAdjustmentData()
    {
        $request = service('request');

        // Get the search query from the Datatables' search input.
        $search = $request->getGet('search')['value'] ?? null;

        $adjustments = $this->adjustmentModel->getAdjustmentsWithItems();

        $dataSet = [];
        foreach ($adjustments as $record) {

            // Check if format_timestamp exists (assuming it's a helper function)
            //$hashId = $record->hash_id;

           /* $codeLink =
            "<a href='" . url_to('rawmaterialcategory-show', $hashId) . "'>" . esc(mb_strtoupper($record->category_code)) . '</a>';*/

            $codeLink = null;
        

            $createdAt = function_exists('format_timestamp')
                ? esc($record['created_at'])                : esc($record['created_at']);

            $showLink = NULL;
            $editLink = NULL;

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                '</ul></div>';


            $dataSet[] = [
                esc($record['item_code']),
                mb_strtoupper(esc($record['item_name'])) ,
                date('Y-m-d', strtotime(esc($record['adjustment_date']))),
                number_format(esc($record['quantity']), 2),
                number_format(esc($record['previous_stock']), 2),
                number_format(esc($record['new_stock']), 2),
                mb_strtoupper(esc($record['adjustment_type'])),
                $createdAt,
                $buttons,
                // Add any other fields you want to display
            ];
        }

        $response = [
            'draw' => $request->getGet('draw'),
            'recordsTotal' => $this->adjustmentModel->countAll(),
            // The filtered count logic should typically use the model's filtered count,
            // but we'll use a simple count of the current result set for now.
            'recordsFiltered' => count($adjustments),
            'data' => $dataSet,
        ];

        return $this->response->setJSON($response);
    }




    /**
     * Show create adjustment form
     */
    public function create()
    {
        if (!auth()->user()->can('itemsadjustment.create')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }      

        $view = $this->viewPrefix . 'adjustment\create';
        $data = [
            'title' => lang('Items.newItemAdjustment'),
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Store adjustment (HTMX)
     */
    public function store()
    {
        if (!auth()->user()->can('itemsadjustment.create')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }      

        $rules = [
            'item_id' => 'required|integer',
            'adjustment_date' => 'required|valid_date',
            'adjustment_type' => 'required|in_list[add,subtract,set]',
            'quantity' => 'required|decimal|greater_than[0]',
            'reason' => 'permit_empty|max_length[255]',
            'notes' => 'permit_empty',
            'reference_no' => 'permit_empty|max_length[50]',

        ];

        /*
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $this->validator->getErrors(),
                'html' => view('App\Modules\Items\Views\adjustment\form', [
                    'items' => $this->itemModel->findAll(),
                    'validation' => $this->validator
                ])
            ]);
        }        
        */

        if (!$this->validate($rules)) {
            foreach ($this->validator->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        // Calculate stock
        $stockData = $this->adjustmentModel->calculateNewStock(
            $this->request->getPost('item_id'),
            $this->request->getPost('adjustment_type'),
            $this->request->getPost('quantity')
        );

        if (!$stockData) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Items.item_not_found')
            ]);
        }

        // Prepare data
        $data = [
            'item_id' => $this->request->getPost('item_id'),
            'adjustment_date' => $this->request->getPost('adjustment_date'),
            'adjustment_type' => $this->request->getPost('adjustment_type'),
            'quantity' => $this->request->getPost('quantity'),
            'previous_stock' => $stockData['previous_stock'],
            'new_stock' => $stockData['new_stock'],
            'reason' => $this->request->getPost('reason'),
            'notes' => $this->request->getPost('notes'),
            'reference_no' => $this->request->getPost('reference_no'),
            'created_by' => auth()->id() ?? null
        ];

        // Save adjustment
        if ($this->adjustmentModel->insert($data)) {

            echo alert(
                "primary",
                lang("Bonfire.resourceSaved", ["Item adjustment"]),
            );
            // Return script to redirect after 1 second
            echo '<script>setTimeout(function() { window.location.href = "' .
                $this->createLink .
                '"; }, 1000);</script>';
            session()->setFlashdata(
                "primary",
                lang("Bonfire.resourceSaved", ["Item adjustment"]),
            );
            exit();
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => lang('Items.adjustment_failed')
        ]);
    }

    /**
     * Get item current stock (AJAX)
     */
    public function getItemStock($itemId)
    {
        $item = $this->itemModel->find($itemId);
        
        if ($item) {
            return $this->response->setJSON([
                'success' => true,
                'current_stock' => $item->current_stock ?? 0,
                'unit' => $item->unit_of_measure ?? ''
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => lang('Items.item_not_found')
        ]);
    }

    /**
     * View adjustment history for an item
     */
    public function history($itemId)
    {
        $item = $this->itemModel->find($itemId);
        
        if (!$item) {
            return redirect()->back()->with('error', lang('Items.item_not_found'));
        }

        $data = [
            'title' => lang('Items.adjustment_history'),
            'item' => $item,
            'adjustments' => $this->adjustmentModel->getAdjustmentsByItem($itemId)
        ];

        return view('App\Modules\Items\Views\adjustment\history', $data);
    }



public function applyAdjustment($adjustmentId)
{
    $adjustment = $this->adjustmentModel->find($adjustmentId);
    $items = $this->adjustmentItemModel->getItemsForAdjustment($adjustmentId);
    
    $inventoryService = new \App\Modules\InventoryTransactions\Services\InventoryTransactionService();
    $result = $inventoryService->processStockAdjustment(
        $adjustmentId,
        $items,
        'ADJ-' . $adjustment->reference_number,
        $adjustment->type
    );
    
    if ($result['success']) {
        $this->adjustmentModel->update($adjustmentId, ['status' => 'applied']);
        return redirect()->back()->with('success', $result['message']);
    }
    
    return redirect()->back()->with('error', $result['message']);
}    





    /**
     * Handles item name autocomplete for AJAX requests.
     *
     * This method is used to provide dynamic item suggestions based on a search term
     * entered by the user. It checks the user's role and limits the results accordingly:
     *
     * - Admin, Superadmin, and Procurement users can search all items.
     * - Other users can only search items associated with their own user ID.
     *
     * The search term is matched against the `title`, `code`, and `description` fields.
     * Results are limited to 10 and sorted alphabetically by name.
     *
     * The response is returned in JSON format, suitable for autocomplete inputs.
     *
     * Expected GET parameter:
     * - term: the search string input by the user.
     *
     * @return \CodeIgniter\HTTP\ResponseInterface JSON response containing matched item data.
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException If the request is not an AJAX call.
     */
    public function searchItem()
    {
        if ($this->request->isAJAX()) {
           
            $searchTerm = $this->request->getGet('term');
            
            // Search items matching the term
            $records = $this->itemModel->searchForAutocomplete($searchTerm);
            // Prepare response data
            $data = [];
            foreach ($records as $record) {
                $title = strtoupper(strtolower(esc($record->title)));
                $code = esc($record->code);
                $currentStock = esc($record->current_quantity);

                $data[] = [
                    'id' => $record->id,
                    'value' => $code,
                    'title_display' => $code . ' - ' . $title . ' - ' . number_format($currentStock,0),
                    'title' => $title,
                    'code' => $code,
                    'current_stock' => $currentStock,
                    
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

}