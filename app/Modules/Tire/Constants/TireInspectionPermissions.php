<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Shield permissions for measured tire inspections and their approval gates. */
final class TireInspectionPermissions
{
    public const VIEW = 'tire.inspection.view';
    public const CREATE = 'tire.inspection.create';
    public const EDIT = 'tire.inspection.edit';
    public const SUBMIT = 'tire.inspection.submit';
    public const VERIFY = 'tire.inspection.verify';
    public const APPROVE = 'tire.inspection.approve';
    public const OVERRIDE = 'tire.inspection.override';
    public const VIEW_INSPECTED = 'tire.inspection.view_inspected';
    public const SUBMIT_FOR_APPROVAL = 'tire.inspection.submit_for_approval';
    public const REJECT_INSPECTED = 'tire.inspection.reject';

    private function __construct()
    {
    }
}
