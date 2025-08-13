<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 安全相关方法.
 */
class Security
{
    /**
     * 生成签名.
     * @param mixed $input 输入参数，数组或字符串
     * @param string $key 签名key
     * @return string
     */
    public static function sign($input, $key = null)
    {
        $key = $key ?: 'q9Q6toKaDJo#';
        if (is_array($input)) {
            $input = json_encode($input);
        }

        $input = $input . $key;

        return sha1($input);
    }
}
