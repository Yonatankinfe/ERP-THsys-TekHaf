<?php

declare(strict_types=1);

namespace App\Modules\Hr\Constants;

/**
 * Fixed leave workflow values shared across the HR module.
 */
final class LeaveConstants
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CEO_PENDING = 'ceo_pending';
    public const STATUS_HR_PENDING = 'hr_pending';
    public const STEP_APPROVAL = 'approval';
    public const EMPLOYMENT_STATUS_TERMINATED = 'terminated';
    public const BALANCE_STATUS_ACTIVE = 1;

    public const TYPE_ANNUAL = 'annual leave';
    public const TYPE_NAME_ANNUAL = 'Annual Leave';
    public const TYPE_CODE_ANNUAL = 'AN';
    public const TYPE_CODE_MORNING = 'ML';
    public const TYPE_CODE_MARRIAGE = 'MA';

    public const GROUP_SUPERADMIN = 'superadmin';
    public const GROUP_ADMIN = 'admin';
    public const GROUP_CEO = 'ceo';
    public const GROUP_HR_MANAGER = 'hr_manager';
    public const GROUP_GENERAL_MANAGER = 'general_manager';
    public const GROUP_HR_OFFICER = 'hr_officer';

    public const ACTIVITY_CREATED = 'created';
    public const ACTIVITY_UPDATED = 'updated';
    public const ACTIVITY_EDITED = 'edited';
    public const ACTIVITY_SUBMITTED = 'submitted';
    public const ACTIVITY_APPROVED = 'approved';
    public const ACTIVITY_REJECTED = 'rejected';
    public const ACTIVITY_BACK_TO_DRAFT = 'back_to_draft';

    public const PERMISSION_LIST = 'leaves.list';
    public const PERMISSION_CREATE = 'leaves.create';
    public const PERMISSION_EDIT = 'leaves.edit';
    public const PERMISSION_DELETE = 'leaves.delete';
    public const PERMISSION_ALL_ACCESS = 'leaves.all_access';
}
