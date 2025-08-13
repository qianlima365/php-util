<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 百度地图SDK.
 * 用法为 service('map')->geocoding(['address' => '北京市海淀区上地十街10号']);
 */
class BaiduMap
{
    protected $configs;

    public function __construct($configs)
    {
        $this->configs = $configs;
    }

    /**
     * http://developer.baidu.com/map/index.php?title=webapi/guide/webservice-geocoding.
     * @param mixed $params
     */
    public function geocoding($params)
    {
        $result = $this->request('http://api.map.baidu.com/geocoder/v2/', $params);
        // 逆地理编码结果
        if (!empty($result['result'])) {
            return $result['result'];
        }
        return $result;
    }

    public function placeing($params)
    {
        $result = $this->request('http://api.map.baidu.com/place/v2/search', $params);
        // 逆地理编码结果
        if (!empty($result['results'])) {
            return $result['results'];
        }
    }

    /**
     * 简单判断位置是否在点组成的区域内.
     * @param string $location
     * @param array $points
     * @return bool
     */
    public function inArea($location, $points)
    {
        [$lat, $lng] = explode(',', $location);
        $maxLat = 0;
        $minLat = 10000;
        $maxLng = 0;
        $minLng = 10000;

        foreach ($points as $point) {
            [$pLat, $pLng] = explode(',', $point);
            if ($pLat > $maxLat) {
                $maxLat = $pLat;
            }
            if ($pLat < $minLat) {
                $minLat = $pLat;
            }
            if ($pLng > $maxLng) {
                $maxLng = $pLng;
            }
            if ($pLng < $minLng) {
                $minLng = $pLng;
            }
        }

        return $lat >= $minLat && $lat <= $maxLat && $lng >= $minLng && $lng <= $maxLng;
    }

    protected function request($url, $params)
    {
        $params['output'] = 'json';
        $params['ak'] = $this->configs['key'];

        $client = new \GuzzleHttp\Client();

        try {
            $resp = $client->request('GET', $url, [
                'query' => $params,
            ]);
        } catch (\Exception $e) {
            service('log')->addError('BaiduMap.request error: ' . $e->getMessage());
            return false;
        }

        $contents = $resp->getBody()->getContents();
        $contents = json_decode($contents, true);
        if (!$contents || $contents['status'] !== 0) {
            service('log')->addError('BaiduMap.request error: ' . $url);
            return false;
        }

        return $contents;
    }
}
