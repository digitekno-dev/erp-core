<?php

namespace App\Libraries;

use Redis;

class Cache
{
    private $redis;
    private $config;

    public function __construct()
    {
        $this->config = config('Scalability')->redis;
        $this->redis = new Redis();
        $this->redis->connect(
            $this->config['host'],
            $this->config['port'],
            $this->config['timeout']
        );
    }

    public function get($key)
    {
        return $this->redis->get($this->config['prefix'] . $key);
    }

    public function set($key, $value, $ttl = null)
    {
        $ttl = $ttl ?? $this->config['ttl'];
        return $this->redis->setex(
            $this->config['prefix'] . $key,
            $ttl,
            $value
        );
    }

    public function delete($key)
    {
        return $this->redis->del($this->config['prefix'] . $key);
    }
}