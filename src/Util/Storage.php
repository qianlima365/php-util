<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 存储管理.
 */
class Storage
{
    protected $options;

    public function __construct($options)
    {
        $this->options = $options;
    }

    /**
     * 上传文件.
     * @param  $file 上传的文件路径
     * @param null|mixed $filename
     * @return false|string 上传文件保存路径，失败返回false
     */
    public function upload($file, $filename = null)
    {
        return \Tsl\Util\Qiniu::uploadFile($file, $filename);
    }

    /**
     * @param $content  string | fopen resource | stream
     * @param $ext      string
     * @param $filename string
     * @return false|string 上传文件保存路径，失败返回false
     */
    public function uploadContent($content, $ext = '', $filename = null)
    {
        return \Tsl\Util\Qiniu::uploadContent($content, $ext);
    }

    /**
     * 下载文件.
     * @param string $filename
     * @param int $expire
     * @param int $time
     * @param string $sign
     * @return false|stream
     */
    public function publicDownload($filename, $expire, $time, $sign)
    {
        if ($this->sign($filename, $expire, $time) !== $sign) {
            return false;
        }

        return $this->download($filename);
    }

    /**
     * 下载文件.
     * @param string $filename
     * @return false|stream
     */
    public function download($filename)
    {
        $client = new \GuzzleHttp\Client();

        try {
            $resp = $client->request('GET', self::getDownloadUrl($filename));

            return $resp->getBody();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 生成下载地址
     * @param string $filename
     * @param int $expire
     * @return string
     */
    public function getDownloadUrl($filename, $expire = null)
    {
        if ($expire === null) {
            $expire = $this->options['expire'];
        }

        return \Tsl\Util\Qiniu::getDownloadUrl($filename);
    }

    public function checkSign($filename, $expire, $time, $sign)
    {
        return (time() < $time + $expire) && $this->sign($filename, $expire, $time) === $sign;
    }

    /**
     * 签名算法.
     * @param string $filename
     * @param int $expire
     * @param int $time
     * @return string
     */
    protected function sign($filename, $expire, $time)
    {
        return sha1($filename . $expire . $time . $this->options['secret_key']);
    }
}
