<?php

return [
    'pageTitle' => 'Inventory reports',
    'page' => 'page',
    'pages' => 'pages',
    'pagesAccusative' => 'pages',
    'newPage' => 'New Page',
    'editPage' => 'Edit Page',
    'pageWasDeleted' => 'This page was deleted',
    'restorePage' => 'Restore page?',
    'title' => 'Title',
    'urlSlug' => 'URL Slug',
    'content' => 'Content',
    'category' => 'Category',
    'savePage' => 'Save Page',
    'deleteSelected' => 'Delete Selected',
    'id' => 'ID',
    'excerpt' => 'Excerpt',
    'updated' => 'Updated',
    'pagesClassByCat' => 'Pages classified by category',
    // filter
    'headingCategory' => 'Category',
    'headingCreated' => 'Created',

    //
    'month' => 'Month',
    'status' => 'Status',
    'totalCost' => 'Total cost',

    // label
    'labelDay' => 'day',
    'labelDays' => 'days',
    'labelWeek' => 'week',
    'labelWeeks' => 'weeks',
    'labelMonth' => 'month',
    'labelMonths' => 'months',
    'labelYear' => 'year',
    'labelAnyTime' => 'at any time',
    'labelArticles' => 'Articles',
    'labelPages' => 'Pages',
    'labelNews' => 'News',
    'labelArticle' => 'Article',
    'labelPage' => 'Page',
    'labelNewsSingle' => 'News',
    'labelToday' => 'Today',
    'labelPast7Days' => 'Past 7 days',
    'labelPast30Days' => 'Past 30 days',
    'labelPast60Days' => 'Past 60 days',
    'labelPast90Days' => 'Past 90 days',
    'labelPast3Months' => 'Past 3 months',
    'recycler' => [
        'label' => 'Pages',
        'columns' => [
            'id' => 'ID',
            'title' => 'Title',
            'excerpt' => 'Excerpt',
            'deleted_at' => 'Deleted at',
        ],
    ],

    // General
    'verticalBar' => '|',
    'generateReport' => 'Generate report',
    'customRange' => 'Custom range',
    'maintenanceCostsOverTime' => 'Maintenance costs over time',
    'numberOfMaintenanceRequestsOverTime' =>
        'Number of maintenance requests over time',
    'vehicleDowntimeHoursOverTime' => 'Vehicle downtime hours over time',
    'top5VehiclesByMaintenanceCost' => 'Top 5 vehicles by maintenance cost',
    'top5MechanicsByCompletedRequests' =>
        'Top 5 mechanics by completed requests',
    'maintenanceStatusDistribution' => 'Maintenance status distribution',
    'maintenanceCostDistributionByVehicleType' =>
        'Maintenance cost distribution by vehicle type',
    'maintenanceCostDistributionByOwnerType' =>
        'Maintenance cost distribution by owner type',
    'partsCostVsLaborCostPercentage' => 'Parts cost vs. labor cost percentage',
    'partsCostVsServicesCostPercentage' =>
        'Parts cost vs. services cost percentage',
    'detailedVehicleMaintenanceHistory' =>
        'Detailed vehicle maintenance history',
    'currentOpenMaintenanceRequests' => 'Current open maintenance requests',
    'overdueMaintenanceRequests' => 'Overdue maintenance requests',
    'monthlyMaintenanceCosts' => 'Monthly maintenance costs',
    'totalCostForServiceAndPartsOverTime' =>
        'Total cost for service and parts over time',
    'numberOfRequests' => 'Number of requests',
    'mechanic' => 'Mechanic',
    'vehicle' => 'Vehicle',
    'completedRequests' => 'Completed requests',
    'maintenanceCost' => 'Maintenance cost',
    'totalHoursVehiclesWereUnavailableDueToMaintenance' =>
        'Total hours vehicles were unavailable due to maintenance',
    'totalDowntimeHours' => 'Total downtime hours',
    'totalServicesAndPartsCostsForMostExpensiveVehicles' =>
        'Total services and parts costs for most expensive vehicles',
    'totalMaintenanceCost' => 'Total maintenance cost',
    'maintenanceCostDistributionByMechanic' =>
        'Maintenance cost distribution by mechanic',
    'maintenanceCostDistributionByMaintenanceStatusByCost' =>
        'Maintenance cost distribution by status (by cost)',
    'maintenanceCostDistributionByVehicleAgeGroupByYear' =>
        'Maint. cost distribution by vehicle age group',
    'ageGroup' => 'Age group',
    'noData' => 'No data',

    // 
    'detailedVehicleHistoryTitle' => 'Detailed vehicle maintenance history',
    'startDateLabel' => 'Start date:',
    'endDateLabel' => 'End date:',
    'plateNumberLabel' => 'Plate number (optional):',
    'plateNumberPlaceholder' => 'e.g., AB1234',
    'applyFilterButton' => 'Apply filter',
    'noDetailedHistoryFound' =>
        'No detailed maintenance history found for the selected filters.',

    // Table headers
    'tableHeaderPlateNumber' => 'Plate number',
    'tableHeaderBrand' => 'Brand',
    'tableHeaderModel' => 'Model',
    'tableHeaderYear' => 'Year',
    'tableHeaderRequestOrderNum' => 'Order #',
    'tableHeaderRequestOrderNum2' => 'Order #',
    'tableHeaderRequestDate' => 'Req. date',
    'tableHeaderProblemDesc' => 'Problem desc.',
    'tableHeaderRequestStatus' => 'Req. status',
    'tableHeaderRequestStartDate' => 'Req. start date',
    'tableHeaderRequestEndDate' => 'Req. end date',
    'tableHeaderAssignedMechanic' => 'Assigned mechanic',
    'tableHeaderActivityType' => 'Activity type',
    'tableHeaderActivityDate' => 'Activity date',
    'tableHeaderActivityDesc' => 'Activity desc.',
    'tableHeaderPartName' => 'Part name',
    'tableHeaderPartNumber' => 'Part number',
    'tableHeaderQuantity' => 'Qty',
    'tableHeaderUnitCost' => 'Unit cost',
    'tableHeaderTotalAmount' => 'Total amt.',
    'tableHeaderCompletedBy' => 'Completed by',
    'tableHeaderNotes' => 'Notes',

    // Default values/placeholders for table cells
    'notApplicable' => 'N/A',
    'notAvailable' => '-',
    'unassigned' => 'Unassigned',
    'zeroQuantity' => '0',
    'openRequestsTitle' => 'Current open maintenance requests',
    'assignedMechanicLabel' => 'Assigned mechanic:',
    'allMechanics' => 'All mechanics',
    'noOpenRequestsFound' => 'No open maintenance requests found for the selected filters.',
    'searchPlaceholder' => 'Search...', // Add this if you haven't already for DataTables search

    // New table headers for this report
    'tableHeaderRequestType' => 'Request type',
    'tableHeaderRequestSeverity' => 'Severity',
    'tableHeaderRequestCreatedAt' => 'Created at',
    'tableHeaderReportedBy' => 'Reported by',

    'overdueRequestsTitle' => 'Overdue Maintenance Requests',
    'noOverdueRequestsFound' => 'No overdue maintenance requests found for the selected filters.',

    // Items module
    'tableHeaderItemCode' => 'Item code',
    'tableHeaderItemName' => 'Item name',

    'tableHeaderCategory' => 'Category',
    'tableHeaderCurrentStock' => 'Current stock',
    'tableHeaderMinimumStock' => 'Min stock',
    'tableHeaderWeightedAverageCost' => 'Weighted average cost (ETB)',
    'tableHeaderWeightedAverageCostWithNoETB' => 'Weighted average cost',
    'tableHeaderSellingPrice' => 'Selling price (ETB)',
    'tableHeaderTotalValue' => 'Total value (ETB)',
    'tableHeaderLocation' => 'Location',
    'tableHeaderLastIncomingDate' => 'Last incoming date',
    'totalValueIssued' => 'Total value issued',
];
