<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 请求Es大数据平台接口.
 */
class BigData
{
    /**
     * request api.
     * @param string $apiPath
     * @param array $form
     * @param array $options
     *                       - method
     * @return array
     */
    public static function request($apiPath, array $form = [], array $options = [])
    {
        $options = array_merge(['method' => 'post'], $options);
        $matches = null;
        $apiPath = preg_match('/^\/{0,1}(.*)$/', $apiPath, $matches) ? $matches[1] : $apiPath;
        // $apiUrl  = ENV !== 'prod' ? 'http://i.cctsl.cn:9009' : config('es_api')['server'];
        $apiUrl = config('es_api')['server'];
        if (ENV === 'prod' && ! empty($_SERVER['HTTP_REFERER']) && parse_url($_SERVER['HTTP_REFERER'])['host'] === 'smartcity.tslsmart.com') {
            $apiUrl = 'http://es03.dns.tslsmart.com:9090';
        }
        $url = $apiUrl . '/' . $apiPath;
        $client = new \GuzzleHttp\Client();
        $config = [];
        strtolower($options['method']) == 'get' ? $config['query'] = $form : $config['form_params'] = $form;

        $resp = $client->request($options['method'], $url, $config);
        $content = $resp->getBody()->getContents();

        service('log')->addInfo('[BigData][Api][Request]', ['url' => $url, 'form' => $form, 'response' => $content]);

        $array = json_decode($content, true);

        if (empty($array)) {
            return \Tsl\Result::error(-1, $content);
        }
        if (! empty($array['code'])) {
            return \Tsl\Result::error(-1, empty($array['msg']) ? '' : $array['msg']);
        }
        return \Tsl\Result::success($array['Data']);
    }

    /**
     * request api from hadoop.
     * @param string $apiPath
     * @param array $form
     * @param array $options
     *                       - method
     * @return array
     */
    public static function getApi($apiPath, array $form = [], array $options = [])
    {
        $options = array_merge(['method' => 'post'], $options);
        $matches = null;
        $apiPath = preg_match('/^\/{0,1}(.*)$/', $apiPath, $matches) ? $matches[1] : $apiPath;
        $url = (ENV !== 'prod' ? 'http://115.29.204.55:9009' : config('hadoop_api')['server']) . '/' . $apiPath;
        // $url     = config('es_api')['server'] . '/' . $apiPath;
        $client = new \GuzzleHttp\Client();
        $config = [];

        strtolower($options['method']) == 'get' ? $config['query'] = $form : $config['form_params'] = $form;

        $resp = $client->request($options['method'], $url, $config);
        $content = $resp->getBody()->getContents();

        service('log')->addInfo('[BigData][Api][GetApi]', ['url' => $url, 'form' => $form, 'response' => $content]);

        $array = json_decode($content, true);

        if (empty($array)) {
            return \Tsl\Result::error(-1, $content);
        }
        if (! empty($array['code'])) {
            return \Tsl\Result::error(-1, empty($array['msg']) ? '' : $array['msg']);
        }
        return \Tsl\Result::success($array['Data']);
    }

    public static function getRegionParams($relation)
    {
        if (empty($relation)) {
            return false;
        }
        $params = [];
        if (! empty($relation['Projects'])) {
            $params['villageid'] = implode(',', $relation['Projects']);
        } elseif (! empty($relation['Regions'])) {
            $params['adcode'] = implode(',', $relation['Regions']);
        } elseif (empty($relation['All'])) {
            return false;
        }
        return $params;
    }
}
