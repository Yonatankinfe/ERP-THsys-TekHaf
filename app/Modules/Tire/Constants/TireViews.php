<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** View locations used by the Tire controllers. */
final class TireViews
{
    /** Root namespace for Tire module views. */
    public const BASE_PATH = 'App\\Modules\\Tire\\Views\\';

    /** Filesystem path relative to APPPATH for Tire module assets. */
    public const ASSET_DIRECTORY = 'Modules/Tire/Views/assets/';

    /** Settings page view. */
    public const SETTINGS = self::BASE_PATH . 'settings\\tire_settings';

    /** Tire brand create and edit modal. */
    public const BRAND_FORM_MODAL = self::BASE_PATH . 'settings\\partials\\_brand_form_modal';

    /** Tire Master pages. */
    public const TIRE_MASTER_LIST  = self::BASE_PATH . 'tire_master\\list';
    public const TIRE_MASTER_RESULTS = self::BASE_PATH . 'tire_master\\_list_results';
    public const TIRE_MASTER_FORM  = self::BASE_PATH . 'tire_master\\form';
    public const TIRE_MASTER_SHOW  = self::BASE_PATH . 'tire_master\\show';
    public const TIRE_MASTER_QUICK_VIEW = self::BASE_PATH . 'tire_master\\_quick_view';
    public const TIRE_MASTER_FORM_SCRIPTS = self::BASE_PATH . 'tire_master\\_form_scripts';
    public const TIRE_MASTER_ACTIVITY_LOG = self::BASE_PATH . 'tire_master\\_activity_log';

    /** Tire assignment and vehicle card pages. */
    public const TIRE_ASSIGNMENT_LIST = self::BASE_PATH . 'tire_assignment\\list';
    public const TIRE_ASSIGNMENT_RESULTS = self::BASE_PATH . 'tire_assignment\\_list_results';
    public const TIRE_ASSIGNMENT_QUICK_VIEW = self::BASE_PATH . 'tire_assignment\\_quick_view';
    public const TIRE_ASSIGNMENT_SHOW = self::BASE_PATH . 'tire_assignment\\show';
    public const TIRE_ASSIGNMENT_MODAL = self::BASE_PATH . 'tire_assignment\\_assign_modal';
    public const TIRE_ASSIGNMENT_REMOVE_MODAL = self::BASE_PATH . 'tire_assignment\\_remove_modal';
    public const TIRE_VEHICLE_CARD = self::BASE_PATH . 'vehicle_tire_card\\show';
    public const TIRE_VEHICLE_CARD_QUICK_VIEW = self::BASE_PATH . 'vehicle_tire_card\\_quick_view';
    public const TIRE_ACTIVITY_LIST = self::BASE_PATH . 'tire_activity\\list';

    /** Driver daily check pages. */
    public const TIRE_DAILY_CHECK_LIST        = self::BASE_PATH . 'daily_check\\list';
    public const TIRE_DAILY_CHECK_FORM        = self::BASE_PATH . 'daily_check\\form';
    public const TIRE_DAILY_CHECK_SHOW        = self::BASE_PATH . 'daily_check\\show';
    public const TIRE_DAILY_CHECK_GRID_PARTIAL = self::BASE_PATH . 'daily_check\\_grid';

    /** Base path of the settings partial views. */
    public const PARTIALS = self::BASE_PATH . 'settings\\partials\\';
}
