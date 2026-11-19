<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** View locations used by the Tire controllers. */
final class TireViews
{
    /** Settings page view. */
    public const SETTINGS = 'App\\Modules\\Tire\\Views\\settings\\tire_settings';

    /** Tire brand create and edit modal. */
    public const BRAND_FORM_MODAL = 'App\\Modules\\Tire\\Views\\settings\\partials\\_brand_form_modal';

    /** Tire Master pages. */
    public const TIRE_MASTER_LIST  = 'App\\Modules\\Tire\\Views\\tire_master\\list';
    public const TIRE_MASTER_RESULTS = 'App\\Modules\\Tire\\Views\\tire_master\\_list_results';
    public const TIRE_MASTER_FORM  = 'App\\Modules\\Tire\\Views\\tire_master\\form';
    public const TIRE_MASTER_SHOW  = 'App\\Modules\\Tire\\Views\\tire_master\\show';
    public const TIRE_MASTER_QUICK_VIEW = 'App\\Modules\\Tire\\Views\\tire_master\\_quick_view';

    /** Tire assignment and vehicle card pages. */
    public const TIRE_ASSIGNMENT_LIST = 'App\\Modules\\Tire\\Views\\tire_assignment\\list';
    public const TIRE_ASSIGNMENT_RESULTS = 'App\\Modules\\Tire\\Views\\tire_assignment\\_list_results';
    public const TIRE_ASSIGNMENT_QUICK_VIEW = 'App\\Modules\\Tire\\Views\\tire_assignment\\_quick_view';
    public const TIRE_ASSIGNMENT_SHOW = 'App\\Modules\\Tire\\Views\\tire_assignment\\show';
    public const TIRE_ASSIGNMENT_MODAL = 'App\\Modules\\Tire\\Views\\tire_assignment\\_assign_modal';
    public const TIRE_ASSIGNMENT_REMOVE_MODAL = 'App\\Modules\\Tire\\Views\\tire_assignment\\_remove_modal';
    public const TIRE_VEHICLE_CARD = 'App\\Modules\\Tire\\Views\\vehicle_tire_card\\show';
    public const TIRE_VEHICLE_CARD_QUICK_VIEW = 'App\\Modules\\Tire\\Views\\vehicle_tire_card\\_quick_view';
    public const TIRE_ACTIVITY_LIST = 'App\\Modules\\Tire\\Views\\tire_activity\\list';

    /** Driver daily check pages. */
    public const TIRE_DAILY_CHECK_LIST        = 'App\\Modules\\Tire\\Views\\daily_check\\list';
    public const TIRE_DAILY_CHECK_FORM        = 'App\\Modules\\Tire\\Views\\daily_check\\form';
    public const TIRE_DAILY_CHECK_SHOW        = 'App\\Modules\\Tire\\Views\\daily_check\\show';
    public const TIRE_DAILY_CHECK_GRID_PARTIAL = 'App\\Modules\\Tire\\Views\\daily_check\\_grid';

    /** Base path of the settings partial views. */
    public const PARTIALS = 'App\\Modules\\Tire\\Views\\settings\\partials\\';
}
