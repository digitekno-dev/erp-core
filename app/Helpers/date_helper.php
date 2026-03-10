<?php

if (!function_exists('format_date')) {
    function format_date($date, $format = 'Y-m-d')
    {
        return date($format, strtotime($date));
    }
}

if (!function_exists('get_month_name')) {
    function get_month_name($month_number)
    {
        return date('F', mktime(0, 0, 0, $month_number, 1));
    }
}

if (!function_exists('get_financial_year')) {
    function get_financial_year($date = null)
    {
        $date = $date ?? date('Y-m-d');
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        
        // Assuming financial year starts from April
        if ($month < 4) {
            return ($year - 1) . '-' . $year;
        }
        return $year . '-' . ($year + 1);
    }
}

if (!function_exists('get_quarter')) {
    function get_quarter($date = null)
    {
        $date = $date ?? date('Y-m-d');
        $month = date('n', strtotime($date));
        return ceil($month / 3);
    }
}