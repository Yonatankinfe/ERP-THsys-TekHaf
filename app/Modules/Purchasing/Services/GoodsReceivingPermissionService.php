<?php
namespace App\Modules\Purchasing\Services;

use Bonfire\Users\Models\UserModel;
use App\Modules\Purchasing\Constants\GoodsReceivingStatus;

class GoodsReceivingPermissionService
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
     * Check if user can view GRV
     */
    public function canView(int $userId, int $grvUserId): bool
    {
        if (!$this->hasPermission($userId, 'goodsreceiving.view')) {
            return false;
        }
        
        // If user can view all GRVs
        if ($this->hasPermission($userId, 'goodsreceiving.view_all')) {
            return true;
        }
        
        // If no GRV user ID (new GRV), allow access
        if ($grvUserId === 0) {
            return true;
        }
        
        return $userId === $grvUserId;
    }
    
    /**
     * Check if user can list GRVs
     */
    public function canList(int $userId): bool
    {
        return $this->hasPermission($userId, 'goodsreceiving.list');
    }
    
    /**
     * Check if user can create GRV
     */
    public function canCreate(int $userId): bool
    {
        return $this->hasPermission($userId, 'goodsreceiving.create');
    }
    
    /**
     * Check if user can edit GRV
     */
    public function canEdit(int $userId, object $grv): bool
    {
        if (!$this->hasPermission($userId, 'goodsreceiving.edit')) {
            return false;
        }
        
        // If user can edit all GRVs
        if ($this->hasPermission($userId, 'goodsreceiving.edit_all')) {
            return true;
        }
        
        // Otherwise only their own draft/received GRVs
        return $userId === (int) $grv->created_by && 
               GoodsReceivingStatus::isEditable($grv->status);
    }
    
    /**
     * Check if user can delete GRV
     */
    public function canDelete(int $userId, object $grv): bool
    {
        if (!$this->hasPermission($userId, 'goodsreceiving.delete')) {
            return false;
        }
        
        // If user can delete all GRVs
        if ($this->hasPermission($userId, 'goodsreceiving.delete_all')) {
            return true;
        }
        
        // Otherwise only their own draft GRVs
        return $userId === (int) $grv->created_by && 
               $grv->status === GoodsReceivingStatus::DRAFT;
    }
    
    /**
     * Check if user can approve GRV
     */
    public function canApprove(int $userId): bool
    {
        return $this->hasPermission($userId, 'goodsreceiving.approve');
    }
    
    /**
     * Check if user can print GRV
     */
    public function canPrint(int $userId): bool
    {
        return $this->hasPermission($userId, 'goodsreceiving.print');
    }
    
    /**
     * Check if user can export GRV
     */
    public function canExport(int $userId): bool
    {
        return $this->hasPermission($userId, 'goodsreceiving.export');
    }
    
    /**
     * Check if user can manage settings
     */
    public function canManageSettings(int $userId): bool
    {
        return $this->hasPermission($userId, 'goodsreceiving.settings');
    }
}