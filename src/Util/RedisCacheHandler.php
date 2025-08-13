<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * redis缓存处理助手.
 */
class RedisCacheHandler
{
    public static $localCache = [];

    protected $redis;

    protected $handler;

    protected $options;

    public function __construct($redis, $options, $handler)
    {
        $this->options = array_merge([
            'ttl' => 60,
            'json' => true,
        ], $options);

        if (! isset($this->options['key'])) {
            throw new \Exception('Cache key not specified');
        }

        $this->redis = $redis;
        $this->handler = $handler;
    }

    /**
     * 移除缓存.
     */
    public function remove()
    {
        unset(self::$localCache[$this->options['key']]);
        return $this->redis->del($this->options['key']);
    }

    /**
     * 获取数据.
     * @param mixed $localCache
     * @return mixed
     */
    public function get($localCache = true)
    {
        if ($localCache) {
            if (! isset(self::$localCache[$this->options['key']]) || self::$localCache[$this->options['key']] === null) {
                self::$localCache[$this->options['key']] = $this->get(false);
            }

            return self::$localCache[$this->options['key']];
        }

        $rawData = $this->redis->get($this->options['key']);
        $handler = $this->handler;
        if ($rawData === false) {
            $data = $handler();
            if ($data === false) {
                return false;
            }

            if ($this->options['json']) {
                $rawData = json_encode($data);
            } else {
                $rawData = $data;
            }
            $this->redis->set($this->options['key'], $rawData, $this->options['ttl']);
            return $data;
        }
        if ($this->options['json']) {
            return json_decode($rawData, true);
        }
        return $rawData;
    }
}
