<?php

/**
 * Checks if the current URL matches any of the provided URL segments.
 * This is useful for highlighting active navigation links.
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
        // We use a regular expression to match the base URL segment and any sub-pages.
        // The `*` in the URL check will match any sub-page.
        if (preg_match("/^" . preg_quote(ADMIN_AREA . '/' . $segment, '/') . "(\/.*)?$/", $currentUri)) {
            return 'active';
        }
    }

    return '';
}