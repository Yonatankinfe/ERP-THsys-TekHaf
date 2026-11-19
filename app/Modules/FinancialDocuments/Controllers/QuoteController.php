<?php

namespace App\Modules\FinancialDocuments\Controllers;

use Bonfire\Core\AdminController;
use App\Modules\FinancialDocuments\Services\QuoteService;
use App\Modules\FinancialDocuments\Services\QuotePermissionService;
use App\Modules\FinancialDocuments\Constants\QuoteStatus;
use App\Modules\FinancialDocuments\Entities\FinancialDocument;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Banks\Models\BanksModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Documents\Services\DocumentsService;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Services\DocumentsSettingsService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;

class QuoteController extends AdminController
{
    private QuoteService $quoteService;
    private QuotePermissionService $permissionService;
    private FinancialDocumentModel $fdModel;
    private FinancialDocumentItemModel $fdItemModel;
    private ClientModel $clientModel;
    private UserModel $userModel;
    private BanksModel $bankModel;

    protected $adminLink;
    protected $backLink;
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\FinancialDocuments\Views\\';
    protected $modelPrefix = 'App\Modules\FinancialDocuments\Models\\';

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->quoteService = service('quoteService');
        $this->permissionService = service('quotePermissionService');
        $this->fdModel = new FinancialDocumentModel();
        $this->fdItemModel = new FinancialDocumentItemModel();
        $this->clientModel = new ClientModel();
        $this->userModel = new UserModel();
        $this->bankModel = new BanksModel();

        $this->adminLink = site_url(ADMIN_AREA . '/proformas/');
        $this->backLink = site_url(ADMIN_AREA . '/proformas');

        $this->commonData = [
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
            'now' => Time::now()->toDateTimeString(),
            'today' => Time::now()->toDateString(),
        ];
    }

    /**
     * Get permission data for the current user
     */
    private function getPermissionData(int $userId): array
    {
        return [
            'canCreate' => $this->permissionService->canCreate($userId),
            'canEdit' => $this->permissionService->hasPermission(
                $userId,
                'quotes.edit',
            ),
            'canDelete' => $this->permissionService->hasPermission(
                $userId,
                'quotes.delete',
            ),
            'canPrint' => $this->permissionService->canPrint($userId),
            'canApprove' => $this->permissionService->canApprove($userId),
            'canList' => $this->permissionService->canList($userId),
            'hasAllAccess' => $this->permissionService->hasPermission(
                $userId,
                'quotes.all_access',
            ),
        ];
    }

    /**
     * Get clients with quote counts for filter dropdown
     */
    private function getClientsWithCounts(): array
    {
        $db = \Config\Database::connect();

        $results = $db
            ->table('financial_documents fd')
            ->select('c.id, c.title, COUNT(fd.id) as quote_count')
            ->join('clients c', 'c.id = fd.client_id')
            ->where('fd.type', 'quote')
            ->where('fd.deleted_at', null)
            ->groupBy('c.id, c.title')
            ->orderBy('c.title', 'ASC')
            ->get()
            ->getResultArray();

        $clients = [];
        foreach ($results as $result) {
            $clients[] = [
                'id' => $result['id'],
                'display' =>
                    $result['title'] .
                    ' (' .
                    $result['quote_count'] .
                    ' quotes)',
            ];
        }

        return $clients;
    }

    /**
     * List all quotes
     */
    public function list()
    {
        $userId = auth()->id();

        if (!$this->permissionService->canList($userId)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $hasAllAccess = $this->permissionService->hasPermission(
            $userId,
            'quotes.all_access',
        );

        $statistics = $this->quoteService->getQuoteStatistics(
            $userId,
            $hasAllAccess,
        );

        // Get creators list for filter
        $creatorsList = $this->fdModel->getCreatorsWithNames();

        // Get clients with counts for filter dropdown
        $clientsList = $this->getClientsWithCounts();

        // ============================================================
        // CALCULATE STATS FOR CARDS
        // ============================================================
        $stats = $this->calculateStats();

        $view = $this->request->is('post')
            ? $this->viewPrefix . 'quotes/_table'
            : $this->viewPrefix . 'quotes/list';

        return $this->render(
            $view,
            array_merge(
                $this->commonData,
                [

                    'todaySum' => $statistics['today'],
                    'past7DaysSum' => $statistics['past7Days'],
                    'past30DaysSum' => $statistics['past30Days'],
                    'creators_list' => $creatorsList,
                    'clients_list' => $clientsList,
                    'stats' => $stats,
                    'groups' => setting('AuthGroups.groups'),
                    'itsMe' => true,
                ],
                $this->getPermissionData($userId),
            ),
        );
    }

    /**
     * Calculate statistics for dashboard cards
     */
    private function calculateStats(): array
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        $sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        $firstDayOfMonth = date('Y-m-01');
        $lastDayOfMonth = date('Y-m-t');
        $firstDayOfLastMonth = date('Y-m-01', strtotime('-1 month'));
        $lastDayOfLastMonth = date('Y-m-t', strtotime('-1 month'));

        // Today stats
        $todayStats = $db
            ->table('financial_documents')
            ->select(
                'COUNT(*) as total_count, COALESCE(SUM(grand_total_amount), 0) as total_amount, COALESCE(AVG(grand_total_amount), 0) as avg_amount',
            )
            ->where('type', 'quote')
            ->whereIn('approval_status', ['approved'])
            ->where('deleted_at', null)
            ->where('DATE(issue_date)', $today)
            ->get()
            ->getRowArray();

        // Past 7 days stats
        $past7DaysStats = $db
            ->table('financial_documents')
            ->select(
                'COUNT(*) as total_count, COALESCE(SUM(grand_total_amount), 0) as total_amount, COALESCE(AVG(grand_total_amount), 0) as avg_amount',
            )
            ->where('type', 'quote')
            ->whereIn('approval_status', ['approved'])
            ->where('deleted_at', null)
            ->where('DATE(issue_date) >=', $sevenDaysAgo)
            ->where('DATE(issue_date) <=', $today)
            ->get()
            ->getRowArray();

        // Past 30 days stats
        $past30DaysStats = $db
            ->table('financial_documents')
            ->select(
                'COUNT(*) as total_count, COALESCE(SUM(grand_total_amount), 0) as total_amount, COALESCE(AVG(grand_total_amount), 0) as avg_amount',
            )
            ->where('type', 'quote')
            ->whereIn('approval_status', ['approved'])
            ->where('deleted_at', null)
            ->where('DATE(issue_date) >=', $thirtyDaysAgo)
            ->where('DATE(issue_date) <=', $today)
            ->get()
            ->getRowArray();

        // Current month stats
        $currentMonthStats = $db
            ->table('financial_documents')
            ->select(
                'COALESCE(SUM(grand_total_amount), 0) as total_amount, COUNT(*) as total_count',
            )
            ->where('type', 'quote')
            ->whereIn('approval_status', ['approved'])
            ->where('deleted_at', null)
            ->where('DATE(issue_date) >=', $firstDayOfMonth)
            ->where('DATE(issue_date) <=', $lastDayOfMonth)
            ->get()
            ->getRowArray();

        // Last month stats
        $lastMonthStats = $db
            ->table('financial_documents')
            ->select(
                'COALESCE(SUM(grand_total_amount), 0) as total_amount, COUNT(*) as total_count',
            )
            ->where('type', 'quote')
            ->whereIn('approval_status', ['approved'])
            ->where('deleted_at', null)
            ->where('DATE(issue_date) >=', $firstDayOfLastMonth)
            ->where('DATE(issue_date) <=', $lastDayOfLastMonth)
            ->get()
            ->getRowArray();

        // Calculate month over month growth
        $currentMonthTotal = (float) ($currentMonthStats['total_amount'] ?? 0);
        $lastMonthTotal = (float) ($lastMonthStats['total_amount'] ?? 0);

        $monthOverMonthGrowth = 0;

        $monthOverMonthGrowth =
        $lastMonthTotal > 0
            ? (($currentMonthTotal - $lastMonthTotal) / $lastMonthTotal) *
                100 : ($currentMonthTotal > 0 ? 100 : 0);



        // Calculate average amount per day (last 30 days)
        $avgAmountPerDay = 0;
        if ($past30DaysStats['total_count'] > 0) {
            $avgAmountPerDay = $past30DaysStats['total_amount'] / 30;
        }

        return [
            'today' => [
                'total_count' => (int) ($todayStats['total_count'] ?? 0),
                'total_amount' => (float) ($todayStats['total_amount'] ?? 0),
                'avg_amount' => (float) ($todayStats['avg_amount'] ?? 0),
            ],
            'past7Days' => [
                'total_count' => (int) ($past7DaysStats['total_count'] ?? 0),
                'total_amount' =>
                    (float) ($past7DaysStats['total_amount'] ?? 0),
                'avg_amount' => (float) ($past7DaysStats['avg_amount'] ?? 0),
            ],
            'past30Days' => [
                'total_count' => (int) ($past30DaysStats['total_count'] ?? 0),
                'total_amount' =>
                    (float) ($past30DaysStats['total_amount'] ?? 0),
                'avg_amount' => (float) ($past30DaysStats['avg_amount'] ?? 0),
            ],
            'monthOverMonthGrowth' => $monthOverMonthGrowth,
            'avgAmountPerDay' => $avgAmountPerDay,
        ];
    }

    /**
     * Get quotes data for DataTables
     */
    public function getTableData(): ResponseInterface
    {
        $userId = auth()->id();

        if (!$this->permissionService->canList($userId)) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Not authorized']);
        }

        $filters = $this->request->getGet([
            'start_date', 'end_date', 'approval_status', 'client_id',
            'created_by', 'reference_number', 'item_search',
        ]);

        $records = $this->quoteService->getFilteredQuotes($filters);
        $dataSet = [];

        // Resolve once per request, not once per row
        $perms = [
            'canView'      => $this->permissionService->hasPermission($userId, 'quotes.view'),
            'canEdit'      => $this->permissionService->hasPermission($userId, 'quotes.edit'),
            'canPrint'     => $this->permissionService->hasPermission($userId, 'quotes.print'),
            'canApprove'   => $this->permissionService->hasPermission($userId, 'quotes.approve'),
            'hasAllAccess' => $this->permissionService->hasPermission($userId, 'quotes.all_access'),
        ];

        foreach ($records as $record) {
            $creator = !empty($record->creator_first_name)
                ? $record->creator_first_name . ' ' . $record->creator_last_name
                : 'Undefined';
                $creator = standardize_name($creator);

            $clientName = !empty($record->client_with_bank)
                ? mb_strtoupper(shorten_title($record->client_with_bank, 45))
                : 'N/A';

            $dataSet[] = [
                $this->buildReferenceLink($record),
                $this->buildClientInfo($clientName, $record->client_phone ?? ''),
                esc($record->issue_date),
                esc(number_format($record->grand_total_amount ?? 0, 2)),
                esc($record->valid_until ?? 'N/A'),
                esc($creator),
                $this->getStatusBadge($record->approval_status),
                $this->buildActionButtons($record, $userId, $perms),
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Build reference link
     */
    private function buildReferenceLink($record): string
    {
        return sprintf(
            '<a href="%s" class="fw-medium text-primary">%s</a>',
            url_to('quote-show', $record->hash_id),
            esc($record->reference_number),
        );
    }

    /**
     * Build client info
     */
    private function buildClientInfo(
        string $clientName,
        string $phone = '',
    ): string {
        $html = '<div class="fw-medium">' . esc($clientName) . '</div>';
        if (!empty($phone)) {
            $html .=
                '<div class="small text-muted">Phone: ' .
                esc($phone) .
                '</div>';
        }
        return $html;
    }

    /**
     * Get status badge
     */
    private function getStatusBadge(string $status): string
    {
        $badgeClass = QuoteStatus::getBadgeClass($status);
        $label = QuoteStatus::getLabel($status);

        return sprintf(getApprovalBadge($status));
    }

    /**
     * Build action buttons
     */
    private function buildActionButtons($record, int $userId, array $perms): string
    {
        $id = esc($record->id);
        $hashId = esc($record->hash_id);
        $status = esc($record->approval_status);
        $referenceNumber = esc($record->reference_number);
        $isOwner = $userId === (int) $record->user_id;

        // Same logic as QuotePermissionService, but no DB hit per row
        $canView = $perms['canView'] && ($perms['hasAllAccess'] || $isOwner);

        $canEdit = $perms['canEdit']
            && ($perms['hasAllAccess'] || ($isOwner && $status === QuoteStatus::DRAFT))
            && $status === QuoteStatus::DRAFT;

        $canPrint = $perms['canPrint'] && $status === QuoteStatus::APPROVED;
        $canApprove = $perms['canApprove'];


        // Show link
        if ($canView) {
            $actions[] =
                sprintf('<li><button class="dropdown-item quick-view-btn" data-voucher-id="%s" data-voucher-ref="%s"><i class="fas fa-eye me-2"></i> Quick view</button></li>', $id, $referenceNumber);
        }


        if ($canView && in_array($status, [QuoteStatus::DRAFT, QuoteStatus::PENDING])) {

            $isPending = ($status === QuoteStatus::PENDING);

            // Set properties based on workflow step
            $label  = $isPending ? 'Approve' : 'Submit for Approval';
            $icon   = $isPending ? 'fa-check-double' : 'fa-paper-plane';
            $color  = $isPending ? 'text-dark' : 'text-dark';
            $action = $isPending ? 'approve' : 'submit';

            $actions[] = sprintf(
                '<li><hr class="dropdown-divider"></li>' .
                '<li><button class="dropdown-item quote-approval-request-btn %s" data-action="%s" data-voucher-id="%s" data-voucher-ref="%s">' .
                '<i class="fas %s me-2"></i>%s</button></li>',
                $color,
                $action,
                $id,
                $referenceNumber,
                $icon,
                esc($label)
            );
        }

        if ($canView) {
            $actions[] = sprintf(
                '<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="%s"><i class="fas fa-external-link-alt me-2"></i>Show</a></li>',
                url_to('quote-show', $hashId),
            );
        }

        // Edit link (only for draft status)
        if ($canEdit) {
            $actions[] = sprintf(
                '<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="%s"><i class="fas fas fa-pencil-alt me-2"></i>Edit</a></li>',
                url_to('quote-edit', $hashId),
            );
        }

        // Print link (only for approved status)
        if ($canPrint) {
            $actions[] = sprintf(
                '<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" target="_blank" href="%s"><i class="fas fa-print me-2"></i>Print</a></li>',
                url_to('quote-print', $hashId),
            );
        }

        if (empty($actions)) {
            return '<span class="text-muted">-</span>';
        }

        return sprintf(
            '<div class="dropdown text-end"><button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown"></button><ul class="dropdown-menu dropdown-menu-end">%s</ul></div>',
            implode('', $actions),
        );
    }

    /**
     * Create new quote
     */
    public function create()
    {
        $userId = auth()->id();

        if (!$this->permissionService->canCreate($userId)) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $quote = new FinancialDocument();
        $quote->issue_date = Time::now()->toDateString();
        $quote->approval_status = QuoteStatus::DRAFT;

        $referenceNumber = $this->quoteService->generateReferenceNumber(
            'quote',
        );
        $hashId = $this->quoteService->generateHashId();
        $banks = $this->bankModel->orderBy('name', 'ASC')->findAll();
        $options = $this->quoteService->getFormOptions();

        return $this->render(
            $this->viewPrefix . 'quotes/form',
            array_merge($this->commonData, [
                'financialDocument' => $quote,
                'hash_id' => $hashId,
                'reference_number' => $referenceNumber,
                'banks' => $banks,
                'offerValidityOptions' => $options['offer_validity'],
                'deliveryTimeOptions' => $options['delivery_time'],
                'paymentMethodOptions' => $options['payment_method'],
                'warrantyPeriodOptions' => $options['warranty_period'],
            ]),
        );
    }

    /**
     * Edit existing quote
     */
    public function edit(string $hashId)
    {
        $userId = auth()->id();

        if (!auth()->user()->can('quotes.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $quote = $this->quoteService->getQuoteByHash($hashId);

        if (!$quote) {
            return redirect()->back()->with('error', 'Quote not found.');
        }

        if (!$this->permissionService->canEdit($userId, $quote)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', 'Not authorized to edit this quote.');
        }

        $details = $this->quoteService->getQuoteDetails($hashId);
        $items = $details['items'];
        $client = $details['client'];
        $agent = $details['agent'];
        $banks = $this->bankModel->orderBy('name', 'ASC')->findAll();
        $options = $this->quoteService->getFormOptions();

        return $this->render(
            $this->viewPrefix . 'quotes/form',
            array_merge($this->commonData, [
                'financialDocument' => $quote,
                'hash_id' => $quote->hash_id,
                'reference_number' => $quote->reference_number,
                'items' => $items,
                'client' => $client,
                'agent' => $agent,
                'banks' => $banks,
                'offerValidityOptions' => $options['offer_validity'],
                'deliveryTimeOptions' => $options['delivery_time'],
                'paymentMethodOptions' => $options['payment_method'],
                'warrantyPeriodOptions' => $options['warranty_period'],
            ]),
        );
    }

    /**
     * Show quote details
     */
    public function show(string $hashId)
    {
        $userId = auth()->id();
        $currentUserId = auth()->id();

        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can('quotes.view');
        $hasAllAccess = $currentUser->can('quotes.all_access');

        if (!auth()->user()->can('quotes.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        /*
        if (!$this->permissionService->canView($userId, 0)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        */

        $details = $this->quoteService->getQuoteDetails($hashId);
        $quote = $details['quote'];

        if (!$quote) {
            return redirect()->back()->with('error', 'Proforma not found.');
        }

        if (
            !$this->permissionService->canView($userId, (int) $quote->user_id)
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        if ($quote->type !== 'quote') {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', 'Not a valid quote.');
        }

        // Get proforma attachments
        $proformaAttachments = $this->getProformaAttachments();

        return $this->render(
            $this->viewPrefix . 'quotes/show',
            array_merge($this->commonData, [
                'hash_id' => $quote->hash_id,
                'financialDocument' => $quote,
                'items' => $details['items'],
                'agent' => $details['agent'],
                'approver' => $details['approver'],
                'client' => $details['client'],
                'supervisor' => $details['supervisor'],
                'proformaAttachments' => $proformaAttachments,
            ]),
        );
    }

    /**
     * Quick view voucher details in modal (HTMX)
    */
    public function quickView($id)
    {
        $userId = auth()->id();
        $currentUserId = auth()->id();

        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can('quotes.view');
        $hasAllAccess = $currentUser->can('quotes.all_access');

        if (!auth()->user()->can('quotes.view')) {
            return redirect()
                    ->back()
                    ->with('error', lang('Bonfire.notAuthorized'));
        }

        $details = $this->quoteService->getQuoteDetailsById($id);
        $quote = $details["quote"];

        if (!$quote) {
            return redirect()->back()->with("error", "Proforma not found.");
        }

        if (
            !$this->permissionService->canView($userId, (int) $quote->user_id)
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        if ($quote->type !== 'quote') {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', 'Not a valid quote.');
        }

        return $this->render(
            $this->viewPrefix . "quotes/quick_view_modal",
            array_merge($this->commonData, [
                        'hash_id' => $quote->hash_id,
                        'financialDocument' => $quote,
                        'items' => $details['items'],
                        'agent' => $details['agent'],
                        'approver' => $details['approver'],
                        'client' => $details['client'],
                        'supervisor' => $details['supervisor'],
                    ])
        );
    }

    /**
     * Save quote
     */
    public function save(): ResponseInterface
    {
        $quoteId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');
        $currentUrl = $this->adminLink . ($hashId ? 'edit/' . $hashId : 'new');

        if (!auth()->user()->can('quotes.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $result = $this->quoteService->validateAndSave(
            $this->request->getPost(),
            $quoteId ? (int) $quoteId : null,
        );

        if (!$result['success']) {
            if (!empty($result['errors'])) {
                $errorHtml = '';
                foreach ($result['errors'] as $error) {
                    $errorHtml .= alert('danger', $error);
                }
                return $this->response->setStatusCode(200)->setBody($errorHtml);
            }

            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', $result['message']));
        }

        session()->setFlashdata('primary', 'The proforma has been saved.');

        return $this->response
            ->setHeader(
                'HX-Redirect',
                $this->adminLink . 'show/' . $result['hash_id'],
            )
            ->setJSON(['success' => true]);
    }

    /**
     * Duplicates an existing Proforma Invoice (quote) and its associated items.
     *
     * This method:
     * 1. Validates the provided invoice ID.
     * 2. Retrieves the original proforma invoice and its line items.
     * 3. Generates a new unique reference number for the duplicated invoice.
     * 4. Inserts a new invoice record into the database, copying relevant fields.
     * 5. Duplicates each item from the original invoice, linking them to the new invoice.
     * 6. Uses a database transaction to ensure atomicity (rollback on failure).
     *
     * Redirects the user to the newly created invoice’s edit page if successful,
     * or back to the proformas list page with an error message if any step fails.
     *
     * @param int|null $originalId The ID of the original proforma invoice to duplicate.
     * @return \CodeIgniter\HTTP\RedirectResponse
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException If the original invoice is not found.
     */
    public function duplicate(int $originalId)
    {
        $userId = auth()->id();

        if (!$this->permissionService->canCreate($userId)) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $result = $this->quoteService->duplicateQuote($originalId);

        if (!$result['success']) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', $result['message']);
        }

        return redirect()
            ->to($this->adminLink . 'edit/' . $result['hash_id'])
            ->with('primary', 'Proforma duplicated successfully.');
    }

    /**
     * Delete quote
     */
    public function delete(int $quoteId): ResponseInterface
    {
        if (!auth()->user()->can('quotes.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $result = $this->quoteService->deleteQuote($quoteId);

        if (!$result) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete proforma.');
        }

        return redirect()
            ->back()
            ->with('message', 'Proforma deleted successfully.');
    }

    /**
     * Print quote
     */
    public function print(string $hashId)
    {
        $userId = auth()->id();

        if (!$this->permissionService->canPrint($userId)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $details = $this->quoteService->getQuoteDetails($hashId);
        $quote = $details['quote'];

        if (!$quote) {
            return redirect()->back()->with('error', 'Proforma not found.');
        }

        if (!QuoteStatus::isPrintable($quote->approval_status)) {
            return redirect()
                ->back()
                ->with('error', 'Only approved proformas can be printed.');
        }

        return $this->render(
            $this->viewPrefix . 'quotes/print',
            array_merge($this->commonData, [
                'hash_id' => $quote->hash_id,
                'financialDocument' => $quote,
                'items' => $details['items'],
                'agent' => $details['agent'],
                'approver' => $details['approver'],
                'client' => $details['client'],
            ]),
        );
    }

    /**
     * Show approval request modal
     */
    public function showApprovalRequestModal(string $hashId)
    {
        $userId = auth()->id();
        $details = $this->quoteService->getQuoteDetails($hashId);
        $quote = $details['quote'];

        if (!$quote || $quote->type !== 'quote') {
            return alert('danger', 'Quote not found.');
        }

        if (!$this->permissionService->canEdit($userId, $quote)) {
            return alert('danger', 'Not authorized.');
        }

        return $this->render(
            $this->viewPrefix . 'quotes/form_approval_request',
            array_merge($this->commonData, [
                'hash_id' => $quote->hash_id,
                'financialDocument' => $quote,
                'items' => $details['items'],
                'agent' => $details['agent'],
                'client' => $details['client'],
            ]),
        );
    }

    /**
     * Request approval for quote
     */
    public function requestApproval(): ResponseInterface
    {
        $hashId = $this->request->getPost('hash_id');
        $userId = auth()->id();

        if (empty($hashId)) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', 'Invalid hash ID.'));
        }

        $result = $this->quoteService->updateStatus(
            $hashId,
            QuoteStatus::PENDING,
            $userId,
        );

        if (!$result['success']) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', $result['message']));
        }

        session()->setFlashdata('primary', $result['message']);

       return redirect()
            ->to($this->adminLink . 'show/' . $result['hash_id'])
            ->with('primary', 'Proforma duplicated successfully.');


    }

    /**
     * Show approval modal
     */
    public function showApprovalModal(string $hashId)
    {
        $userId = auth()->id();

        if (!$this->permissionService->canApprove($userId)) {
            return alert('danger', 'Not authorized to approve.');
        }

        $details = $this->quoteService->getQuoteDetails($hashId);
        $quote = $details['quote'];

        if (!$quote || $quote->type !== 'quote') {
            return alert('danger', 'Quote not found.');
        }

        return $this->render(
            $this->viewPrefix . 'quotes/form_approval',
            array_merge($this->commonData, [
                'hash_id' => $quote->hash_id,
                'financialDocument' => $quote,
                'items' => $details['items'],
                'agent' => $details['agent'],
                'client' => $details['client'],
            ]),
        );
    }

    /**
     * Approve quote
     */
    public function approve(): ResponseInterface
    {
        $hashId = $this->request->getPost('hash_id');
        $userId = auth()->id();

        if (empty($hashId)) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', 'Invalid hash ID.'));
        }

        if (!$this->permissionService->canApprove($userId)) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', 'Not authorized to approve.'));
        }

        $result = $this->quoteService->updateStatus(
            $hashId,
            QuoteStatus::APPROVED,
            $userId,
        );

        if (!$result['success']) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', $result['message']));
        }

        session()->setFlashdata('primary', $result['message']);

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink)
            ->setJSON(['success' => true]);
    }

    /**
     * Show return to draft modal
     */
    public function showReturnToDraftModal(string $hashId)
    {
        $userId = auth()->id();

        if (!$this->permissionService->canApprove($userId)) {
            return alert('danger', 'Not authorized.');
        }

        $details = $this->quoteService->getQuoteDetails($hashId);
        $quote = $details['quote'];

        if (!$quote || $quote->type !== 'quote') {
            return alert('danger', 'Quote not found.');
        }

        return $this->render(
            $this->viewPrefix . 'quotes/form_return_to_draft_request',
            array_merge($this->commonData, [
                'hash_id' => $quote->hash_id,
                'financialDocument' => $quote,
                'items' => $details['items'],
                'agent' => $details['agent'],
                'client' => $details['client'],
            ]),
        );
    }

    /**
     * Return quote to draft
     */
    public function returnToDraft(): ResponseInterface
    {
        $hashId = $this->request->getPost('hash_id');
        $userId = auth()->id();

        if (empty($hashId)) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', 'Invalid hash ID.'));
        }

        if (!$this->permissionService->canApprove($userId)) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', 'Not authorized.'));
        }

        $result = $this->quoteService->updateStatus(
            $hashId,
            QuoteStatus::DRAFT,
            $userId,
        );

        if (!$result['success']) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', $result['message']));
        }

        session()->setFlashdata('primary', $result['message']);

       return redirect()
            ->to($this->adminLink . 'show/' . $result['hash_id'])
            ->with('primary', 'Proforma duplicated successfully.');
    }


    /**
     * Get return to draft modal content - NEW
     */
    public function retunToDraftModal($voucherId)
    {
        $view = $this->viewPrefix . "quotes/return_to_draft_modal";
        $voucher = $this->fdModel->getQuoteById($voucherId);

        $data = [
            "voucherId" => $voucherId,
            "voucher" => $voucher,
            "adminLink" => $this->adminLink
        ];
        return $this->render($view, $data);
    }


    /**
      * Get return to draft content (HTMX - loads after modal opens) - NEW
      */
    public function getRetunToDraftContent($voucherId)
    {
        if (!auth()->user()->can("quotes.view")) {
            return $this->response->setJSON(["error" => "Not authorized"]);
        }

        // Get quote details
        $details = $this->quoteService->getQuoteDetailsById($voucherId);
        $voucher = $details["quote"];

        if (!$voucher) {
            return $this->response->setBody(
                '<div class="alert alert-danger">Proforma Invoice not found.</div>'
            );
        }

        if ($voucher->type !== 'quote') {
            return $this->response->setBody(
                '<div class="alert alert-danger">Not a valid quote.</div>'
            );
        }

        $offerLabel = $this->fdModel->getOfferValidityLabel(esc($voucher->offer_validity));
        $deliveryTimeLabel = $this->fdModel->getDeliveryTimeLabel(esc($voucher->delivery_time));
        $paymentMethodLabel = $this->fdModel->getPaymentMethodLabel(esc($voucher->payment_method));
        $warrantyPeriodLabel = $this->fdModel->getWarrantyPeriodLabel(esc($voucher->warranty_period));

        $view = $this->viewPrefix . "quotes/_return_to_draft_content";
        $data = array_merge(
            $this->commonData,
            [
            'hash_id' => $voucher->hash_id,
            "voucher" => $voucher,
            "offerLabel" => $offerLabel,
            "deliveryTimeLabel" => $deliveryTimeLabel,
            "paymentMethodLabel" => $paymentMethodLabel,
            "warrantyPeriodLabel" => $warrantyPeriodLabel,
            'items' => $details['items'],
            'agent' => $details['agent'],
            'approver' => $details['approver'],
            'client' => $details['client'],
        ]
        );

        return $this->render($view, $data);
    }

    /**
     * Get dispatch modal content
     */
    public function approvalModal($voucherId)
    {
        $view = $this->viewPrefix . "quotes/approval_modal";
        $voucher = $this->fdModel->getQuoteById($voucherId);

        $data = [
            "voucherId" => $voucherId,
            "voucher" => $voucher,
            "adminLink" => $this->adminLink
        ];
        return $this->render($view, $data);
    }

    /**
     * Get dispatch content (HTMX - loads after modal opens)
     */
    public function getApprovalContent($voucherId)
    {
        if (!auth()->user()->can("quotes.edit")) {
            return $this->response->setJSON(["error" => "Not authorized"]);
        }

        sleep(10);

        // Get quote details
        $details = $this->quoteService->getQuoteDetailsById($voucherId);
        $voucher = $details["quote"];

        if (!$voucher) {
            return $this->response->setBody(
                '<div class="alert alert-danger">Proforma Invoice not found.</div>'
            );
        }

        if ($voucher->type !== 'quote') {
            return $this->response->setBody(
                '<div class="alert alert-danger">Not a valid quote.</div>'
            );
        }

        $offerLabel = $this->fdModel->getOfferValidityLabel(esc($voucher->offer_validity));
        $deliveryTimeLabel = $this->fdModel->getDeliveryTimeLabel(esc($voucher->delivery_time));
        $paymentMethodLabel = $this->fdModel->getPaymentMethodLabel(esc($voucher->payment_method));
        $warrantyPeriodLabel = $this->fdModel->getWarrantyPeriodLabel(esc($voucher->warranty_period));

        $view = $this->viewPrefix . "quotes/_approval_content";
        $data = array_merge(
            $this->commonData,
            [
            'hash_id' => $voucher->hash_id,
            "voucher" => $voucher,
            "offerLabel" => $offerLabel,
            "deliveryTimeLabel" => $deliveryTimeLabel,
            "paymentMethodLabel" => $paymentMethodLabel,
            "warrantyPeriodLabel" => $warrantyPeriodLabel,
            'items' => $details['items'],
            'agent' => $details['agent'],
            'approver' => $details['approver'],
            'client' => $details['client'],
        ]
        );

        return $this->render($view, $data);
    }


    /**
     * Process approval or approval request for quote
     */
    public function processApproval(): ResponseInterface
    {
        $hashId = $this->request->getPost('hash_id');
        $action = $this->request->getPost('action') ?? 'request';
        $userId = auth()->id();

        if (empty($hashId)) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', 'Invalid hash ID.'));
        }

        if ($action === 'approve') {
            if (!$this->permissionService->canApprove($userId)) {
                return $this->response
                    ->setStatusCode(200)
                    ->setBody(alert('danger', 'Not authorized to approve.'));
            }
            $status = QuoteStatus::APPROVED;
        } elseif ($action === 'request') {
            $status = QuoteStatus::PENDING;
        } elseif ($action === 'return_to_draft') {
            $status = QuoteStatus::DRAFT;
        } else {
            $status = QuoteStatus::PENDING;
        }

        $result = $this->quoteService->updateStatus($hashId, $status, $userId);

        if (!$result['success']) {
            return $this->response
                ->setStatusCode(200)
                ->setBody(alert('danger', $result['message']));
        }

        session()->setFlashdata('primary', $result['message']);

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'show/' . $hashId)
            ->setJSON(['success' => true]);

    }



    /**
     * Client autocomplete
     */
    public function clientAutocomplete(): ResponseInterface
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $userId = auth()->id();
        $searchTerm = $this->request->getGet('term');
        $isAdmin = $this->permissionService->hasPermission(
            $userId,
            'quotes.all_access',
        );

        $clients = $this->quoteService->searchClients(
            $searchTerm,
            $userId,
            $isAdmin,
        );

        $data = [];
        foreach ($clients as $client) {
            $data[] = [
                'id' => $client->id,
                'value' => mb_strtoupper(trim($client->title)),
                'title' =>
                    mb_strtoupper(trim($client->title)),
                'tin' => $client->tin ?? '',
                'phone' => $client->phone ?? '',
            ];
        }

        return $this->response->setJSON($data);
    }

    /**
     * Item autocomplete
     */
    public function itemAutocomplete(): ResponseInterface
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $searchTerm = $this->request->getGet('term');
        $items = $this->quoteService->searchItems($searchTerm);

        return $this->response->setJSON($items);
    }

    /**
     * Item autocomplete two - for detailed item lookup
     */
    public function itemAutocompleteTwo(): ResponseInterface
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $searchTerm = $this->request->getGet('userid');
        $itemData = $this->quoteService->getItemByCode($searchTerm);

        return $this->response->setJSON($itemData);
    }

    /**
     * Get proforma attachments
     */
    private function getProformaAttachments(): array
    {
        $attachments = [];

        try {
            $documentsSettingsService = new DocumentsSettingsService();
            $usedOnProforma = $documentsSettingsService->get(
                'is_used_on_proforma',
            );

            if (!empty($usedOnProforma)) {
                $documentTypeModel = new DocumentTypeModel();
                $selectedTypes = $documentTypeModel
                    ->whereIn('hash_id', $usedOnProforma)
                    ->findAll();

                if (!empty($selectedTypes)) {
                    $companyModel = model(
                        'App\Modules\Company\Models\CompanyModel',
                    );
                    $company = $companyModel->first();

                    if ($company) {
                        $documentsService = new DocumentsService();

                        foreach ($selectedTypes as $type) {
                            $docs = $documentsService->getDocumentsFor(
                                'company_informations',
                                (int) $company->id,
                                (int) $type->id,
                            );

                            if (!empty($docs)) {
                                $attachments = array_merge($attachments, $docs);
                            }
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message(
                'warning',
                'Failed to load proforma attachments: ' . $e->getMessage(),
            );
        }

        return $attachments;
    }
}
