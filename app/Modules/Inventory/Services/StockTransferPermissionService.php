<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Constants\StockTransferStatus;
use Bonfire\Users\Models\UserModel;

class StockTransferPermissionService
{
    private UserModel $userModel;
    
    // Deprecated - kept for backward compatibility
    private array $adminGroups = [
        'admin', 'superadmin', 'procurement', 'procurement_manager',
        'general_manager', 'deputy_general_manager', 'store_keeper', 'store_controller'
    ];
    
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
     * @deprecated Use permission-based checks instead
     * Check if user has admin privileges (using group check)
     */
    public function isAdmin(int $userId): bool
    {
        $user = $this->userModel->find($userId);
        if (!$user) return false;
        
        return $user->inGroup(...$this->adminGroups);
    }
    
    /**
     * Check if user has full access (using permissions)
     */
    public function hasFullAccess(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.view_all') ||
               $this->hasPermission($userId, 'stocktransfers.edit_all') ||
               $this->hasPermission($userId, 'stocktransfers.delete_all') ||
               $this->hasPermission($userId, 'stocktransfers.reject') ||
               $this->hasPermission($userId, 'stocktransfers.approve');
    }
    
    /**
     * Check if user can view stock transfer voucher
     */
    public function canView(int $userId, int $stockTransferUserId): bool
    {
        if (!$this->hasPermission($userId, 'stocktransfers.view')) {
            return false;
        }
        
        // If user can view all stock transfer vouchers
        if ($this->hasPermission($userId, 'stocktransfers.view_all')) {
            return true;
        }
        
        // If no stock transfer voucher user ID (new stock transfer voucher), allow access
        if ($stockTransferUserId === 0) {
            return true;
        }
        
        // Otherwise, user can only view their own stock transfer vouchers
        return $userId === $stockTransferUserId;
    }
    
    /**
     * Check if user can list stock transfer vouchers
     */
    public function canList(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.list');
    }
    
    /**
     * Check if user can create stock transfer voucher
     */
    public function canCreate(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.create');
    }
    
    /**
     * Check if user can edit stock transfer voucher
     */
    public function canEdit(int $userId, object $stockTransfer): bool
    {
        if (!$this->hasPermission($userId, 'stocktransfers.edit')) {
            return false;
        }
        
        // If user can edit all stock transfer vouchers
        if ($this->hasPermission($userId, 'stocktransfers.edit_all')) {
            return true;
        }
        
        // Otherwise only their own draft stock transfer vouchers
        return $userId === (int) $stockTransfer->requested_by && 
               $stockTransfer->status === StockTransferStatus::DRAFT;
    }
    
    /**
     * Check if user can delete stock transfer voucher
     */
    public function canDelete(int $userId, object $stockTransfer): bool
    {
        if (!$this->hasPermission($userId, 'stocktransfers.delete')) {
            return false;
        }
        
        // If user can delete all stock transfer vouchers
        if ($this->hasPermission($userId, 'stocktransfers.delete_all')) {
            return true;
        }
        
        // Otherwise only their own draft/requested stock transfer vouchers
        return $userId === (int) $stockTransfer->requested_by && 
               in_array($stockTransfer->status, [
                   StockTransferStatus::DRAFT, 
                   StockTransferStatus::REQUESTED
               ]);
    }
    
    /**
     * Check if user can approve stock transfer voucher
     */
    public function canApprove(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.approve');
    }
    
    /**
     * Check if user can dispatch stock transfer voucher
     */
    public function canDispatch(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.dispatch');
    }

    /**
     * Check if user can receive stock transfer voucher
     */
    public function canReceive(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.receive');
    }  


    /**
     * Check if user can reject stock transfer voucher
     */
    public function canReject(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.reject');
    }

    
    /**
     * Check if user can print stock transfer voucher
     */
    public function canPrint(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.print');
    }
    
    /**
     * Check if user can export stock transfer voucher
     */
    public function canExport(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.export');
    }
    
    /**
     * Check if user can manage settings
     */
    public function canManageSettings(int $userId): bool
    {
        return $this->hasPermission($userId, 'stocktransfers.settings');
    }
}