<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 七牛.
 */
class Qiniu
{
    /**
     * 获取上传Token.
     * @param array $options
     *                       - ext        文件后缀名
     *                       - fsizeLimit 文件大小限制: 5M
     *                       - expires    token过期时间: 默认30
     * @return array
     */
    public static function uploadToken($options = [])
    {
        $defaultOptions = ['fsizeLimit' => 5 * 1024 * 1024, 'expires' => 3600];
        $options = array_merge($defaultOptions, $options);

        $config = config('qiniu');
        $auth = self::auth();
        $key = $options['business'] . '/' . \Tsl\Util\Util::uuid();
        $key = empty($options['ext']) ? $key : $key . '.' . $options['ext'];
        $policy = ['fsizeLimit' => $options['fsizeLimit']];
        $token = $auth->uploadToken($config['bucket'], $key, $options['expires'], $policy);

        $obj = [
            'Post' => 'upload.qiniu.com',
            'FileParamName' => 'file',
            'Key' => $key,
            'Params' => [
                'key' => $key,
                'token' => $token,
            ],
        ];
        service('redis')->set(ENV . '-Qiniu-Key-' . $key, $token, $options['expires'] + 5 * 60);
        return $obj;
    }

    /**
     * 验证key是否有效.
     * @param string $key
     * @param bool $delete
     * @return bool
     */
    public static function validateKey($key, $delete = true)
    {
        $rst = service('redis')->get(ENV . '-Qiniu-Key-' . $key);
        if ($rst && $delete) {
            service('redis')->del(ENV . '-Qiniu-Key-' . $key);
        }
        return boolval($rst);
    }

    /**
     * 验证key是否有效，返回图片绝对地址
     * @param string $key
     * @param bool $delete
     * @return bool
     */
    public static function getUrl($key, $delete = true)
    {
        $config = config('qiniu');
        $rst = service('redis')->get(ENV . '-Qiniu-Key-' . $key);
        if ($rst) {
            return $config['url'] . $key;
        }
        return false;
    }

    public static function uploadFile($file, $filename)
    {
        $ext = pathinfo($filename ?: $file, PATHINFO_EXTENSION);
        $config = config('qiniu');
        $auth = self::auth();
        $key = \Tsl\Util\Util::uuid() . '.' . $ext;
        $token = $auth->uploadToken($config['bucket'], $key);

        $uploadMgr = new \Qiniu\Storage\UploadManager();

        // 调用 UploadManager 的 putFile 方法进行文件的上传
        [$ret, $err] = $uploadMgr->putFile($token, $key, $file);
        if ($err !== null) {
            service('log')->addError('qiniu upload file error', ['Error' => $err->message()]);
            return false;
        }
        return $key;
    }

    /**
     * 上传文件.
     * @param $content  string | fopen resource | stream
     * @param $ext      string
     */
    public static function uploadContent($content, $ext)
    {
        $ext = $ext ? ('.' . strtolower($ext)) : '';
        $config = config('qiniu');
        $auth = self::auth();
        $key = \Tsl\Util\Util::uuid() . '.' . $ext;
        $token = $auth->uploadToken($config['bucket'], $key);

        [$ret, $err] = \Qiniu\Storage\FormUploader::put(
            $token,
            $key,
            $content,
            new \Qiniu\Config(),
            null,
            \Tsl\Util\Mimetype::getByPath($key),
            false
        );
        if ($err !== null) {
            service('log')->addError('qiniu upload file error', ['Error' => $err->message()]);
            return false;
        }
        return $key;
    }

    /**
     * 获取文件下载地址
     * @param mixed $key
     */
    public static function getDownloadUrl($key)
    {
        return config('qiniu')['url'] . $key;
    }

    /**
     * 下载文件.
     * @param mixed $fileKey
     */
    public static function download($fileKey)
    {
        $client = new \GuzzleHttp\Client();
        try {
            $resp = $client->request('GET', self::getDownloadUrl($fileKey));

            return $resp->getBody();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 获取图片信息，参考: http://78re52.com1.z0.glb.clouddn.com/resource/gogopher.jpg?imageInfo.
     * @param string $fileKey
     * @return array
     *               - format
     *               - width
     *               - height
     *               - colorModel
     */
    public static function imageInfo($fileKey)
    {
        $url = self::getDownloadUrl($fileKey) . '?imageInfo';
        return self::request($url);
    }

    /**
     * 获取视频信息, 参考: http://124.193.0.37/xdispatch/78re52.com1.z0.glb.clouddn.com/resource%2Fthinking-in-go.mp4?avinfo.
     * @param string $fileKey [description]
     * @return array
     */
    public static function avInfo($fileKey)
    {
        $url = self::getDownloadUrl($fileKey) . '?avinfo';
        return self::request($url);
    }

    /**
     * 七牛鉴权.
     * @return \Qiniu\Auth
     */
    private static function auth()
    {
        static $auth;
        if ($auth == null) {
            $config = config('qiniu');
            $auth = new \Qiniu\Auth($config['access'], $config['secret']);
        }
        return $auth;
    }

    private static function request($url)
    {
        $client = new \GuzzleHttp\Client();
        try {
            $resp = $client->request('GET', $url);
            $content = $resp->getBody()->getContents();
            $array = json_decode($content, true);
            service('log')->addDebug('[Qiniu][Api]', [
                'url' => $url,
                'response' => $content,
            ]);
            return empty($array) ? false : $array;
        } catch (\Exception $e) {
            service('log')->addError('[Qiniu][Api]', [
                'url' => $url,
                'exception' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
