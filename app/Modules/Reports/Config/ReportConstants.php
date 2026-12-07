<?php

declare(strict_types=1);

namespace App\Modules\Reports\Config;

/**
 * Report module system constants.
 *
 * Centralizes permissions, document types, categories, chart labels,
 * view names, and calculation periods.
 */
final class ReportConstants
{
    // Permissions
    public const PERMISSION_LIST     = 'reports.list';
    public const PERMISSION_VIEW_ALL = 'reports.viewAll';
    public const PERMISSION_EXPORT   = 'reports.export';

    // Revenue bases
    public const REVENUE_BASIS_HEADLINE = 'grand_total'; // incl. VAT
    public const REVENUE_BASIS_LINES    = 'line_total';  // quantity * unit_price, excl. VAT

    // Sales Engineer group in Bonfire/Shield
    public const GROUP_SALES_ENGINEER = 'salesrepresentative';

    // Filter & timezone defaults
    public const TIMEZONE             = 'Africa/Addis_Ababa';
    public const DEFAULT_RANGE_DAYS   = 90;
    public const MAX_RANGE_DAYS       = 366;
    public const GROUP_WEEK_THRESHOLD = 120;
    public const GROUP_MONTH_THRESHOLD = 400;
    public const CACHE_TTL_SECONDS    = 300;

    // Document types
    public const DOC_QUOTE                = 'quote';
    public const DOC_CASH_SALES_INVOICE   = 'cash_sales_invoice';
    public const DOC_CREDIT_SALES_INVOICE = 'credit_sales_invoice';
    public const SALES_DOC_TYPES          = [
        self::DOC_CASH_SALES_INVOICE,
        self::DOC_CREDIT_SALES_INVOICE,
    ];

    // Item categories
    public const ITEM_TRACTORS   = 'tractors';
    public const ITEM_IMPLEMENTS = 'implements';
    public const ITEM_SPAREPARTS = 'spareparts';

    // Chart column headers and series labels
    public const CHART_COL_DATE       = 'Date';
    public const CHART_LABEL_PROFORMA = 'Proforma amount';
    public const CHART_LABEL_SALES    = 'Sales amount';

    // View names
    public const VIEW_SNAPSHOT                   = 'snapshot';
    public const VIEW_EMPLOYEE_REPORT            = 'employee_report';
    public const VIEW_PROFORMA                   = 'proforma';
    public const VIEW_SALES                      = 'sales';
    public const VIEW_LEADS                      = 'partials/_leads';
    public const VIEW_LEADS_PAGE                 = 'leads';
    public const VIEW_TABLE                      = '_table';
    public const VIEW_WIDGET                     = 'widget';
    public const VIEW_CLIENTS_BY_REGION          = 'clients_by_region';
    public const VIEW_DETAILED_CLIENTS_BY_REGION = 'detailed_clients_by_region';

    // Period days
    public const DAYS_7  = 7;
    public const DAYS_30 = 30;
    public const DAYS_90 = 90;

    // Currency
    public const DEFAULT_CURRENCY = 'ETB';

    // Default query limits
    public const DEFAULT_ITEM_LIMIT          = 10;
    public const DEFAULT_STACKED_CHART_LIMIT = 10;

    private function __construct()
    {
        // Prevent direct instantiation
    }
}
