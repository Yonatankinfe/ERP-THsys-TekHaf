<?php

namespace Tests\Modules\FinancialDocuments\Services;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Shield\Auth;
use CodeIgniter\Shield\Entities\User as ShieldUser;
use App\Modules\FinancialDocuments\Services\QuoteService;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\TaxRates\Models\TaxRatesModel;
use App\Modules\Hr\Models\EmployeesModel;
use Bonfire\Users\Models\UserModel;
use Config\Services;

class QuoteServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh   = true;
    protected $migrate   = false;
    protected $namespace = 'App';

    protected QuoteService $service;
    protected $fdModelMock;
    protected $fdItemModelMock;
    protected $clientModelMock;
    protected $userModelMock;
    protected $employeeModelMock;
    protected $itemModelMock;
    protected $taxRateModelMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock Shield's Auth so the auth() helper (return type Auth) works
        $mockUser = $this->createMock(ShieldUser::class);
        $mockUser->method('can')->willReturn(true);
        $mockUser->method('inGroup')->willReturn(true);

        $mockAuth = $this->createMock(Auth::class);
        $mockAuth->method('setAuthenticator')->willReturnSelf();
        $mockAuth->method('id')->willReturn(1);
        $mockAuth->method('user')->willReturn($mockUser);

        Services::injectMock('auth', $mockAuth);

        $this->fdModelMock      = $this->createMock(FinancialDocumentModel::class);
        $this->fdItemModelMock  = $this->createMock(FinancialDocumentItemModel::class);
        $this->clientModelMock  = $this->createMock(ClientModel::class);
        $this->userModelMock    = $this->createMock(UserModel::class);
        $this->employeeModelMock = $this->createMock(EmployeesModel::class);
        $this->itemModelMock    = $this->createMock(ItemModel::class);
        $this->taxRateModelMock = $this->createMock(TaxRatesModel::class);

        $this->service = new QuoteService(
            $this->fdModelMock,
            $this->fdItemModelMock,
            $this->clientModelMock,
            $this->userModelMock,
            $this->employeeModelMock,
            $this->itemModelMock,
            $this->taxRateModelMock
        );
    }

    protected function tearDown(): void
    {
        $db = \Config\Database::connect();
        while ($db->transDepth > 0) {
            $db->transRollback();
        }
        Services::resetSingle('auth');
        parent::tearDown();
    }

    public function testValidateAndSaveFailsOnValidation()
    {
        $result = $this->service->validateAndSave([]);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('errors', $result);
        $this->assertArrayHasKey('client_id', $result['errors']);
        $this->assertArrayHasKey('issue_date', $result['errors']);
    }

    public function testSaveQuoteReturnsErrorIfItemsEmpty()
    {
        // The guard runs before any DB access, so mocks are enough
        $result = $this->service->saveQuote([
            'client_id'      => 1,
            'issue_date'     => '2023-10-25',
            'offer_validity' => 10,
            'delivery_time'  => 'immediate',
            'payment_method' => 'bank_transfer',
            'items'          => [],
        ]);

        $this->assertFalse($result['success']);
        $this->assertEquals('At least one item is required.', $result['message']);
    }

    public function testSaveQuoteSuccessfullyCalculatesTotals()
    {
        $fdModel     = new FinancialDocumentModel();
        $fdItemModel = new FinancialDocumentItemModel();

        $service = new QuoteService(
            $fdModel,
            $fdItemModel,
            $this->clientModelMock,
            $this->userModelMock,
            $this->employeeModelMock,
            $this->itemModelMock,
            $this->taxRateModelMock
        );

        $clientId = (new ClientModel())
            ->skipValidation(true)
            ->protect(false)
            ->insert([
                'title'      => 'Test Client',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        $this->assertNotFalse($clientId, 'Client seed failed');

        $itemId = (new ItemModel())
            ->skipValidation(true)
            ->protect(false)
            ->insert([
                'title'      => 'Seed Item',
                'code'       => 'T-001',
                'price'      => 100,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        $this->assertNotFalse($itemId, 'Item seed failed');

        $data = [
            'client_id'      => $clientId,
            'issue_date'     => '2023-10-25',
            'offer_validity' => 10,
            'delivery_time'  => 'immediate',
            'payment_method' => 'bank_transfer',
            'items'          => [
                [
                    'item_id'          => $itemId,
                    'tax_rate_id'      => 1,
                    'item_description' => 'Item 1',
                    'quantity'         => 2,
                    'unit_price'       => 100,
                    'tax_rate'         => 0.15,
                    'line_amount'      => 200,
                    'line_tax_amount'  => 30,
                ],
                [
                    'item_id'          => $itemId,
                    'tax_rate_id'      => 1,
                    'item_description' => 'Item 2',
                    'quantity'         => 1,
                    'unit_price'       => 50,
                    'tax_rate'         => 0.15,
                    'line_amount'      => 50,
                    'line_tax_amount'  => 7.5,
                ],
            ],
        ];

        $result = $service->saveQuote($data);

        $this->assertTrue($result['success'], 'saveQuote failed: ' . ($result['message'] ?? ''));
        $this->assertGreaterThan(0, $result['quote_id']);

        $items = $fdItemModel->where('financial_document_id', $result['quote_id'])->findAll();
        $this->assertCount(2, $items);

        $savedQuote = $fdModel->find($result['quote_id']);
        $this->assertNotNull($savedQuote);
        $this->assertEquals(250, $savedQuote->sub_total_amount);
        $this->assertEquals(37.5, $savedQuote->tax_amount);
        $this->assertEquals(287.5, $savedQuote->grand_total_amount);
    }

    public function testUpdateStatusThrowsErrorOnInvalidTransition()
    {
        $hashId = 'test-hash';
        $newStatus = 'invalid_status';
        
        $mockQuote = new \stdClass();
        $mockQuote->id = 1;
        $mockQuote->approval_status = 'draft';
        
        $this->fdModelMock->method('getQuoteByHashId')
            ->with($hashId)
            ->willReturn($mockQuote);

        $result = $this->service->updateStatus($hashId, $newStatus);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Status transition from', $result['message']);
    }

    public function testUpdateStatusToApprovedSetsApprovedFields()
    {
        $hashId = 'test-hash';
        $newStatus = 'approved';
        $userId = 5;

        $mockQuote = new \stdClass();
        $mockQuote->id = 1;
        $mockQuote->approval_status = 'pending';

        $this->fdModelMock->method('getQuoteByHashId')
            ->with($hashId)
            ->willReturn($mockQuote);

        $this->fdModelMock->expects($this->once())
            ->method('update')
            ->with(
                $this->equalTo(1),
                $this->callback(function($updateData) use ($userId) {
                    return $updateData['approval_status'] === 'approved' 
                        && $updateData['approved_by'] === $userId
                        && isset($updateData['approved_at']);
                })
            )->willReturn(true);

        $result = $this->service->updateStatus($hashId, $newStatus, $userId);

        $this->assertTrue($result['success']);
    }

    public function testGenerateReferenceNumberLogic()
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('financial_document_number_tracker')) {
            $this->markTestSkipped('Tracker table missing — migration not applied.');
        }

        $ref = $this->service->generateReferenceNumber('quote');
        $this->assertStringStartsWith('PI-', $ref);
    }

    public function testSearchItemsReturnsTaxRateData()
    {
        $mockItem = new \stdClass();
        $mockItem->id = 10;
        $mockItem->title = 'Steel Rod';
        $mockItem->code = 'RM-10';
        $mockItem->price = 50;
        $mockItem->default_tax_rate_id = 2;

        $mockTax = new \stdClass();
        $mockTax->rate = 15;

        $this->itemModelMock->method('searchItems')
            ->with('Steel')
            ->willReturn([$mockItem]);

        $this->taxRateModelMock->method('find')
            ->with(2)
            ->willReturn($mockTax);

        $results = $this->service->searchItems('Steel');

        $this->assertCount(1, $results);
        $this->assertEquals('Steel Rod', $results[0]['title']);
        $this->assertEquals(0.15, $results[0]['tax_rate']);
    }
}