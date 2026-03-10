<?php

if (!function_exists('calculate_discount')) {
    function calculate_discount($amount, $discount_percentage)
    {
        return ($amount * $discount_percentage) / 100;
    }
}

if (!function_exists('calculate_tax')) {
    function calculate_tax($amount, $tax_percentage)
    {
        return ($amount * $tax_percentage) / 100;
    }
}

if (!function_exists('calculate_total')) {
    function calculate_total($subtotal, $discount = 0, $tax = 0, $shipping = 0)
    {
        return ($subtotal - $discount + $tax + $shipping);
    }
}

if (!function_exists('format_transaction_status')) {
    function format_transaction_status($status)
    {
        $statuses = [
            'draft' => ['label' => 'Draft', 'class' => 'badge-secondary'],
            'pending' => ['label' => 'Pending', 'class' => 'badge-warning'],
            'approved' => ['label' => 'Approved', 'class' => 'badge-success'],
            'rejected' => ['label' => 'Rejected', 'class' => 'badge-danger'],
            'void' => ['label' => 'Void', 'class' => 'badge-dark']
        ];
        
        $status = strtolower($status);
        $data = $statuses[$status] ?? ['label' => ucfirst($status), 'class' => 'badge-info'];
        
        return '<span class="badge ' . $data['class'] . '">' . $data['label'] . '</span>';
    }
}