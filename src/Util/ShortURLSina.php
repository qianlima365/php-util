<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 百度地图SDK.
 */
class ShortURLSina
{
    protected $configs;

    public function __construct($configs)
    {
        $this->configs = $configs;
    }

    public function get($LongURL)
    {
        $redis = service('redis');
        $key = $LongURL;

        $short_url = $redis->get($key);
        if (! empty($short_url)) {
            return $short_url;
        }

        $SINA_APPKEY = $this->configs['APPKEY'];
        //拼接请求地址，此地址你可以在官方的文档中查看到
        $url = 'http://api.t.sina.com.cn/short_url/shorten.json?source=' . $SINA_APPKEY . '&url_long=' . $LongURL;
        //获取请求结果
        $result = $this->curlQuery($url);
        //下面这行注释用于调试，
        //print_r($result);exit();
        //解析json
        $json = json_decode($result);
        //异常情况返回false
        if (isset($json->error) || ! isset($json[0]->url_short) || $json[0]->url_short == '') {
            return false;
        }
        $time_limit = 3600 * 24 * 7;
        $redis->set($key, $json[0]->url_short, $time_limit);
        return $json[0]->url_short;
    }

    public function curlQuery($url)
    {
        //设置附加HTTP头
        $addHead = [
            'Content-type: application/json',
        ];
        //初始化curl，当然，你也可以用fsockopen代替
        $curl_obj = curl_init();
        //设置网址
        curl_setopt($curl_obj, CURLOPT_URL, $url);
        //附加Head内容
        curl_setopt($curl_obj, CURLOPT_HTTPHEADER, $addHead);
        //是否输出返回头信息
        curl_setopt($curl_obj, CURLOPT_HEADER, 0);
        //将curl_exec的结果返回
        curl_setopt($curl_obj, CURLOPT_RETURNTRANSFER, 1);
        //设置超时时间
        curl_setopt($curl_obj, CURLOPT_TIMEOUT, 15);
        //执行
        $result = curl_exec($curl_obj);
        //关闭curl回话
        curl_close($curl_obj);
        return $result;
    }
}
