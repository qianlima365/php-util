<?php

namespace Tsl\Util;

/**
 * 日期时间转换助手
 * @author liudongdong <ddliuhb@gmail.com>
 */
class DateTime
{
    /**
     * GMT时间转换为时间戳
     * @param  string $str
     * @return int
     */
    public static function fromGMTDateTime($str)
    {
        return strtotime($str . ' GMT');
    }

    /**
     * 时间戳转换为GMT时间字符串(Y-m-d H:i:s格式)
     * @param  int $timestamp
     * @return string
     */
    public static function toGMTDateTime($timestamp = null)
    {
        $timestamp = $timestamp ?: time();
        return gmdate('Y-m-d H:i:s', $timestamp);
    }

    /**
     * 毫秒时间戳转换成秒时间戳
     *
     * @param $time
     * @return string
     */
    public static function mTimeToStime($stime)
    {
        return strtotime(self::msecdate($stime));
    }

    /**
     * 毫秒时间戳转换成日期
     *
     * @param $time
     * @return string
     */
    public static function msecdate($time)
    {
        $tag = 'Y-m-d H:i:s';
        $a = substr($time, 0, 10);
        $b = substr($time, 10);
        $date = date($tag, $a) . '.' . $b;
        return $date;
    }
}