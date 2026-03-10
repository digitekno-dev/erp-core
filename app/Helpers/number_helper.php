<?php

if (!function_exists('generate_invoice_number')) {
    function generate_invoice_number($prefix = 'INV', $id = null)
    {
        $year = date('Y');
        $month = date('m');
        $sequence = str_pad($id ?? time(), 4, '0', STR_PAD_LEFT);
        return $prefix . '/' . $year . $month . '/' . $sequence;
    }
}

if (!function_exists('generate_reference_number')) {
    function generate_reference_number($type = 'PO', $id = null)
    {
        $year = date('y');
        $sequence = str_pad($id ?? time(), 5, '0', STR_PAD_LEFT);
        return $type . '/' . $year . '/' . $sequence;
    }
}

if (!function_exists('format_currency')) {
    function format_currency($amount, $decimals = 2, $currency = 'IDR')
    {
        return $currency . ' ' . number_format($amount, $decimals, ',', '.');
    }
}

if (!function_exists('number_to_words')) {
    function number_to_words($number)
    {
        $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        return ucfirst($f->format($number));
    }
}