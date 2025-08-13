<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 金钱相关计算（dd.dd格式).
 */
class Money
{
    /**
     * 检查格式.
     * @param mixed $v
     * @param int $maxPrecision 最大精度位数(例如2)
     * @return bool
     */
    public static function checkFormat($v, $maxPrecision = 2)
    {
        if ($maxPrecision === null) {
            $regex = '/^\d+(\.\d+)?$/';
        } else {
            $regex = '/^\d+(\.\d{1,' . $maxPrecision . '})?$/';
        }
        if (! preg_match($regex, $v)) {
            return false;
        }

        if (substr($v, 0, 2) === '00') {
            return false;
        }

        return true;
    }

    /**
     * 设置精度.
     * @param float $v
     * @param int $precision
     * @return float
     */
    public static function setPrecision($v, $precision = 2)
    {
        return round($v, $precision);
    }
}
