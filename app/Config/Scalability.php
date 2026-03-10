<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Scalability extends BaseConfig
{
    public $kafka = [
        'brokers' => 'localhost:9092',
        'topics' => [
            'orders' => 'erp_orders',
            'inventory' => 'erp_inventory',
            'audit_logs' => 'erp_audit_logs'
        ]
    ];

    public $redis = [
        'host' => 'localhost',
        'port' => 6379,
        'timeout' => 0,
        'prefix' => 'erp:',
        'ttl' => 3600 // Default TTL in seconds
    ];

    public $elasticsearch = [
        'hosts' => ['localhost:9200'],
        'indices' => [
            'products' => 'erp_products',
            'transactions' => 'erp_transactions',
            'customers' => 'erp_customers'
        ]
    ];
}