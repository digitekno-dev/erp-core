<?php

if (!function_exists('get_payment_status')) {
    function get_payment_status($paid_amount, $total_amount)
    {
        if ($paid_amount <= 0) {
            return 'UNPAID';
        } elseif ($paid_amount < $total_amount) {
            return 'PARTIAL';
        } elseif ($paid_amount == $total_amount) {
            return 'PAID';
        }
        return 'OVERPAID';
    }
}

if (!function_exists('get_order_status_badge')) {
    function get_order_status_badge($status)
    {
        $badges = [
            'pending' => 'badge-warning',
            'processing' => 'badge-info',
            'completed' => 'badge-success',
            'cancelled' => 'badge-danger'
        ];
        
        return '<span class="badge ' . ($badges[strtolower($status)] ?? 'badge-secondary') . '">' 
               . ucfirst($status) . '</span>';
    }
}