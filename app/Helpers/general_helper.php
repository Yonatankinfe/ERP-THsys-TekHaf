<?php
use CodeIgniter\I18n\Time;

if (!function_exists("standardize_name")) {
    function standardize_name($name)
    {
        $name = ucwords(strtolower($name));
        return $name;
    }
}

if (!function_exists("getInterestLevels")) {
    /**
     * Returns an array of predefined interest levels.
     *
     * @return array
     */
    function getInterestLevels()
    {
        return [
            "0" => "No interest",
            "1" => "Low interest",
            "2" => "Medium interest",
            "3" => "High interest"
        ];
    }
}

if (!function_exists("getInterestLevelName")) {
    /**
     * Returns the name of a specific interest level by its code.
     *
     * @param string $levelCode
     * @return string|null
     */
    function getInterestLevelName($levelCode)
    {
        $levels = getInterestLevels();

        return $levels[$levelCode] ?? null;
    }
}

if (!function_exists("getFollowUpStatus")) {
    function getFollowUpStatus(string $nextFollowUpDate): string
    {
        $currentDate = date("Y-m-d");
        $oneWeekLater = date("Y-m-d", strtotime("+7 days"));

        if ($nextFollowUpDate < $currentDate) {
            return "<span class='badge rounded-pill bg-danger text-bg-danger px-3'>OVERDUE</span>";
        } elseif ($nextFollowUpDate <= $oneWeekLater) {
            return "<span class='badge rounded-pill bg-warning text-bg-warning px-3'>DUE SOON</span>";
        } else {
            return "<span class='badge rounded-pill bg-success text-bg-success px-3'>UPCOMING</span>";
        }
    }
}

if (!function_exists("getApprovalBadge")) {
    function getApprovalBadge(string $approvalStatus): string
    {
        // Define the badge classes for each status
        $badgeClasses = [
            "draft" => "bg-secondary text-bg-secondary",
            "requested" => "bg-info text-bg-info", // Added for Maintenance Flow
            "pending" => "bg-warning text-bg-warning",
            "pending_supervisor" => "bg-warning text-bg-warning",
            "pending_procurement" => "bg-primary text-bg-primary",
            "in_progress" => "bg-warning text-bg-warning", // Added for Maintenance Flow
            "ready_for_inspection" => "bg-info text-bg-info", // Added for Maintenance Flow
            "rework_required" => "bg-danger text-bg-danger", // Added for Maintenance Flow
            "approved" => "bg-success text-bg-success",
            "approved_by_procurement" => "bg-success text-bg-success",
            "completed" => "bg-success text-bg-success", // Added for Maintenance Flow
            "declined" => "bg-danger text-bg-danger",
            "rejected" => "bg-danger text-bg-danger",
            "cancelled" => "bg-danger text-bg-danger",
            "pending_inspection" => "bg-warning text-bg-warning",
            "inspected" => "bg-success text-bg-success",
            "posted" => "bg-success text-bg-success",
            "received" => "bg-primary text-bg-primary",
            "checked" => "bg-primary text-bg-primary"
        ];

        // Define settings for each status: [Class, Icon]
        $statusSettings = [
            "draft" => ["bg-secondary", "fas fa-edit"],
            "requested" => ["bg-info text-dark", "fas fa-file-medical"], // Added
            "pending" => ["bg-warning text-dark", "fas fa-clock"],
            "pending_supervisor" => [
                "bg-warning text-dark",
                "fas fa-user-check"
            ],
            "pending_procurement" => ["bg-primary", "fas fa-shopping-cart"],
            "pending_gm" => ["bg-info text-dark", "fas fa-user-tie"],
            "in_progress" => ["bg-warning text-dark", "fas fa-wrench"], // Added
            "ready_for_inspection" => ["bg-info text-dark", "fas fa-glasses"], // Added
            "rework_required" => ["bg-danger", "fas fa-tools"], // Added
            "approved" => ["bg-success", "fas fa-check-circle"],
            "completed" => ["bg-success", "fas fa-check-double"], // Added
            "converted_to_pr" => ["bg-info", "fas fa-exchange-alt"],
            "converted_to_po" => ["bg-info", "fas fa-file-invoice-dollar"],
            "issued" => ["bg-info", "fas fa-truck-loading"],
            "rejected" => ["bg-danger", "fas fa-times-circle"],
            "declined" => ["bg-danger", "fas fa-ban"],
            "received" => ["bg-primary", "fas fa-truck-arrow-right"],
            "checked" => ["bg-primary", "fas fa-check"],
            "cancelled" => ["bg-danger", "fas fa-ban"],
            "pending_inspection" => [
                "bg-warning text-dark",
                "fas fa-user-check"
            ],
            "inspected" => ["bg-success", "fas fa-check-circle"],
            "posted" => ["bg-success", "fas fa-check-circle"]
        ];

        // Fallback if status doesn't exist
        $setting = $statusSettings[$approvalStatus] ?? [
            "bg-secondary",
            "fas fa-question"
        ];

        $class = $setting[0];
        $icon = $setting[1];

        // Use your remove_underscore helper and make it readable
        $label = strtoupper(remove_underscore($approvalStatus));

        return "<span class='badge rounded-pill {$class} px-3'><i class='{$icon} me-1'></i> {$label}</span>";
    }
}

if (!function_exists("getMaintenanceRequestStatusBadge")) {
    function getMaintenanceRequestStatusBadge(string $status): string
    {
        // Define the badge classes for each status
        $badgeClasses = [
            "requested" => "bg-secondary text-bg-secondary",
            "Requested" => "bg-secondary text-bg-secondary",
            "in_progress" => "bg-warning text-dark",
            "In progress" => "bg-warning text-dark",
            "In Progress" => "bg-warning text-dark",
            "completed" => "bg-success text-bg-success",
            "Completed" => "bg-success text-bg-success",
            "cancelled" => "bg-danger text-bg-danger",
            "received" => "bg-info"
        ];

        // Get the class for the given status or fallback to 'bg-light'
        $badgeClass =
        $badgeClasses[$status] ?? "bg-secondary text-bg-secondary";

        // Return the formatted badge HTML
        return "<span class='badge rounded-pill px-3 " .
        $badgeClass .
        "'>" .
        mb_strtoupper($status) .
        "</span>";
    }
}

if (!function_exists("formatDecimal")) {
    /**
     * Format a number to two decimal places with commas as thousand separators.
     *
     * @param float|int $number The number to format.
     * @return string Formatted number.
     */
    function formatDecimal($number): string
    {
        return number_format((float) $number, 2, ".", ",");
    }
}

if (!function_exists("shorten_title")) {
    /**
     * Shortens a title to a specified length.
     *
     * @param string $title  The title to shorten.
     * @param int    $length The maximum allowed length of the title.
     * @return string The shortened title.
     */
    function shorten_title(string $title, int $length = 45): string
    {
        // Check if the title length exceeds the limit
        if (strlen($title) > $length) {
            return substr($title, 0, $length - 3) . "...";
        }

        return $title; // Return the title as is if within the limit
    }
}

if (!function_exists("short_number")) {
    /**
     * Converts a large number into a short format (e.g., 3M for 3 million).
     *
     * @param float|int $number The number to convert.
     * @param int $precision The decimal precision for rounding.
     * @return string
     */
    function short_number($number, $precision = 1): string
    {
        if ($number < 1000) {
            return (string) $number; // Return the number as is if less than 1000.
        }

        $units = ["", "K", "M", "B", "T"]; // Thousand, Million, Billion, Trillion.
        $power = floor(log($number, 1000));
        $unit = $units[$power] ?? "";

        $shortNumber = $number / 1000 ** $power;

        return round($shortNumber, $precision) . $unit;
    }
}

// Nicetime / humanize
if (!function_exists("custom_humanize")) {
    function custom_humanize($date)
    {
        if (!$date) {
            return "";
        }

        // Parse the date into a Time object
        $time = Time::parse($date);
        $humanized = $time->humanize();

        // Replace "in" for future dates with "from now"
        if (strpos($humanized, "in ") === 0) {
            $humanized = str_replace("in ", "", $humanized) . " from now";
        }

        return $humanized;
    }
}

if (!function_exists("humanize_date")) {
    function humanize_date($dateString)
    {
        if (empty($dateString)) {
            return "";
        }
        $time = new \CodeIgniter\I18n\Time($dateString);
        return $time->humanize();
    }
}

// 'pending','in_progress','completed','on_hold','failed'
if (!function_exists("getStatusType")) {
    /**
     * Returns an array of predefined interest levels.
     *
     * @return array
     */
    function getStatusType()
    {
        return [
            "pending" => "Pending",
            "in_progress" => "In progress",
            "completed" => "Completed",
            "on_hold" => "On hold",
            "failed" => "Failed"
        ];
    }
}

// 'pending','in_progress','completed','on_hold','failed'
if (!function_exists("getStatusTypeName")) {
    /**
     * Returns the name of a specific interest level by its code.
     *
     * @param string $levelCode
     * @return string|null
     */
    function getStatusTypeName($name)
    {
        $types = getStatusType();

        return $types[$name] ?? null;
    }
}

// 'requested','in_progress','completed','cancelled'
if (!function_exists("getMaintenanceStatusType")) {
    /**
     * Returns an array of predefined interest levels.
     *
     * @return array
     */
    function getMaintenanceStatusType()
    {
        return [
            "requested" => "requested",
            "in_progress" => "In progress",
            "completed" => "Completed",
            "cancelled" => "Cancelled"
        ];
    }
}

// 'requested','in_progress','completed','cancelled'
if (!function_exists("getMaintenanceStatusTypeName")) {
    /**
     * Returns the name of a specific interest level by its code.
     *
     * @param string $levelCode
     * @return string|null
     */
    function getMaintenanceStatusTypeName($name)
    {
        $types = getMaintenanceStatusType();

        return $types[$name] ?? null;
    }
}

// 'stock_item','non_stock_item','description_only'
if (!function_exists("getItemType")) {
    /**
     * Returns an array of item type.
     *
     * @return array
     */
    function getItemType()
    {
        return [
            "stock_item" => "Stock item",
            "non_stock_item" => "Non-stock item",
            "description_only" => "Description only"
        ];
    }
}

if (!function_exists("getItemTypeName")) {
    /**
     * Returns the name of a specific item type by its type name.
     *
     * @param string $name
     * @return string|null
     */
    function getItemTypeName($name)
    {
        $types = getItemType();

        return $types[$name] ?? null;
    }
}

if (!function_exists("remove_underscore")) {
    /**
     * Remove underscores and convert to proper case
     *
     * @param string $string The input string with underscores
     * @param bool $ucwords Whether to capitalize each word (default: true)
     * @return string Formatted string
     */
    function remove_underscore(?string $string, bool $ucwords = true): string
    {
        if (empty($string)) {
            return "";
        }

        $result = str_replace("_", " ", $string);

        return $ucwords ? ucwords($result) : $result;
    }
}

if (!function_exists("format_text")) {
    /**
     * Alternative function with more formatting options
     *
     * @param string $string The input string
     * @param string $replace Character to replace underscores with (default: space)
     * @param bool $capitalize Whether to capitalize words
     * @return string Formatted string
     */
    function format_text(
        ?string $string,
        string $replace = " ",
        bool $capitalize = true
    ): string {
        if (empty($string)) {
            return "";
        }

        $result = str_replace("_", $replace, $string);

        return $capitalize ? ucwords($result) : $result;
    }
}

/**
 * Display a value if the check value is not null/empty, otherwise show default
 * Supports both object and array access for display value
 *
 * @param mixed $check_value The value to check for null/empty condition
 * @param mixed $display_value The value (or array/object) to display if check passes
 * @param string $key The key/property to access if display_value is array/object
 * @param mixed $default The default value to display if check fails (default: 'N/A')
 *
 * @return mixed Returns display value if $check_value is not empty, otherwise $default
 */
if (!function_exists("display_if_not_null")) {
    function display_if_not_null(
        $check_value,
        $display_value,
        $key = null,
        $default = "N/A"
    ) {
        if (empty($check_value)) {
            return $default;
        }

        // If key is provided, access array or object
        if ($key !== null) {
            if (
                is_array($display_value) &&
                array_key_exists($key, $display_value)
            ) {
                return $display_value[$key];
            } elseif (
                is_object($display_value) &&
                property_exists($display_value, $key)
            ) {
                return $display_value->$key;
            }
            return $default;
        }

        return $display_value;
    }
}

/**
 * Formats a given timestamp string into a specific format.
 *
 * @param string|null $timestamp The timestamp to format.
 * @return string Returns the formatted date string, or 'N/A' if the timestamp is empty.
 */
if (!function_exists("format_timestamp")) {
    function format_timestamp(?string $timestamp = null): string
    {
        if (empty($timestamp)) {
            return "N/A";
        }

        return date("H:i - d-M-y", strtotime($timestamp));
    }
}

/**
 * Calculates the difference between two dates and formats it into a human-readable string.
 *
 * @param string $startDateString The start date (e.g., 'YYYY-MM-DD HH:MM:SS').
 * @param string $endDateString The end date (e.g., 'YYYY-MM-DD HH:MM:SS').
 * @return string The formatted duration string.
 */
if (!function_exists("formatDuration")) {
    function formatDuration(
        string $startDateString,
        string $endDateString
    ): string {
        // Check if dates are valid and non-empty
        if (
            empty($startDateString) ||
            empty($endDateString) ||
            $startDateString === "0000-00-00 00:00:00"
        ) {
            return "N/A";
        }

        try {
            $start = new \DateTime($startDateString);
            $end = new \DateTime($endDateString);

            if ($start > $end) {
                // Handle case where dates might be entered in reverse order
                $interval = $start->diff($end);
                $prefix = "Past Due by ";
            } else {
                $interval = $start->diff($end);
                $prefix = "";
            }

            // Extract components
            $parts = [];

            if ($interval->y > 0) {
                $parts[] =
                $interval->y . " year" . ($interval->y > 1 ? "s" : "");
            }
            if ($interval->m > 0) {
                $parts[] =
                $interval->m . " month" . ($interval->m > 1 ? "s" : "");
            }
            if ($interval->d > 0) {
                $parts[] =
                $interval->d . " day" . ($interval->d > 1 ? "s" : "");
            }

            // Only include hours if the duration is less than a day
            if (empty($parts) && $interval->h > 0) {
                $parts[] =
                $interval->h . " hour" . ($interval->h > 1 ? "s" : "");
            }

            if (empty($parts)) {
                // If no significant time found, return minutes/seconds
                if ($interval->h > 0) {
                    return $prefix .
                    $interval->h .
                    " hour" .
                    ($interval->h > 1 ? "s" : "");
                }
                if ($interval->i > 0) {
                    return $prefix .
                    $interval->i .
                    " minute" .
                    ($interval->i > 1 ? "s" : "");
                }
                return "Less than a minute";
            }

            // Format the output
            if (count($parts) > 1) {
                $last = array_pop($parts);
                $durationString = implode(", ", $parts) . " and " . $last;
            } else {
                $durationString = $parts[0];
            }

            return $prefix . $durationString;
        } catch (\Exception $e) {
            // Log the error and return a safe message
            log_message(
                "error",
                "Date calculation failed: " . $e->getMessage()
            );
            return "Invalid Date Format";
        }
    }
}

/**
 *
 */
if (!function_exists("renderStepper")) {
    function renderStepper($currentStatus, $type = "purchase_requisitions")
    {
        $workflows = [
            "proformas" => [
                "draft" => "Draft",
                "pending" => "Pending Supervisor",
                "approved" => "Approved"
            ],
            "sales_invoices" => [
                "draft" => "Draft",
                "pending" => "Pending",
                "approved" => "Approved"
            ],

            "store_requisitions" => [
                "draft" => "Draft",
                "pending_supervisor" => "Pending Supervisor",
                "pending_procurement" => "Pending Procurement",
                "pending_gm" => "Pending GM",
                "approved" => "Approved",
                "converted_to_pr" => "Converted to PR"
                //'rejected' => 'Rejected',
            ],

            "purchase_requisitions" => [
                "draft" => "Draft",
                "pending_procurement" => "Pending Procurement",
                "pending_gm" => "Pending GM",
                "approved" => "Approved",
                "converted_to_po" => "Converted to PO"
                //'rejected' => 'Rejected',
            ],

            "purchase_orders" => [
                "draft" => "Draft",
                "pending_procurement" => "Pending Procurement",
                "pending_gm" => "Pending GM",
                "approved" => "Approved"
                //'rejected' => 'Rejected',
            ],

            "goods_receiving" => [
                "draft" => "Draft",
                "received" => "Received",
                "checked" => "Checked",
                "approved" => "Approved"
            ],
            "store_issues" => [
                "draft" => "Draft",
                "pending" => "Pending",
                "approved" => "Approved",
                "issued" => "Issued"
            ],
            "stock_transfers" => [
                "draft" => "Draft",
                "requested" => "Pending Supervisor",
                "approved" => "Approved",
                "dispatched" => "Dispatched",
                "received" => "Received",
                "rejected" => "Rejected",
            ],


            "maintenance_request" => [
                "draft" => "Draft",
                "requested" => "Request",
                "in_progress" => " In Progress",
                //'ready_for_inspection' => 'Ready',
                //'rework_required' => 'Rework',
                //'in_progress_again' => 'In Progress (again)',
                //'ready_for_inspection_again' => 'Ready',
                "completed" => "Complete",
                "received" => "Received"
            ],

            "tire_requests" => [
                "draft" => "Draft",
                "pending" => "Pending inspection",
                "inspected" => "Inspected",
                "verified" => "Garage Head verified",
                "pending_approval" => "Pending approval",
                "pending_final_approval" => "Final approval",
            ]
        ];

        $steps = $workflows[$type] ?? $workflows["purchase_requisitions"];

        $currentStatus  = (string) $currentStatus;
        $terminalStates = ['rejected', 'cancelled', 'declined'];
        $isTerminal     = in_array($currentStatus, $terminalStates, true);

        $stepKeys     = array_keys($steps);
        $postApprovalTireStatuses = ['awaiting_procurement', 'approved', 'in_progress', 'completed'];
        $isPastTireStepper        = $type === 'tire_requests' && in_array($currentStatus, $postApprovalTireStatuses, true);
        $currentIndex             = $isTerminal ? false : ($isPastTireStepper ? count($stepKeys) : array_search($currentStatus, $stepKeys, true));

        // One <li>. $hint is read-only text for screen readers.
        $item = static function (string $class, string $label, string $icon = '', string $hint = '', bool $current = false): string {
            return '<li class="step' . ($class !== '' ? ' ' . $class : '') . '"'
                . ($current ? ' aria-current="step"' : '') . '>'
                . ($icon !== '' ? '<i class="fas ' . $icon . '" aria-hidden="true"></i>' : '')
                . '<span>' . esc($label) . '</span>'
                . ($hint !== '' ? '<span class="visually-hidden"> (' . $hint . ')</span>' : '')
                . '</li>';
        };

        $html = '<nav class="odoo-stepper-wrap" aria-label="Document status"><ol class="odoo-stepper">';

        $i = 0;
        foreach ($steps as $label) {
            if ($currentIndex !== false && $i < $currentIndex) {
                $html .= $item('completed', $label, 'fa-check', 'completed');
            } elseif ($currentIndex !== false && $i === $currentIndex) {
                $html .= $item('active', $label, '', 'current step', true);
            } else {
                $html .= $item('', $label);
            }
            $i++;
        }

        // Rejected / cancelled / declined are not workflow steps, so show them as a final step
        if ($isTerminal) {
            $html .= $item('rejected', ucfirst($currentStatus), 'fa-xmark', 'current status', true);
        }

        return $html . '</ol></nav>';
    }
}

/**
 * Calculates working hours, excluding Sundays (Day 7).
 * Assumes 8:30 - 17:30 for all working days.
 */
function calculateWorkingHours($start, $end)
{
    // You can adjust these if Saturday has different hours
    $workStart = "08:30:00";
    $workEnd = "17:30:00";

    $startDate = new DateTime($start);
    $endDate = new DateTime($end);

    $hours = 0;

    while ($startDate < $endDate) {
        $currentDay = $startDate->format("N"); // 1 (Mon) to 7 (Sun)

        // Count Monday to Saturday (1-6), Exclude Sunday (7)
        if ($currentDay <= 6) {
            $dayStart = clone $startDate;
            $dayStart->setTime(8, 30);

            $dayEnd = clone $startDate;
            $dayEnd->setTime(17, 30);

            $actualStart = max($startDate, $dayStart);
            $actualEnd = min($endDate, $dayEnd);

            if ($actualStart < $actualEnd) {
                $diff = $actualStart->diff($actualEnd);
                // Add hours and minutes as a fraction
                $hours += $diff->h + $diff->i / 60;
            }
        }
        // Move to next day at start time
        $startDate->modify("+1 day")->setTime(8, 30);
    }
    return round($hours, 2);
}

/**
 * Calculates net working hours (8:30 - 17:30, Mon-Sat)
 */
function getWorkingHours($start, $end)
{
    if (!$start || !$end) {
        return 0;
    }

    $startDate = new DateTime($start);
    $endDate = new DateTime($end);
    $workStartStr = "08:30:00";
    $workEndStr = "17:30:00";
    $hours = 0;

    while ($startDate < $endDate) {
        $currentDay = (int) $startDate->format("N"); // 1=Mon, 7=Sun

        if ($currentDay <= 6) {
            // Monday to Saturday
            $dayStart = (clone $startDate)->setTime(8, 30, 0);
            $dayEnd = (clone $startDate)->setTime(17, 30, 0);

            $actualStart = max($startDate, $dayStart);
            $actualEnd = min($endDate, $dayEnd);

            if ($actualStart < $actualEnd) {
                $diff = $actualStart->diff($actualEnd);
                $hours += $diff->h + $diff->i / 60;
            }
        }
        $startDate->modify("+1 day")->setTime(8, 30, 0);
    }
    return round($hours, 2);
}

/**
 * Converts a number string (with or without commas/decimals) into Words.
 * Handles Dollars and Cents formatting.
 */
if (!function_exists("amountToWords")) {
    function amountToWords($input)
    {
        // 1. Clean the input: remove commas and whitespace
        $cleanInput = str_replace([",", " "], "", $input);

        if (!is_numeric($cleanInput)) {
            return "Invalid numeric input";
        }

        // 2. Separate Whole Number from Decimals
        $parts = explode(".", $cleanInput);
        $wholeNumber = (int) $parts[0];
        $decimalPart = isset($parts[1]) ? $parts[1] : null;

        // 3. Process Dollars
        $result = helperNumberToWords($wholeNumber);
        $result .= $wholeNumber == 1 ? " Birr" : " Birr";

        // 4. Process Cents
        if ($decimalPart !== null) {
            // Normalize cents: ".5" becomes "50", ".05" stays "05", ".555" becomes "55"
            $cents = substr(str_pad($decimalPart, 2, "0", STR_PAD_RIGHT), 0, 2);
            $centsInt = (int) $cents;

            if ($centsInt > 0) {
                $result .= " and " . helperNumberToWords($centsInt);
                $result .= $centsInt == 1 ? " Santim" : " Santim";
            }
        }

        return ucwords($result);
    }
}

/**
 * Core recursive logic to turn integers into words
 */
if (!function_exists("helperNumberToWords")) {
    function helperNumberToWords($number)
    {
        $hyphen = "-";
        $conjunction = " and ";
        $separator = ", ";
        $dictionary = [
            0 => "zero",
            1 => "one",
            2 => "two",
            3 => "three",
            4 => "four",
            5 => "five",
            6 => "six",
            7 => "seven",
            8 => "eight",
            9 => "nine",
            10 => "ten",
            11 => "eleven",
            12 => "twelve",
            13 => "thirteen",
            14 => "fourteen",
            15 => "fifteen",
            16 => "sixteen",
            17 => "seventeen",
            18 => "eighteen",
            19 => "nineteen",
            20 => "twenty",
            30 => "thirty",
            40 => "forty",
            50 => "fifty",
            60 => "sixty",
            70 => "seventy",
            80 => "eighty",
            90 => "ninety",
            100 => "hundred",
            1000 => "thousand",
            1000000 => "million",
            1000000000 => "billion"
        ];

        if ($number < 0) {
            return "negative " . helperNumberToWords(abs($number));
        }

        $string = null;

        switch (true) {
            case $number < 21:
            $string = $dictionary[$number];
            break;
            case $number < 100:
            $tens = ((int) ($number / 10)) * 10;
            $units = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
            case $number < 1000:
            $hundreds = (int) ($number / 100);
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . " " . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . helperNumberToWords($remainder);
            }
            break;
            default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string =
            helperNumberToWords($numBaseUnits) .
            " " .
            $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= helperNumberToWords($remainder);
            }
            break;
        }
        return $string;
    }
}

/**
 * Get UOM select options with dynamic ID support for HTMX and Edit forms
 *
 * @param string|null $selected Selected UOM code
 * @param int|string|null $rowId Row identifier for unique IDs
 * @param array $attributes Additional HTML attributes
 * @param bool $useArrayName Whether to use array syntax for name attribute (for edit forms)
 * @return string
 */
function getUomSelectOptions(
    $selected = null,
    $rowId = null,
    $attributes = [],
    $useArrayName = false
) {
    $config = config("Uom");

    // Determine the row identifier
    $rowIdentifier = $rowId ?? "1";
    $uniqueId = "itemunitofmeasure_" . $rowIdentifier;

    // Build name attribute based on use case
    $nameAttribute = $useArrayName
    ? "itemunitofmeasure[" . $rowIdentifier . "]"
    : "itemunitofmeasure[]";

    // Merge default attributes
    $defaultAttrs = [
        "class" => "form-control itemunitofmeasure",
        "name" => $nameAttribute,
        "id" => $uniqueId,
        "data-row-id" => $rowIdentifier
    ];

    $attrs = array_merge($defaultAttrs, $attributes);

    // Build attributes string
    $attrsString = "";
    foreach ($attrs as $key => $value) {
        $attrsString .= " " . $key . '="' . esc($value) . '"';
    }

    // Build select options
    $html = "<select" . $attrsString . ">";

    foreach ($config->uoms as $code => $name) {
        $selectAttr = $selected == $code ? "selected" : "";
        $html .= sprintf(
            '<option value="%s" %s>%s</option>',
            esc($code),
            $selectAttr,
            esc($name)
        );
    }

    $html .= "</select>";
    return $html;
}

/**
 * For backward compatibility - simple select without array name
 */
function getSimpleUomSelect($selected = null, $attributes = [])
{
    return getUomSelectOptions($selected, null, $attributes, false);
}

/**
 * For edit forms with array name syntax
 */
function getEditUomSelect($selected = null, $index = 0, $attributes = [])
{
    // For edit forms, use index+1 for ID to match your original
    $rowId = $index + 1;
    return getUomSelectOptions($selected, $rowId, $attributes, true);
}

/**
 * Get UOM select as array for JavaScript
 */
function getUomArrayForJs()
{
    $config = config("Uom");
    return json_encode($config->uoms);
}
