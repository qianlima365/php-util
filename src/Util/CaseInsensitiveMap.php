<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 大小写不敏感map类.
 */
class CaseInsensitiveMap implements \ArrayAccess
{
    protected $data;

    public function __construct($data)
    {
        $lowercaseData = [];
        foreach ($data as $key => $value) {
            $lowercaseData[strtolower($key)] = trim($value);
        }

        $this->data = $lowercaseData;
    }

    /**
     * key是否存在.
     * @param string $key
     * @return bool
     */
    public function has($key)
    {
        if (! is_string($key)) {
            return false;
        }
        return isset($this->data[strtolower($key)]);
    }

    /**
     * 根据key获取值，支持单独获取或批量获取.
     * @param array|string $key
     * @return mixed
     */
    public function get($key = null)
    {
        if ($key === null) {
            return $this->data;
        }
        if (is_array($key)) {
            $result = [];
            foreach ($key as $k) {
                $lower = strtolower($k);
                if (isset($this->data[$lower])) {
                    $result[$k] = trim($this->data[$lower]);
                }
            }

            return $result;
        }
        if (is_string($key)) {
            $lower = strtolower($key);
            return isset($this->data[$lower]) ? $this->data[$lower] : null;
        }
    }

    public function remove($key)
    {
        if (is_array($key)) {
            foreach ($key as $k) {
                $this->remove($k);
            }
        } else {
            unset($this->data[strtolower($key)]);
        }
    }

    public function offsetSet($offset, $value)
    {
        $this->data[strtolower($offset)] = $value;
    }

    public function offsetExists($offset)
    {
        return isset($this->data[strtolower($offset)]);
    }

    public function offsetUnset($offset)
    {
        unset($this->data[strtolower($offset)]);
    }

    public function offsetGet($offset)
    {
        $offset = strtolower($offset);
        return isset($this->data[$offset]) ? $this->data[$offset] : null;
    }
}
