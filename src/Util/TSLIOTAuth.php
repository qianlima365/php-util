<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 数据加解密 认证 兼容java.
 */
class TSLIOTAuth
{
    private static $iv = '0a010b05040f070917030106080c0d5b';

    //AES 加密
    public static function aesEncode($str, $key)
    {
        $str = self::addPKCS7Padding($str);
        return mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $str, MCRYPT_MODE_CBC, self::hextobin(self::$iv));
        // return base64_encode($encrypt_str);
    }

    //AES 解密
    public static function aesDecode($str, $key)
    {
        //AES, 128 CBC模式加密数据
        $encrypt_str = mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $key, $str, MCRYPT_MODE_CBC, self::hextobin(self::$iv));
        return self::stripPKSC7Padding($encrypt_str);
    }

    public static function rsaEncode()
    {
    }

    public static function rsaDecode($encrypted, $privateKey)
    {
        $private_key = openssl_pkey_get_private($privateKey);
        openssl_private_decrypt($encrypted, $decrypted, $private_key, OPENSSL_PKCS1_PADDING);
        return $decrypted;
    }

    /**
     * 填充算法.
     * @param string $source
     * @return string
     */
    public static function addPKCS7Padding($source)
    {
        $block = mcrypt_get_block_size('rijndael-128', 'cbc');
        $pad = $block - (strlen($source) % $block);
        if ($pad <= $block) {
            $char = chr($pad);
            $source .= str_repeat($char, $pad);
        }
        return $source;
    }

    /**
     * 移去填充算法.
     * @param string $source
     * @return string
     */
    public static function stripPKSC7Padding($source)
    {
        $char = substr($source, -1);
        $num = ord($char);
        return substr($source, 0, -$num);
    }

    public static function hextobin($hexstr)
    {
        $n = strlen($hexstr);
        $sbin = '';
        $i = 0;
        while ($i < $n) {
            $a = substr($hexstr, $i, 2);
            $c = pack('H*', $a);
            if ($i == 0) {
                $sbin = $c;
            } else {
                $sbin .= $c;
            }
            $i += 2;
        }
        return $sbin;
    }

    public static function toStr($bytes)
    {
        $str = '';
        foreach ($bytes as $ch) {
            $str .= chr($ch);    //这里用chr函数
        }
        return $str;
    }
}
