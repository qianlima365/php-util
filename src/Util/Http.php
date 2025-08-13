<?php

declare(strict_types=1);

namespace Tsl\Util;

use GuzzleHttp\Exception\GuzzleException;
use Hyperf\Guzzle\ClientFactory;
use Hyperf\Utils\ApplicationContext;

class Http
{
    /**
     * @param string $url
     * @param array $params 请求参数可以参考 https://guzzle-cn.readthedocs.io/zh_CN/latest/request-options.html
     * @param string $method
     * @param bool $simply 如果是简单的post表单或者get，没有header，cookie之类的，会自动给传入的参数封装query或form_params；否则，需要完整的参数，见上面的链接
     * @param array $options
     * @return string
     */
    public static function send(string $url, array $params = [], string $method = 'GET', bool $simply = true, array $options = [])
    {
        // $options 等同于 GuzzleHttp\Client 构造函数的 $config 参数
        $container = ApplicationContext::getContainer();
        $clientFactory = $container->get(ClientFactory::class);//new ClientFactory($container);
        $method = strtoupper($method);
        if ($simply) {
            switch ($method) {
                case 'GET':
                    $params = ['query' => $params];
                    break;
                case 'POST':
                    $params = ['form_params' => $params];
                    break;
            }
        }
        // $client 为协程化的 GuzzleHttp\Client 对象
        $client = $clientFactory->create($options);
        try {
            $res = $client->request($method, $url, $params);
            if ($res->getStatusCode() != '200') {
                return null;
            }
            $data = $res->getBody()->getContents();
            return $data;
        } catch (GuzzleException $e) {
            echo $e->getMessage() . "\n";
            return null;
        }
    }

    public function Request($url, $method = 'POST', $formData)
    {


        try {
            service("log")->addInfo("Http:{$url}", ['Capture' => $formData]);
            $contents = self::send($url, $method, $formData);
            return $contents;
        } catch (\Exception $e) {
            service('log')->addError('Exception HTTP  Request (' . $url . ')Request error: ' . $e->getMessage());
            return false;
        }
    }
}
