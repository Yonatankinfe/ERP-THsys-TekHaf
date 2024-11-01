<?php


if (!function_exists('standardize_name')) {
    
    function standardize_name($name)
    {
        $name = ucwords(strtolower($name));
        return $name;
    }
}