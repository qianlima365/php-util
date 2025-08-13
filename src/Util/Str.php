<?php
declare(strict_types=1);


namespace Tsl\Util;

final class Str extends \Hyperf\Utils\Str
{
    /**
     * 多行字符串trim
     * @param $str
     * @return string|string[]|null
     */
    public static function multiTrim($str)
    {
        if (empty($str)) {
            return $str;
        }
        return preg_replace("/\s/", "", $str);
    }

    /**
     * 解析如下形式的字符串 a:b,c:d,e:f
     * 注意支持大小写字母+数字+下划线
     * @param string $param
     * @return array
     */
    public static function colonCommaParse(string $param): array
    {
        $reg = '/([\w\d]+):([\w\d]+),?/m';
        preg_match_all($reg, $param, $matches, PREG_SET_ORDER, 0);
        $res = [];
        foreach ($matches as $item) {
            $res[] = [$item[1], $item[2]];
        }
        return $res;
    }
}
