<?php

/**
 * Checks if the current URL matches any of the provided URL segments.
 * This is useful for highlighting active navigation links.
 *
 * @param array|string $segments The URL segment(s) to check against.
 * @return string Returns 'active' if a match is found, otherwise an empty string.
 */




if (! function_exists('is_active_url')) {
    /**
     * Checks if the current URL is an active route based on a list of segments.
     * This is an alternative to long `url_is()` chains in your view.
     *
     * @param array $segments An array of URL segments to check.
     * @return string Returns 'active' if any of the URLs match, otherwise an empty string.
     */
    function is_active_url(array $segments)
    {
        foreach ($segments as $segment) {
            // The url_is() helper supports wildcards, so we append '*' to match sub-pages.
            if (url_is(ADMIN_AREA . '/' . $segment . '*')) {
                return 'active';
            }
        }
        return '';
    }
}



if (! function_exists('is_active_menu')) {
    /**
     * Checks if the current URL matches any of the provided URL segments
     * and returns the 'active' class.
     *
     * @param array|string $segments The URL segment(s) to check against.
     * @return string Returns 'active' if a match is found, otherwise an empty string.
     */
    function is_active_menu($segments)
    {
        $uri = service('uri');
        $currentUri = $uri->getPath();

        // Ensure segments is an array for consistent handling.
        if (! is_array($segments)) {
            $segments = [$segments];
        }

        foreach ($segments as $segment) {
            // Build the full path to check against, e.g., 'admin/proformas'.
            $pathToCheck = ADMIN_AREA . '/' . $segment;
            
            // Check if the current URL path starts with the path we are looking for.
            // Using strpos is a simple and reliable way to do this.
            if (strpos($currentUri, $pathToCheck) === 0) {
                return 'active';
            }
        }

        return '';
    }
}

if (! function_exists('is_active_collapse')) {
    /**
     * Checks if the current URL matches any of the provided URL segments
     * and returns the 'show' class for Bootstrap's collapse component.
     *
     * @param array|string $segments The URL segment(s) to check against.
     * @return string Returns 'show' if a match is found, otherwise an empty string.
     */
    function is_active_collapse($segments)
    {
        $uri = service('uri');
        $currentUri = $uri->getPath();

        // Ensure segments is an array for consistent handling.
        if (! is_array($segments)) {
            $segments = [$segments];
        }

        foreach ($segments as $segment) {
            // Check for an exact match or a match with a sub-path (e.g., /customers or /customers/new).
            if (strpos($currentUri, ADMIN_AREA . '/' . $segment) !== false) {
                return 'show';
            }
        }

        return '';
    }
}