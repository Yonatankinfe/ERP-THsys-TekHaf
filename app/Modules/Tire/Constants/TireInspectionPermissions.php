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

    private function __construct()
    {
    }
}
