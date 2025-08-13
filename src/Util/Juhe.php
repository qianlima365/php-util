<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 聚合接口SDK.
 */
class Juhe
{
    protected $configs;

    public function __construct($configs)
    {
        $this->configs = $configs;
    }

    /**
     * 查询天气数据.
     * @param string $cityName 城市名
     * @return array|bool
     */
    public function getWeather($cityName)
    {
        $api = 'http://op.juhe.cn/onebox/weather/query';
        $result = $this->request('GET', $api, [
            'query' => [
                'cityname' => $cityName,
                'key' => $this->configs['weather'],
            ],
        ]);

        if (! $result) {
            return false;
        }

        if (empty($result['result']['data'])) {
            service('log')->addError('Juhe.getWeather error: ' . $cityName);
            return false;
        }

        return $result['result']['data'];
    }

    /**
     * 获取支持的限行城市
     * @return array|false
     */
    public function getCarLimitCity()
    {
        $api = 'http://v.juhe.cn/xianxing/citys';
        $result = $this->request('GET', $api, [
            'query' => [
                'key' => $this->configs['car_limit'],
            ],
        ]);

        if (! $result) {
            return false;
        }

        if (empty($result['result']) || ! is_array($result['result'])) {
            service('log')->addError('[juhe.car_limit_city] no result');
            return false;
        }

        return $result['result'];
    }

    /**
     * 获取限行尾号信息.
     * @param string $city 城市(拼音)
     * @param int $dateType 日期类型1今天，2明天...6
     * @return array
     */
    public function getCarLimit($city, $dateType = 1)
    {
        $api = 'http://v.juhe.cn/xianxing/index';
        $result = $this->request('GET', $api, [
            'query' => [
                'city' => $city,
                'key' => $this->configs['car_limit'],
                'type' => $dateType,
            ],
        ]);

        if (empty($result['result']['date'])) {
            return false;
        }

        return $result['result'];
    }

    /**
     * 手机充值
     * @param mixed $phoneno
     * @param mixed $cardnum
     */
    public function mobileCharge($phoneno, $cardnum = 10)
    {
        $api = 'http://op.juhe.cn/ofpay/mobile/onlineorder';
        $orderid = \Tsl\Util\Util::uuid();
        $sign = md5($this->configs['openid'] . $this->configs['mobile_charge'] . $phoneno . $cardnum . $orderid);
        $result = $this->request('GET', $api, [
            'query' => [
                'phoneno' => $phoneno,
                'cardnum' => $cardnum,
                'orderid' => $orderid,
                'key' => $this->configs['mobile_charge'],
                'sign' => $sign,
            ],
        ]);

        if (empty($result['result']['sporder_id'])) {
            return false;
        }

        return $result['result'];
    }

    protected function request($method, $api, $options)
    {
        $client = new \GuzzleHttp\Client();
        try {
            $resp = $client->request($method, $api, $options);
            $contents = $resp->getBody()->getContents();
        } catch (\Exception $e) {
            service('log')->addError('Juhe request error: ' . $e->getMessage());
            return false;
        }

        return json_decode($contents, true);
    }
}
