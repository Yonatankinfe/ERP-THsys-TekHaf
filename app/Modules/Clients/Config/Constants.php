<?php

declare(strict_types=1);

namespace App\Modules\Clients\Config;

final class Constants
{
    // -------------------------------------------------------------------------
    // Permissions
    // -------------------------------------------------------------------------
    public const PERM_LIST        = 'clients.list';
    public const PERM_ALL_ACCESS  = 'clients.all_access';
    public const PERM_VIEW        = 'clients.view';
    public const PERM_VIEW_ALL    = 'clients.view_all';
    public const PERM_CREATE      = 'clients.create';
    public const PERM_EDIT        = 'clients.edit';
    public const PERM_EDIT_ALL    = 'clients.edit_all';
    public const PERM_DELETE      = 'clients.delete';
    public const PERM_SETTINGS    = 'clients.settings';

    // -------------------------------------------------------------------------
    // Roles / Groups
    // -------------------------------------------------------------------------
    public const GROUP_ADMIN      = 'admin';
    public const GROUP_SUPERADMIN = 'superadmin';
    public const GROUP_MANAGER    = 'manager';
    public const GROUP_SALES_REP  = 'salesrepresentative';

    // -------------------------------------------------------------------------
    // Follow-up View Groups
    // -------------------------------------------------------------------------
    public const FOLLOWED_VIEW_GROUPS = [
        self::GROUP_ADMIN, self::GROUP_SUPERADMIN, self::GROUP_MANAGER, 
        'general_manager', 'general_management', 'marketing', 
        'customersupport', 'auditor',
    ];

    public const FOLLOWED_ALL_ACCESS_GROUPS = [
        self::GROUP_ADMIN, self::GROUP_SUPERADMIN, self::GROUP_MANAGER, 
        'general_manager', 'general_management', 'marketing', 
        'customersupport', 'after_sales', 'auditor',
    ];

    public const UNFOLLOWED_ALL_ACCESS_GROUPS = [
        self::GROUP_ADMIN, self::GROUP_SUPERADMIN, self::GROUP_MANAGER, 
        'general_manager', 'general_management', 'marketing', 
        'customersupport', 'auditor',
    ];

    // -------------------------------------------------------------------------
    // Client Properties
    // -------------------------------------------------------------------------
    public const STATUS_CUSTOMER = 'customer';
    public const STATUS_LEAD     = 'lead';
    
    public const RESTRICTED_FIELDS_SALES_REP = ['title', 'phone'];

    // -------------------------------------------------------------------------
    // Document Types
    // -------------------------------------------------------------------------
    public const DOC_TYPES_QUOTE = ['quote'];
    public const DOC_TYPES_SALES = ['cash_sales_invoice', 'credit_sales_invoice'];

    // -------------------------------------------------------------------------
    // Cache Keys
    // -------------------------------------------------------------------------
    public const CACHE_KEY_GROUPS = 'auth_groups_sorted';
    public const CACHE_KEY_AGENTS = 'client_list_agents';
    public const CACHE_KEY_REGIONS = 'client_list_regions';
    public const CACHE_TTL = 300;

    // -------------------------------------------------------------------------
    // Error Codes
    // -------------------------------------------------------------------------
    public const ERR_NOT_FOUND     = 'client_not_found';
    public const ERR_UNAUTHORIZED  = 'client_unauthorized';
    public const ERR_DUPLICATE_PHONE = 'client_duplicate_phone';
    public const ERR_VALIDATION    = 'client_validation_failed';
    public const ERR_SAVE_FAILED   = 'client_save_failed';
    
    public const ERR_INTEREST_EXISTS = 'client_interest_exists';
}