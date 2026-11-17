<?php

declare(strict_types=1);

namespace App\Modules\Clients\Services;

use App\Modules\Clients\Config\Constants;
use App\Modules\Clients\Entities\Client;

final class ClientPermissionService
{
    public function canList(): bool
    {
        return $this->can(Constants::PERM_LIST);
    }

    public function canCreate(): bool
    {
        return $this->can(Constants::PERM_CREATE);
    }

    public function canEdit(): bool
    {
        return $this->can(Constants::PERM_EDIT);
    }

    public function canDelete(): bool
    {
        return $this->can(Constants::PERM_DELETE);
    }

    public function canView(Client $client): bool
    {
        if (! $this->can(Constants::PERM_VIEW)) {
            return false;
        }

        $isOwner = (int) $client->user_id === (int) auth()->id();

        return $this->can(Constants::PERM_VIEW_ALL) 
            || $this->can(Constants::PERM_ALL_ACCESS) 
            || $isOwner 
            || $this->inGroup(Constants::GROUP_ADMIN, Constants::GROUP_SUPERADMIN, Constants::GROUP_MANAGER);
    }

    public function canEditClient(Client $client): bool
    {
        if (! $this->canEdit()) {
            return false;
        }

        $isOwner = (int) $client->user_id === (int) auth()->id();

        return $this->can(Constants::PERM_EDIT_ALL) 
            || $isOwner 
            || $this->inGroup(Constants::GROUP_ADMIN, Constants::GROUP_SUPERADMIN);
    }

    public function isSuperAdmin(): bool
    {
        return $this->inGroup(Constants::GROUP_SUPERADMIN);
    }

    public function isSalesRep(): bool
    {
        return $this->inGroup(Constants::GROUP_SALES_REP);
    }

    public function isPrivilegedUser(): bool
    {
        return $this->inGroup(
            'admin', 'superadmin', 'manager', 'general_manager',
            'general_management', 'marketing', 'marketing_manager',
            'senior_marketing_dev', 'customersupport', 'financemanager',
            'finance', 'senior_finance_officer', 'junior_finance_officer',
            'auditor',
        );
    }

    private function can(string $permission): bool
    {
        $user = auth()->user();
        return $user !== null && $user->can($permission);
    }

    private function inGroup(string ...$groups): bool
    {
        $user = auth()->user();
        return $user !== null && $user->inGroup(...$groups);
    }
}