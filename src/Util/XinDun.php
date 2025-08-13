<?php

declare(strict_types=1);


namespace Tsl\Util;

class XinDun
{
    private $app_id = '';

    private $app_secret = '';

    private $base_url = '';

    public function __construct($config)
    {
        $this->app_id = $config['app_id'];
        $this->app_secret = $config['app_secret'];
        $this->base_url = $config['base_url'];
    }

    /**
     * 解密.
     * @param $params string
     *
     * @return array
     */
    public function decrypt($params)
    {
        $url = $this->base_url . 'transaction/decryptdata';
        $client = new \GuzzleHttp\Client();

        try {
            $resp = $client->request('POST', $url, [
                'multipart' => [
                    [
                        'name' => 'app_id',
                        'contents' => $this->app_id,
                    ],
                    [
                        'name' => 'app_secret',
                        'contents' => $this->app_secret,
                    ],
                    [
                        'name' => 'params',
                        'contents' => json_encode([
                            'encdata' => $params,
                        ]),
                    ], ],
            ]);
            $contents = $resp->getBody()->getContents();
            $contents = json_decode($contents, true);
            if (! $contents || $contents['status'] != 1000) {
                service('log')->addError('xindun.request error: ' . $url);
                return false;
            }
            return $contents;
        } catch (\Exception $e) {
            service('log')->addError('xindun.request error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 加密.
     * @param $token  string
     * @param $params array||string
     *
     * @return array
     */
    public function encrypt($token, $params)
    {
        $url = $this->base_url . 'transaction/encryptdata';
        $client = new \GuzzleHttp\Client();

        try {
            $resp = $client->request('POST', $url, [
                'multipart' => [
                    [
                        'name' => 'app_id',
                        'contents' => $this->app_id,
                    ],
                    [
                        'name' => 'app_secret',
                        'contents' => $this->app_secret,
                    ],
                    [
                        'name' => 'params',
                        'contents' => json_encode([
                            'token' => $token,
                            'plaindata' => $params,
                        ]),
                    ],
                ],
            ]);
            $contents = $resp->getBody()->getContents();
            $contents = json_decode($contents, true);
            if (! $contents || $contents['status'] != 1000) {
                service('log')->addError('xindun.request error: ' . $url);
                return false;
            }

            return $contents;
        } catch (\Exception $e) {
            service('log')->addError('xindun.request error: ' . $e->getMessage());
            return false;
        }
    }
}
