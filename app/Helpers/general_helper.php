<?php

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
            return "<h6><span class='badge text-bg-danger'>Overdue</span></h6>";
        } elseif ($nextFollowUpDate <= $oneWeekLater) {
            return "<h6><span class='badge text-bg-warning'>Due soon</span></h6>";
        } else {
            return "<h6><span class='badge text-bg-success'>Upcoming</span></h6>";
        }
    }
}




if (!function_exists('getApprovalBadge')) {
    function getApprovalBadge(string $approvalStatus): string
    {
        // Define the badge classes for each status
        $badgeClasses = [
            'draft' => 'bg-secondary',
            'pending' => 'bg-warning',
            'approved' => 'bg-success',
            'declined' => 'bg-danger',
        ];

        // Get the class for the given status or fallback to 'bg-light'
        $badgeClass = $badgeClasses[$approvalStatus] ?? 'bg-secondary';

        // Return the formatted badge HTML
       return "<span class='badge " . $badgeClass . "'>" . ucfirst($approvalStatus) . "</span>";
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
        return number_format((float)$number, 2, '.', ',');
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
    function shorten_title(string $title, int $length = 50): string
    {
        // Check if the title length exceeds the limit
        if (strlen($title) > $length) {
            return substr($title, 0, $length - 3) . '...';
        }

        return $title; // Return the title as is if within the limit
    }
}
