<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 频次限制.
 */
class RateLimit
{
    const PREFIX = 'ratelimit_';

    protected $key;

    protected $period;

    protected $limit;

    public function __construct($resource, $period, $limit = 1)
    {
        $period = $this->parsePeriod($period);
        if (! $period) {
            throw new \Exception('Invalid period');
        }

        $this->period = $period;
        $this->key = self::PREFIX . $resource;
        $this->limit = $limit;
    }

    /**
     * 检查当前频次是否正常.
     * @return bool
     */
    public function check()
    {
        $count = service('redis')->get($this->key);
        if ($count === false || $count < $this->limit) {
            return true;
        }

        return false;
    }

    /**
     * 增加频次计数并检查是否正常.
     * @return bool
     */
    public function incrCheck()
    {
        $count = $this->incr();
        if ($count === false) {
            return true;
        }

        if ($count <= $this->limit) {
            return true;
        }

        return false;
    }

    /**
     * 增加频次计数.
     * @return false|int
     */
    public function incr()
    {
        $count = service('redis')->incr($this->key);
        if ($count === false) {
            service('log')->addError('ratelimit inc error: ' . $this->key);
            return false;
        }

        if ($count == 1) {
            $result = service('redis')->expire($this->key, $this->period);
            if (! $result) {
                service('log')->addError('ratelimit expire error: ' . $this->key);
                return false;
            }
        }

        return $count;
    }

    public function reset()
    {
        service('redis')->delete($this->key);
    }

    /**
     * 解析时间段.
     * @param int|string $period
     * @return int
     */
    private function parsePeriod($period)
    {
        if (! is_string($period)) {
            return $period;
        }

        $unit = substr($period, -1);
        $value = substr($period, 0, -1);

        if ($unit == 'm') {
            return $value * 60;
        }

        if ($unit == 'h') {
            return $value * 3600;
        }

        if ($unit == 'd') {
            return $value * 3600 * 24;
        }

        return intval($period);
    }
}
