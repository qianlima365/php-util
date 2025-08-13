<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 百度地图SDK.
 */
class Minio
{
    // protected $configs;
    // public function __construct($configs) {
    //     $this->configs = $configs;
    // }

    //获取mino 文件路径
    public static function getObjectUrl($key)
    {
        // $s3 = service("s3");

        // $configs = config('s3');

        // $cmd = $s3->getCommand('GetObject', [
        //     'Bucket' => $configs['bucket'],
        //     'Key'    => $key
        // ]);
        // $presignedRequest = $s3->createPresignedRequest($cmd, '+8640 minutes');
        // $presignedUrl =  (string)$presignedRequest->getUri();
        // return $presignedUrl;
        $configs = config('s3');
        return $configs['endpoint'] . '/' . $configs['bucket'] . '/' . $key;
    }

    //存入minio 返回文件路径
    public static function uploadOjbectByUrl($url, $key, $contentType = '')
    {
        $content = file_get_contents($url);
        if (strlen($content)) {
            $s3 = service('s3');

            $configs = config('s3');

            $params = [
                'Bucket' => $configs['bucket'],
                'Key' => $key,
                'Body' => $content,
                'ACL' => 'public-read',
            ];

            if (! empty($contentType)) {
                $params['ContentType'] = $contentType;
            }

            $ret = $s3->putObject($params);
            if ($ret) {
                return true;
            }
        }
        return false;
    }

    //存入minio 返回文件路径
    public static function uploadByContents($data, $key, $contentType = '')
    {
        if (strlen($data)) {
            $s3 = service('s3');
            $configs = config('s3');
            $params = [
                'Bucket' => $configs['bucket'],
                'Key' => $key,
                'Body' => $data,
                'ACL' => 'public-read',
            ];

            if (! empty($contentType)) {
                $params['ContentType'] = $contentType;
            }

            $ret = $s3->putObject($params);

            if ($ret) {
                return true;
            }
        }
        return false;
    }
}
