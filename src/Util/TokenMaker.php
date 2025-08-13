<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * @version 2019-01-05
 * @description 负责token的生成，合法性验证，解析
 */
class TokenMaker
{
    public static $_cipher = 'AES-256-CBC';

    /**
     * 产生一个新的token.
     *
     * @param token
     * @param secretKey
     * @param mixed $plaintext
     * @param mixed $password
     * @throws TokenException
     * @return
     */
    public static function encrypt($plaintext, $password = 'PE6HIQk8KNdiZ7jF6vja9G09nB@COJdh')
    {
        $cipher = self::$_cipher;

        $ivlen = openssl_cipher_iv_length($cipher);
        $iv = openssl_random_pseudo_bytes($ivlen);

        $key = hash('md5', $password, false);

        $ciphertext_raw = openssl_encrypt($plaintext, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
        $hmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);

        return base64_encode($iv . $hmac . $ciphertext_raw);
    }

    /**
     * 解析token.
     *
     * @param tokenStr
     * @param password
     * @param mixed $ciphertext
     * @param mixed $password
     * @throws TokenException
     * @return
     */
    public static function decrypt($ciphertext, $password = 'PE6HIQk8KNdiZ7jF6vja9G09nB@COJdh')
    {
        $cipher = self::$_cipher;

        $c = base64_decode($ciphertext);

        $key = hash('md5', $password, false);

        $ivlen = openssl_cipher_iv_length($cipher);
        $iv = substr($c, 0, $ivlen);

        $hmac = substr($c, $ivlen, $sha2len = 32);

        $ciphertext_raw = substr($c, $ivlen + $sha2len);

        $calcmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary = true);

        if ($hmac !== $calcmac) {
            return null;
        }

        $original_plaintext = openssl_decrypt($ciphertext_raw, $cipher, $key, $options = OPENSSL_RAW_DATA, $iv);
        return $original_plaintext;
    }

    /**
     * 判断token是否合法.
     *
     * @param tokenStr
     * @param password
     * @param mixed $tokenStr
     * @param mixed $password
     * @throws TokenException
     * @return
     */
    public static function isLegal($tokenStr, $password = 'PE6HIQk8KNdiZ7jF6vja9G09nB@COJdh')
    {
        // Token token = resolve(tokenStr, password);
        // long nowTimeStamp = new Date().getTime();
        // long endTimeStamp = token.getTimestamp() + token.getPeriod() * 1000;
        // return endTimeStamp > nowTimeStamp;
    }
}
