<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 请求工具类.
 */
class RequestUtil
{
    /**
     * 获取 Lan Code.
     */
    public static function getFirstLanCode()
    {
        $array = explode(';', $_SERVER['HTTP_ACCEPT_LANGUAGE'])[0];
        $array = explode(',', $array);
        return array_pop($array);
    }
}
