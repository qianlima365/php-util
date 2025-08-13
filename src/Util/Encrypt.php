<?php

declare(strict_types=1);


namespace Tsl\Util;

class Encrypt
{
    /**
     * @param $string
     * @return mixed
     */
    public static function str2hex($string)
    {
        $hex = '';
        for ($i = 0; $i < strlen($string); ++$i) {
            $hex .= (strlen(dechex(ord($string[$i]))) < 2) ? '0' . dechex(ord($string[$i])) : dechex(ord($string[$i]));
        }

        return $hex;
    }

    /**
     * @param $pStr
     */
    public static function GetMD5($pStr)
    {
        $data = mb_convert_encoding($pStr, 'UTF-16LE', 'UTF-8');
        $h = self::str2hex(md5($data, true));
        return strtoupper($h);
    }
}
