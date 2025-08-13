<?php

declare(strict_types=1);


namespace Tsl\Util;

class DBSecret
{
    const METHOD = 'AES-256-CBC';

    /**
     * var string $method 加解密方法，可通过openssl_get_cipher_methods()获得.
     */
    protected $method;

    /**
     * 开关.
     */
    protected $on;

    /**
     * var string $secret_key 加解密的密钥.
     */
    protected $secret_key;

    protected $iv;

    /**
     * 构造函数.
     *
     * @param $config
     * @throws \Exception
     */
    public function __construct($config)
    {
        $this->on = isset($config['on']) ? $config['on'] : 0;
        $this->secret_key = isset($config['secret_key']) ? $config['secret_key'] : '';
        if (strlen($this->secret_key) != 32 && $this->on) {
            throw new \Exception('secret_key must be 32');
        }

        $this->iv = substr($this->secret_key, 0, 16);
    }

    /**
     * 加密方法，对数据进行加密，返回加密后的数据.
     *
     * 1、iv 等于 密钥前16位（固定长度16位），密钥32位
     * 2、openssl_encrypt加密： AES-256-CBC 加密（padding: PKCS7PADDING）
     * 3、hash加密
     *     - sha256 算法
     *     - data（加密后字符串） 和 密钥
     * 4、base64加密
     *   iv + 第三部结果（hash加密结果，固定长度32位）+ 第二步结果（openssl_encrypt加密）
     *
     * @param $plaintext
     * @param bool $IsEncryptEmpty
     * @return string
     */
    public function encrypt($plaintext, $IsEncryptEmpty = false)
    {
        if ($this->on != 1) {
            return $plaintext;
        }
        if ($IsEncryptEmpty === false && empty($plaintext)) {
            return $plaintext;
        }
        $ciphertext_raw = openssl_encrypt($plaintext, self::METHOD, $this->secret_key, $options = OPENSSL_RAW_DATA, $this->iv);
        $hmac = hash_hmac('sha256', $ciphertext_raw, $this->secret_key, $as_binary = true);
        return base64_encode($this->iv . $hmac . $ciphertext_raw);
    }

    /**
     * 解密方法，对数据进行解密，返回解密后的数据.
     *
     * @param string $data 要解密的数据
     * @param mixed $ciphertext
     *
     * @return string
     */
    public function decrypt($ciphertext)
    {
        if ($this->on != 1) {
            return $ciphertext;
        }
        // base64解密
        $c = base64_decode($ciphertext);
        // 获取密码初始化向量(iv)长度
        $ivlen = openssl_cipher_iv_length(self::METHOD);
        // 获取iv字符
        $iv = substr($c, 0, $ivlen);
        // 获取哈希值
        $hmac = substr($c, $ivlen, $sha2len = 32);
        // 获取openssl_encrypt加密内容
        $ciphertext_raw = substr($c, $ivlen + $sha2len);
        // 再次openssl_encrypt加密内容进行hash加密
        $calcmac = hash_hmac('sha256', $ciphertext_raw, $this->secret_key, $as_binary = true);
        // 解析出来的哈希值 和 重新openssl_encrypt加密数据作对比
        if ($hmac !== $calcmac) {
            return null;
        }
        // 解密
        $original_plaintext = openssl_decrypt($ciphertext_raw, self::METHOD, $this->secret_key, $options = OPENSSL_RAW_DATA, $iv);
        return $original_plaintext;
    }

    /**
     * 批量加密.
     *
     * @param $Rows
     * @param $fields
     * @param $IsEncryptEmpty
     */
    public function encryptRow(&$Rows, $fields, $IsEncryptEmpty = false)
    {
        if ($this->on != 1) {
            return;
        }
        $Rows = array_map(function ($v) use ($fields, $IsEncryptEmpty) {
            foreach ($fields as $item) {
                if ($v[$item]) {
                    $v[$item] = $this->encrypt($v[$item], $IsEncryptEmpty);
                }
            }
            return $v;
        }, $Rows);
    }

    /**
     * @param $Rows
     * @param $fields
     */
    public function decryptRow(&$Rows, $fields)
    {
        if ($this->on != 1) {
            return;
        }
        $Rows = array_map(function ($v) use ($fields) {
            foreach ($fields as $item) {
                if ($v[$item]) {
                    $v[$item] = $this->decrypt($v[$item]);
                }
            }
            return $v;
        }, $Rows);
    }
}
