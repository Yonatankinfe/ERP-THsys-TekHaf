<?php


if (!function_exists('standardize_name')) {
    
    function standardize_name($name)
    {
        $name = ucwords(strtolower($name));
        return $name;
    }
}


// app/Helpers/interest_helper.php

if (! function_exists('getInterestLevels')) {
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

if (! function_exists('getInterestLevelName')) {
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
