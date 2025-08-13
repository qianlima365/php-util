<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 坐标转换工具.
 */
class GPS
{
    /**
     * 百度坐标转高德坐标.
     *
     * @param float $longitude 百度经度
     * @param float $latitude 百度纬度
     */
    public static function baiduToAmap($longitude, $latitude)
    {
        $x_pi = 3.14159265358979324 * 3000.0 / 180.0;
        $x = $longitude - 0.0065;
        $y = $latitude - 0.006;
        $z = sqrt($x * $x + $y * $y) - 0.00002 * sin($y * $x_pi);
        $theta = atan2($y, $x) - 0.000003 * cos($x * $x_pi);
        $amapLongitude = $z * cos($theta);
        $amapLatitude = $z * sin($theta);
        // 保留小数点后六位
        return [round($amapLongitude, 6), round($amapLatitude, 6)];
    }

    /**
     * 高德坐标转百度坐标.
     *
     * @param float $amap_lon 高德经度
     * @param float $amap_lat 高德纬度
     * @param mixed $longitude
     * @param mixed $latitude
     */
    public static function amapToBaidu($longitude, $latitude)
    {
        $x_pi = 3.14159265358979324 * 3000.0 / 180.0;
        $x = $longitude;
        $y = $latitude;
        $z = sqrt($x * $x + $y * $y) + 0.00002 * sin($y * $x_pi);
        $theta = atan2($y, $x) + 0.000003 * cos($x * $x_pi);
        $baiduLongitude = $z * cos($theta) + 0.0065;
        $baiduLatitude = $z * sin($theta) + 0.006;
        // 保留小数点后六位
        return [round($baiduLongitude, 6), round($baiduLatitude, 6)];
    }
}
