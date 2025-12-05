<?php
use CodeIgniter\I18n\Time;

if (!function_exists('standardize_name')) {
    function standardize_name($name)
    {
        $name = ucwords(strtolower($name));
        return $name;
    }
}

// app/Helpers/interest_helper.php

if (!function_exists('getInterestLevels')) {
    /**
     * Returns an array of predefined interest levels.
     *
     * @return array
     */
    function getInterestLevels()
    {
        return [
            '0' => 'No interest',
            '1' => 'Low interest',
            '2' => 'Medium interest',
            '3' => 'High interest',
        ];
    }
}

if (!function_exists('getInterestLevelName')) {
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

if (!function_exists('getFollowUpStatus')) {
    function getFollowUpStatus(string $nextFollowUpDate): string
    {
        $currentDate = date('Y-m-d');
        $oneWeekLater = date('Y-m-d', strtotime('+7 days'));

        if ($nextFollowUpDate < $currentDate) {
            return "<span class='badge rounded-pill bg-danger text-bg-danger'>Overdue</span>";
        } elseif ($nextFollowUpDate <= $oneWeekLater) {
            return "<span class='badge rounded-pill bg-warning text-bg-warning'>Due soon</span>";
        } else {
            return "<span class='badge rounded-pill bg-success text-bg-success'>Upcoming</span>";
        }
    }
}

if (!function_exists('getApprovalBadge')) {
    function getApprovalBadge(string $approvalStatus): string
    {
        // Define the badge classes for each status
        $badgeClasses = [
            'draft' => 'bg-secondary text-bg-secondary',
            'pending' => 'bg-warning text-bg-warning',
            'approved' => 'bg-success text-bg-success',
            'declined' => 'bg-danger text-bg-danger',
        ];

        // Get the class for the given status or fallback to 'bg-light'
        $badgeClass = $badgeClasses[$approvalStatus] ?? 'bg-secondary text-bg-secondary';

        // Return the formatted badge HTML
        return "<span class='badge rounded-pill " .
            $badgeClass .
            "'>" .
            ucfirst($approvalStatus) .
            '</span>';
    }
}

if (!function_exists('getMaintenanceRequestStatusBadge')) {
    function getMaintenanceRequestStatusBadge(string $status): string
    {
        // Define the badge classes for each status
        $badgeClasses = [
            'requested' => 'bg-secondary text-bg-secondary',
            'Requested' => 'bg-secondary text-bg-secondary',
            'in_progress' => 'bg-warning text-dark',
            'In progress' => 'bg-warning text-dark',
            'In Progress' => 'bg-warning text-dark',
            'completed' => 'bg-success text-bg-success',
            'Completed' => 'bg-success text-bg-success',
            'cancelled' => 'bg-danger text-bg-danger',
        ];

        // Get the class for the given status or fallback to 'bg-light'
        $badgeClass = $badgeClasses[$status] ?? 'bg-secondary text-bg-secondary';

        // Return the formatted badge HTML
        return "<span class='badge rounded-pill " .
            $badgeClass .
            "'>" .
            ucfirst($status) .
            '</span>';
    }
}

if (!function_exists('formatDecimal')) {
    /**
     * Format a number to two decimal places with commas as thousand separators.
     *
     * @param float|int $number The number to format.
     * @return string Formatted number.
     */
    function formatDecimal($number): string
    {
        return number_format((float) $number, 2, '.', ',');
    }
}

if (!function_exists('shorten_title')) {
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
            return substr($title, 0, $length - 3) . '...';
        }

        return $title; // Return the title as is if within the limit
    }
}

if (!function_exists('short_number')) {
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

        $units = ['', 'K', 'M', 'B', 'T']; // Thousand, Million, Billion, Trillion.
        $power = floor(log($number, 1000));
        $unit = $units[$power] ?? '';

        $shortNumber = $number / 1000 ** $power;

        return round($shortNumber, $precision) . $unit;
    }
}

// Nicetime / humanize
if (!function_exists('custom_humanize')) {
    function custom_humanize($date)
    {
        if (!$date) {
            return '';
        }

        // Parse the date into a Time object
        $time = Time::parse($date);
        $humanized = $time->humanize();

        // Replace "in" for future dates with "from now"
        if (strpos($humanized, 'in ') === 0) {
            $humanized = str_replace('in ', '', $humanized) . ' from now';
        }

        return $humanized;
    }
}

// 'pending','in_progress','completed','on_hold','failed'
if (!function_exists('getStatusType')) {
    /**
     * Returns an array of predefined interest levels.
     *
     * @return array
     */
    function getStatusType()
    {
        return [
            'pending' => 'Pending',
            'in_progress' => 'In progress',
            'completed' => 'Completed',
            'on_hold' => 'On hold',
            'failed' => 'Failed',
        ];
    }
}

// 'pending','in_progress','completed','on_hold','failed'
if (!function_exists('getStatusTypeName')) {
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
if (!function_exists('getMaintenanceStatusType')) {
    /**
     * Returns an array of predefined interest levels.
     *
     * @return array
     */
    function getMaintenanceStatusType()
    {
        return [
            'requested' => 'requested',
            'in_progress' => 'In progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];
    }
}

// 'requested','in_progress','completed','cancelled'
if (!function_exists('getMaintenanceStatusTypeName')) {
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
if (!function_exists('getItemType')) {
    /**
     * Returns an array of item type.
     *
     * @return array
     */
    function getItemType()
    {
        return [
            'stock_item' => 'Stock item',
            'non_stock_item' => 'Non-stock item',
            'description_only' => 'Description only',
        ];
    }
}

if (!function_exists('getItemTypeName')) {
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
