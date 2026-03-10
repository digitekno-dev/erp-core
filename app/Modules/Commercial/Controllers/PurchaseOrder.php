<?php

namespace App\Modules\Purchase\Controllers;

use App\Modules\BaseModuleController;
use App\Libraries\Cache;
use App\Libraries\EventStream;
use App\Libraries\Search;

class PurchaseOrder extends BaseModuleController
{
    protected $cache;
    protected $eventStream;
    protected $search;

    public function __construct()
    {
        parent::__construct();
        $this->cache = new Cache();
        $this->eventStream = new EventStream();
        $this->search = new Search();
    }

    public function create()
    {
        // Create purchase order
        $poData = $this->request->getPost();
        $po = $this->purchaseOrderModel->insert($poData);

        // Cache the PO data
        $this->cache->set("po:{$po->id}", json_encode($po));

        // Publish event to Kafka
        $this->eventStream->publish('orders', [
            'type' => 'purchase_order_created',
            'data' => $po
        ]);

        // Index in Elasticsearch
        $this->search->index('transactions', $po->id, [
            'type' => 'purchase_order',
            'number' => $po->number,
            'supplier' => $po->supplier_name,
            'amount' => $po->total_amount,
            'date' => $po->created_at
        ]);

        return $this->response->setJSON(['success' => true, 'data' => $po]);
    }

    public function search()
    {
        $query = $this->request->getGet('q');
        
        // Try to get from cache first
        $cacheKey = "search:po:{$query}";
        if ($cached = $this->cache->get($cacheKey)) {
            return $this->response->setJSON(json_decode($cached));
        }

        // Search in Elasticsearch
        $results = $this->search->search('transactions', [
            'query' => [
                'multi_match' => [
                    'query' => $query,
                    'fields' => ['number', 'supplier', 'items.description']
                ]
            ]
        ]);

        // Cache the results
        $this->cache->set($cacheKey, json_encode($results), 300); // Cache for 5 minutes

        return $this->response->setJSON($results);
    }
}