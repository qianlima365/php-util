<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * ADCode相关逻辑.
 */
class AdCode
{
    /**
     * adcode转换为citycode（特斯联数据库里，城市是使用市辖区的code）.
     * @param string $adCode
     * @return false|string
     */
    public static function getCityCode($adCode)
    {
        if (! $adCode) {
            return false;
        }

        // 特殊处理直辖市的县
        $prefixMap = [
            // 北京（百度接口还是有这种情况）
            '1102' => '1101',
            // 天津
            '1202' => '1201',
            // 重庆
            '5002' => '5001',
            // 上海
            '3102' => '3101',
        ];

        $prefix = substr($adCode, 0, 4);
        if (isset($prefixMap[$prefix])) {
            $prefix = $prefixMap[$prefix];
        }

        return $prefix . '00';
    }

    /**
     * adcode转换为province code.
     * @param string $adCode
     * @return false|string
     */
    public static function getProvinceCode($adCode)
    {
        if (! $adCode) {
            return false;
        }

        return substr($adCode, 0, 2) . '0000';
    }
}
