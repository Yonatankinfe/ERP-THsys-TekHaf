<?php

namespace App\Modules\FinancialDocuments\Services;

use App\Modules\FinancialDocuments\Constants\QuoteStatus;
use Bonfire\Users\Models\UserModel;

class QuotePermissionService
{
    private UserModel $userModel;
    private array $userCache = [];

    public function __construct(UserModel $userModel)
    {
        $this->userModel = $userModel;
    }

    private function getUser(int $userId)
    {
        if (!array_key_exists($userId, $this->userCache)) {
            $this->userCache[$userId] = $this->userModel->find($userId);
        }
        return $this->userCache[$userId];
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission(int $userId, string $permission): bool
    {
        $user = $this->getUser($userId);
        if (!$user) {
            return false;
        }
        return $user->can($permission);
    }

    /**
     * Check if user can view quote
     */
    public function canView(int $userId, int $quoteUserId): bool
    {
        if (!$this->hasPermission($userId, 'quotes.view')) {
            return false;
        }

        if ($this->hasPermission($userId, 'quotes.all_access')) {
            return true;
        }

        return $userId === $quoteUserId;
    }

    /**
     * Check if user can list quotes
     */
    public function canList(int $userId): bool
    {
        return $this->hasPermission($userId, 'quotes.list');
    }

    /**
     * Check if user can create quote
     */
    public function canCreate(int $userId): bool
    {
        return $this->hasPermission($userId, 'quotes.create');
    }

    /**
     * Check if user can edit quote
     */
    public function canEdit(int $userId, object $quote): bool
    {

        if (!$userId || !$quote) {
            return false;
        }

        if (!$this->hasPermission($userId, 'quotes.edit')) {
            return false;
        }

        if ($this->hasPermission($userId, 'quotes.all_access')) {
            return true;
        }

        return $userId === (int) $quote->user_id &&
               $quote->approval_status === QuoteStatus::DRAFT;
    }

    /**
     * Check if user can delete quote
     */
    public function canDelete(int $userId, object $quote): bool
    {
        if (!$this->hasPermission($userId, 'quotes.delete')) {
            return false;
        }

        if ($this->hasPermission($userId, 'quotes.all_access')) {
            return true;
        }

        return $userId === (int) $quote->user_id &&
               $quote->approval_status === QuoteStatus::DRAFT;
    }

    /**
     * Check if user can approve quote
     */
    public function canApprove(int $userId): bool
    {
        return $this->hasPermission($userId, 'quotes.approve');
    }

    /**
     * Check if user can print quote
     */
    public function canPrint(int $userId): bool
    {
        return $this->hasPermission($userId, 'quotes.print');
    }

    /**
     * Check if user can export quote
     */
    public function canExport(int $userId): bool
    {
        return $this->hasPermission($userId, 'quotes.export');
    }
}
