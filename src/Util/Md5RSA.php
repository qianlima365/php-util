<?php

declare(strict_types=1);


namespace Tsl\Util;

class Md5RSA
{
    /**
     * 利用约定数据和私钥生成数字签名.
     * @param $data 待签数据
     * @param mixed $private_key
     * @return string 返回签名
     */
    public static function sign($data = '', $private_key = '')
    {
        if (empty($data)) {
            return false;
        }

        // $private_key = file_get_contents(dirname(__FILE__).'/rsa_private_key.pem');
        if (empty($private_key)) {
            echo 'Private Key error!';
            return false;
        }

        //以下为了初始化私钥，保证在您填写私钥时不管是带格式还是不带格式都可以通过验证。
        $private_key = str_replace('-----BEGIN RSA PRIVATE KEY-----', '', $private_key);
        $private_key = str_replace('-----END RSA PRIVATE KEY-----', '', $private_key);
        $private_key = str_replace("\n", '', $private_key);

        $private_key = '-----BEGIN RSA PRIVATE KEY-----' . PHP_EOL . wordwrap($private_key, 64, "\n", true) . PHP_EOL . '-----END RSA PRIVATE KEY-----';
        // var_dump($private_key);die;

        $pkeyid = openssl_get_privatekey($private_key);
        if (empty($pkeyid)) {
            echo 'private key resource identifier False!';
            return false;
        }

        $verify = openssl_sign($data, $signature, $pkeyid, OPENSSL_ALGO_MD5);
        openssl_free_key($pkeyid);

        return $signature;
    }

    /**
     * 利用公钥和数字签名以及约定数据验证合法性.
     * @param $data 待验证数据
     * @param $signature 数字签名
     * @param mixed $public_key
     * @return -1:error验证错误 1:correct验证成功 0:incorrect验证失败
     */
    public static function isValid($data = '', $signature = '', $public_key = '')
    {
        if (empty($data) || empty($signature)) {
            return false;
        }

        // $public_key = file_get_contents(dirname(__FILE__).'/rsa_public_key.pem');
        if (empty($public_key)) {
            echo 'Public Key error!';
            return false;
        }

        //以下为了初始化公钥，保证在您填写公钥时不管是带格式还是不带格式都可以通过验证。
        $public_key = str_replace('-----BEGIN PUBLIC KEY-----', '', $public_key);
        $public_key = str_replace('-----END PUBLIC KEY-----', '', $public_key);
        $public_key = str_replace("\n", '', $public_key);
        $public_key = '-----BEGIN PUBLIC KEY-----' . PHP_EOL . wordwrap($public_key, 64, "\n", true) . PHP_EOL . '-----END PUBLIC KEY-----';

        $pkeyid = openssl_get_publickey($public_key);
        if (empty($pkeyid)) {
            echo 'public key resource identifier False!';
            return false;
        }

        return openssl_verify($data, $signature, $pkeyid, OPENSSL_ALGO_MD5);
        // switch ($ret)
        // {
        //     case -1:
        //         echo "error";
        //         break;
        //     default:
        //         echo $ret==1 ? "correct" : "incorrect";//0:incorrect
        //         break;
        // }
    }
}
