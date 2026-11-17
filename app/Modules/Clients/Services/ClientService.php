<?php

declare(strict_types=1);

namespace App\Modules\Clients\Services;

use App\Modules\Clients\Config\Constants;
use App\Modules\Clients\Entities\Client;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Clients\Models\ClientInterestModel;
use App\Modules\Clients\Models\ClientFilter;
use App\Modules\Clients\Services\DTO\ServiceResult;
use App\Modules\Regions\Models\RegionsModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\PredefinedFeedback\Models\PredefinedFeedbackModel;
use App\Modules\StatusTracker\Models\StatusTrackerModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;
use Config\Database;
use Config\Services;

final class ClientService
{
    public function __construct(
        private readonly ClientModel $clientModel,
        private readonly ClientInterestModel $interestModel,
        private readonly UserModel $userModel,
        private readonly RegionsModel $regionsModel,
        private readonly StatusTrackerModel $statusTrackerModel,
        private readonly FinancialDocumentModel $financialDocModel,
        private readonly ClientPermissionService $permissions,
    ) {
    }

    // =========================================================================
    // Form Data
    // =========================================================================

    public function buildCreateFormData(): array
    {
        return [
            'client' => new Client(),
            'hash_id' => $this->generateUniqueHashId(),
            'regions' => $this->regionsModel->orderBy('title', 'asc')->findAll(),
            'isSuperAdmin' => $this->permissions->isSuperAdmin(),
        ];
    }

    public function buildEditFormData(string $hashId): ?array
    {
        $client = $this->clientModel->where('hash_id', $hashId)->first();

        if ($client === null || ! $this->permissions->canEditClient($client)) {
            return null;
        }

        return [
            'client' => $client,
            'hash_id' => $client->hash_id ?: $this->generateUniqueHashId(),
            'regions' => $this->regionsModel->orderBy('title', 'asc')->findAll(),
            'isSuperAdmin' => $this->permissions->isSuperAdmin(),
        ];
    }

    // =========================================================================
    // Show / Detail
    // =========================================================================

    public function buildDetailViewData(string $hashId): ?array
    {
        $client = $this->clientModel->where('hash_id', $hashId)->first();

        if ($client === null || ! $this->permissions->canView($client)) {
            return null;
        }

        $agent = $this->userModel->find($client->user_id);
        $region = $this->regionsModel->find($client->region_id);

        return [
            'hash_id' => $client->hash_id,
            'client' => $client,
            'agent' => $agent,
            'regionTitle' => $region ? $region->title : 'Not encoded',
            'interests' => $this->interestModel->getInterestsByClientId((int) $client->id),
            'statuses' => $this->statusTrackerModel->getStatusFollowUpByEntityId('client', (int) $client->id),
            'quotes' => $this->financialDocModel->getFinancialDocumentByClientId(Constants::DOC_TYPES_QUOTE, (int) $client->id),
            'sales' => $this->financialDocModel->getFinancialDocumentByClientId(Constants::DOC_TYPES_SALES, (int) $client->id),
            'proformasTotalAmountToDate' => $this->financialDocModel->sumFinancialDocumentByClientId(Constants::DOC_TYPES_QUOTE, (int) $client->id),
            'salesTotalAmountToDate' => $this->financialDocModel->sumFinancialDocumentByClientId(Constants::DOC_TYPES_SALES, (int) $client->id),
        ];
    }

    // =========================================================================
    // Save Logic
    // =========================================================================

    public function save(array $postData): ServiceResult
    {
        $clientId = $postData['id'] ?? null;
        $hashId = $postData['hash_id'] ?? null;
        
        $db = Database::connect();
        $db->transStart();

        $client = $clientId !== null ? $this->clientModel->find($clientId) : new Client();

        if ($client === null) {
            $db->transRollback();
            return ServiceResult::fail(Constants::ERR_NOT_FOUND, lang('Bonfire.resourceNotFound', [lang('Clients.client')]));
        }

        $isSalesPerson = $this->permissions->isSalesRep();

        // Handle Sales Person editing an existing client
        if ($clientId !== null && $isSalesPerson) {
            $customerStatus = $client->customer_status;
            $client->hash_id = $hashId ?: $this->generateUniqueHashId();
            
            // Strip restricted fields
            foreach (Constants::RESTRICTED_FIELDS_SALES_REP as $field) {
                unset($postData[$field]);
            }
            
            $client->fill($postData);
            
            if ($customerStatus === Constants::STATUS_CUSTOMER) {
                $result = $this->clientModel->updateClient($clientId, $postData);
            } else {
                // ONLY SAVE IF CHANGED
                $hasChanged = false;
                foreach ($this->clientModel->allowedFields as $field) {
                    if ($client->hasChanged($field)) {
                        $hasChanged = true;
                        break;
                    }
                }
                
                if ($hasChanged) {
                    $result = $this->clientModel->save($client);
                } else {
                    $result = true; // Nothing to save, treat as successful
                }
            }
            
            if (! $result) {
                $db->transRollback();
                return ServiceResult::fail(Constants::ERR_SAVE_FAILED, lang('Bonfire.resourceSaveFailed'));
            }
        } else {
            // Admin or new client flow
            $client->fill($postData);
            $client->hash_id = $hashId ?: $this->generateUniqueHashId();
            
            // Validate duplicate phones
            $phoneValues = [
                'phone' => trim((string) ($client->phone ?? '')),
                'phone2' => trim((string) ($client->phone2 ?? '')),
                'phone3' => trim((string) ($client->phone3 ?? '')),
            ];
            $nonEmptyPhones = array_filter($phoneValues, static fn ($v) => $v !== '');

            if (count($nonEmptyPhones) !== count(array_unique($nonEmptyPhones))) {
                $db->transRollback();
                return ServiceResult::fail(Constants::ERR_DUPLICATE_PHONE, lang('Clients.duplicateClientPhones'));
            }

            // Model + Meta validation
            $validation = Services::validation();
            $validation->setRules(
                array_merge(
                    $this->clientModel->validationRules,
                    $client->validationRules('meta')
                )
            );

            if (! $validation->run($client->toArray())) {
                $db->transRollback();
                return ServiceResult::fail(Constants::ERR_VALIDATION, 'Validation failed.', $validation->getErrors());
            }

            $hasChanged = false;
            foreach ($this->clientModel->allowedFields as $field) {
                if ($client->hasChanged($field)) {
                    $hasChanged = true;
                    break;
                }
            }

            if ($hasChanged) {
                $this->clientModel->save($client);
            }
        }

        if (! isset($client->id) || ! is_numeric($client->id)) {
            $client->id = $this->clientModel->getInsertID();
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return ServiceResult::fail(Constants::ERR_SAVE_FAILED, lang('Bonfire.resourceSaveFailed'));
        }

        return ServiceResult::ok(['hash_id' => $client->hash_id], lang('Bonfire.resourceSaved', [lang('Clients.client')]));
    }    

    // =========================================================================
    // Delete Logic
    // =========================================================================

    public function delete(int $clientId): ServiceResult
    {
        $client = $this->clientModel->find($clientId);
        if ($client === null) {
            return ServiceResult::fail(Constants::ERR_NOT_FOUND, lang('Bonfire.resourceNotFound', [lang('Clients.item')]));
        }

        if (! $this->clientModel->delete($client->id)) {
            return ServiceResult::fail(Constants::ERR_SAVE_FAILED, lang('Bonfire.unknownError'));
        }

        return ServiceResult::ok(null, lang('Bonfire.resourceDeleted', [lang('Clients.client')]));
    }

    public function deleteBatch(array $ids): ServiceResult
    {
        if (empty($ids)) {
            return ServiceResult::fail(Constants::ERR_VALIDATION, lang('Bonfire.resourcesNotSelected', [lang('Clients.client')]));
        }

        if (! $this->clientModel->delete($ids)) {
            return ServiceResult::fail(Constants::ERR_SAVE_FAILED, lang('Bonfire.unknownError'));
        }

        return ServiceResult::ok(null, lang('Bonfire.resourcesDeleted', [lang('Clients.client')]));
    }

    // =========================================================================
    // Interests & Follow-ups
    // =========================================================================

    public function buildInterestFormData(string $hashId): ?array
    {
        $client = $this->clientModel->where('hash_id', $hashId)->first();

        if ($client === null || ! $this->permissions->canEditClient($client)) {
            return null;
        }

        return [
            'client' => $client,
            'hash_id' => $client->hash_id ?: $this->generateUniqueHashId(),
            'items' => (new ItemModel())->orderBy('title', 'asc')->findAll(),
            'interestLevels' => getInterestLevels(),
        ];
    }

    public function saveInterest(array $postData): ServiceResult
    {
        $userId = (int) auth()->id();
        $clientId = $postData['client_id'] ?? null;
        $itemId = $postData['item_id'] ?? null;
        
        if ($this->interestModel->countInterestsForUser($userId, $clientId, $itemId) > 0) {
            return ServiceResult::fail(Constants::ERR_INTEREST_EXISTS, 'This client is already interested in this item for the given agent.');
        }

        $this->interestModel->insert([
            'user_id' => $userId,
            'item_id' => $itemId,
            'client_id' => $clientId,
            'quantity' => $postData['quantity'],
            'interest_level' => $postData['interest_level'],
            'notes' => $postData['notes'] ?? null,
        ]);

        return ServiceResult::ok(null, lang('Bonfire.resourceSaved', ['customer item interest']));
    }

    public function buildStatusFollowUpFormData(string $hashId): ?array
    {
        $client = $this->clientModel->where('hash_id', $hashId)->first();

        if ($client === null || ! $this->permissions->canEditClient($client)) {
            return null;
        }

        $predefinedFeedbackModel = new PredefinedFeedbackModel();
        $feedbacks = $predefinedFeedbackModel->where('event', 'postsales')->orderBy('feedback_text', 'asc')->findAll();

        return [
            'client' => $client,
            'hash_id' => $client->hash_id ?: $this->generateUniqueHashId(),
            'predefinedFeedbacks' => $feedbacks,
        ];
    }

    public function saveStatusFollowUp(array $postData): ServiceResult
    {
        $userId = (int) auth()->id();
        
        $data = [
            'user_id' => $userId,
            'feedback_id' => $postData['feedback_id'],
            'status' => $postData['status'],
            'priority' => $postData['priority'],
            'notes' => $postData['notes'] ?? null,
            'entity_type' => $postData['entity_type'] ?? 'client',
            'entity_id' => $postData['entity_id'] ?? $postData['client_id'],
            'follow_up_date' => $postData['follow_up_date'] ?? null,
            'next_follow_up_date' => $postData['next_follow_up_date'],
            'created_by' => $userId,
            'updated_by' => $userId,
        ];

        $this->statusTrackerModel->insert($data);

        return ServiceResult::ok(null, lang('Bonfire.resourceSaved', ['customer status follow-up']));
    }

    // =========================================================================
    // Dashboard / Listing Logic
    // =========================================================================

    public function getListData(array $filters): array
    {
        $userId = (int) auth()->id();
        $user = $this->userModel->find($userId);
        
        $isPrivilegedUser = $this->permissions->isPrivilegedUser();

        $clientFilter = new ClientFilter();
        if (! $isPrivilegedUser) {
            $clientFilter->where('user_id', $userId);
        }
        $clients = $clientFilter->filter($filters)->findAll();

        return [
            'client' => $clients,
            'salesRepFirstName' => $isPrivilegedUser ? 0 : esc($user->first_name),
            'salesRepLastName'  => $isPrivilegedUser ? 0 : esc($user->last_name),
            'groups' => $this->getCachedGroups(),
            'itsMe'  => $this->permissions->canList() && $userId > 0,
            'regions' => $this->getCachedRegions(),
            'filters' => $filters,
            'agents' => $this->getCachedAgents(),
        ];
    }

    public function getFollowedUpListData(array $filters): array
    {
        $userId = (int) auth()->id();
        $user = $this->userModel->find($userId);
        $hasAllAccess = $user->inGroup(...Constants::FOLLOWED_ALL_ACCESS_GROUPS);

        $rows = $hasAllAccess
            ? $this->statusTrackerModel->getFollowedUp('client', $userId, $filters)
            : $this->statusTrackerModel->getFollowedUpByAgent('client', $userId, $filters);

        $rows = $rows ?: [];

        // Strip invoiced clients for sales reps
        if ($rows && $this->permissions->isSalesRep()) {
            $ids = array_filter(array_column($rows, 'id'));
            $invoiced = $this->financialDocModel->getClientIdsWithDocuments(Constants::DOC_TYPES_SALES, array_unique($ids));
            
            $rows = array_values(array_filter($rows, static fn($r) => empty($r->id) || !isset($invoiced[(int) $r->id])));
        }

        return [
            'salesRepFirstName' => $hasAllAccess ? 0 : esc($user->first_name),
            'salesRepLastName'  => $hasAllAccess ? 0 : esc($user->last_name),
            'groups' => $this->getCachedGroups(),
            'itsMe' => $this->permissions->canList() && $userId > 0,
            'customersFollowedUp' => $rows,
            'filters' => $filters,
            'agents' => $this->getCachedAgents(),
        ];
    }

    public function getUnFollowedListData(array $filters): array
    {
        $userId = (int) auth()->id();
        $user = $this->userModel->find($userId);
        $hasAllAccess = $user->inGroup(...Constants::UNFOLLOWED_ALL_ACCESS_GROUPS);

        $rows = $hasAllAccess
            ? $this->statusTrackerModel->getCustomersWithoutFollowUp('client', $userId, $filters)
            : $this->statusTrackerModel->getCustomersNotFollowedUpByAgent($userId, $filters);

        return [
            'salesRepFirstName' => $hasAllAccess ? 0 : esc($user->first_name),
            'salesRepLastName'  => $hasAllAccess ? 0 : esc($user->last_name),
            'groups' => $this->getCachedGroups(),
            'itsMe' => $this->permissions->canList() && $userId > 0,
            'customersNotFollowedUp' => $rows ?: [],
            'filters' => $filters,
            'agents' => $this->getCachedAgents(),
            'regions' => $this->getCachedRegions(),
        ];
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    public function generateUniqueHashId(): string
    {
        return bin2hex(random_bytes(9));
    }

    private function getCachedGroups(): array
    {
        return cache()->remember(Constants::CACHE_KEY_GROUPS, Constants::CACHE_TTL, function () {
            $groups = setting('AuthGroups.groups');
            asort($groups);
            return $groups;
        });
    }

    private function getCachedAgents(): array
    {
        return cache()->remember(Constants::CACHE_KEY_AGENTS, Constants::CACHE_TTL, function () {
            return $this->userModel
                ->select('users.*')
                ->join('clients', 'clients.user_id = users.id', 'inner')
                ->where('clients.user_id >', 0)
                ->groupBy('users.id')
                ->orderBy('users.first_name', 'asc')
                ->findAll();
        });
    }

    private function getCachedRegions(): array
    {
        return cache()->remember(Constants::CACHE_KEY_REGIONS, Constants::CACHE_TTL, function () {
            return $this->regionsModel->orderBy('title', 'asc')->findAll();
        });
    }
}