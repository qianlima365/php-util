<?php
declare(strict_types=1);


namespace Tsl\Util;

final class Arr extends \Hyperf\Utils\Arr
{
    /**
     * 二维数组过滤不需要的字段
     * @param array $input
     * @param array $fileds
     * @return array
     */
    public static function filter(array $input, array $fileds)
    {
        foreach ($input as $k => $v) {
            if (in_array($k, $fileds)) {
                unset($input[$k]);
            }
        }
        return $input;
    }

    /**
     * 数组立体化
     * @param array $param
     * @param string $key
     * @return array
     */
    public static function cube(array $param, string $key): array
    {
        $res = [];
        foreach ($param as $item) {
            $res[$item[$key]] = $item;
        }
        return $res;
    }

    /**
     * 去除关联数组的key
     * @param array $param
     * @param int $deep 深度
     * @return array
     */
    public static function shelling(array $param, int $deep = 1): array
    {
        if ($deep === 0) {
            return $param;
        }
        $tmp = [];
        foreach ($param as $key => $item) {
            $tmp[] = $item;
        }
        return self::shelling($tmp, $deep - 1);
    }

    /**
     * 保留$input中leftArr,删除$delArr
     * @param array $input
     * @param array $leftArr
     * @param array $delArr
     * @return array
     * author:gu.yunfeng@tslsmart.com
     */
    public static function leftFilter(array $input, array $leftArr,array $delArr=[]): array
    {
        foreach ($input as $k => $v) {
            if (!in_array($k, $leftArr) || in_array($k, $delArr)) {
                unset($input[$k]);
            }
        }
        return $input;
    }
}
