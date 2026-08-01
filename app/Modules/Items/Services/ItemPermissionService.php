<?php

namespace App\Modules\Items\Services;

use Bonfire\Users\Models\UserModel;

class ItemPermissionService
{
    private UserModel $userModel;
    
    public function __construct(UserModel $userModel)
    {
        $this->userModel = $userModel;
    }
    
    /**
     * Check if user has specific permission
     */
    public function hasPermission(int $userId, string $permission): bool
    {
        $user = $this->userModel->find($userId);
        if (!$user) return false;
        
        return $user->can($permission);
    }
    
    /**
     * Check if user can view items
     */
    public function canView(int $userId, int $itemUserId): bool
    {
        if (!$this->hasPermission($userId, 'items.view')) {
            return false;
        }
        
        if ($this->hasPermission($userId, 'items.view_all')) {
            return true;
        }
        
        return $userId === $itemUserId;
    }
    
    /**
     * Check if user can list items
     */
    public function canList(int $userId): bool
    {
        return $this->hasPermission($userId, 'items.list');
    }
    
    /**
     * Check if user can create items
     */
    public function canCreate(int $userId): bool
    {
        return $this->hasPermission($userId, 'items.create');
    }
    
    /**
     * Check if user can edit items
     */
    public function canEdit(int $userId, object $item): bool
    {
        if (!$this->hasPermission($userId, 'items.edit')) {
            return false;
        }
        
        if ($this->hasPermission($userId, 'items.edit_all')) {
            return true;
        }
        
        return $userId === (int) $item->user_id;
    }
    
    /**
     * Check if user can delete items
     */
    public function canDelete(int $userId): bool
    {
        return $this->hasPermission($userId, 'items.delete');
    }
    
    /**
     * Check if user can import items
     */
    public function canImport(int $userId): bool
    {
        return $this->hasPermission($userId, 'items.import');
    }
    
    /**
     * Check if user can export items
     */
    public function canExport(int $userId): bool
    {
        return $this->hasPermission($userId, 'items.export');
    }
}