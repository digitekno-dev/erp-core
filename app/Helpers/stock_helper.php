<?php

if (!function_exists('calculate_stock_value')) {
    function calculate_stock_value($quantity, $unit_price)
    {
        return $quantity * $unit_price;
    }
}

if (!function_exists('get_stock_status')) {
    function get_stock_status($current_stock, $minimum_stock)
    {
        if ($current_stock <= 0) {
            return ['status' => 'OUT_OF_STOCK', 'class' => 'text-danger'];
        } elseif ($current_stock <= $minimum_stock) {
            return ['status' => 'LOW_STOCK', 'class' => 'text-warning'];
        }
        return ['status' => 'IN_STOCK', 'class' => 'text-success'];
    }
}

if (!function_exists('format_unit')) {
    function format_unit($value, $unit)
    {
        return $value . ' ' . strtoupper($unit);
    }
}