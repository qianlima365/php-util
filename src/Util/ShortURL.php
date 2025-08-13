<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 百度地图SDK.
 */
class ShortURL
{
    protected $configs;

    public function __construct($configs)
    {
        $this->configs = $configs;
    }

    public function get($LongURL)
    {
        $redis = service('redis');
        $accessToken = $redis->get(ENV . '-Wechat-' . $this->configs['app_id'] . '-AccessToken');
        $params['action'] = 'long2short';
        $params['long_url'] = $LongURL;

        $API = 'https://api.weixin.qq.com/cgi-bin/shorturl?access_token=' . $accessToken;
        $client = new \GuzzleHttp\Client();

        try {
            $resp = $client->request('POST', $API, [
                'json' => $params,
            ]);
        } catch (\Exception $e) {
            service('log')->addError('ShortURL.request error: ' . $e->getMessage());

            return ['short_url' => $LongURL];
        }

        $contents = $resp->getBody()->getContents();
        $contents = json_decode($contents, true);
        if (! $contents || $contents['errcode'] !== 0) {
            service('log')->addError('ShortURL.request error: ' . $API . ';RETURN:' . var_export($contents, true));
            return ['short_url' => $LongURL];
        }

        return $contents;
    }
}
