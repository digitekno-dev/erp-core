<?php

namespace App\Libraries;

use Elasticsearch\ClientBuilder;

class Search
{
    private $client;
    private $config;

    public function __construct()
    {
        $this->config = config('Scalability')->elasticsearch;
        $this->client = ClientBuilder::create()
            ->setHosts($this->config['hosts'])
            ->build();
    }

    public function index($type, $id, $data)
    {
        return $this->client->index([
            'index' => $this->config['indices'][$type],
            'id' => $id,
            'body' => $data
        ]);
    }

    public function search($type, $query)
    {
        return $this->client->search([
            'index' => $this->config['indices'][$type],
            'body' => $query
        ]);
    }
}