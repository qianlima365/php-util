<?php

declare(strict_types=1);


namespace Tsl\Util;

/*
 *  Copyright (c) 2014 The CCP project authors. All Rights Reserved.
 *
 *  Use of this source code is governed by a Beijing Speedtong Information Technology Co.,Ltd license
 *  that can be found in the LICENSE file in the root of the web site.
 *
 *   http://www.yuntongxun.com
 *
 *  An additional intellectual property rights grant can be found
 *  in the file PATENTS.  All contributing project authors may
 *  be found in the AUTHORS file in the root of the source tree.
 */

class SmsGlobe
{
    protected $configs;

    public function __construct($configs)
    {
        $this->configs = $configs;
    }

    /**
     * 发起HTTP请求
     * @param mixed $mobile
     * @param mixed $data
     * @param mixed $post
     */
    public function sendSMS($mobile, $data, $post = 1)
    {
        //初始化curl
        $url = $this->configs['API'];

        $data_array['account'] = $this->configs['app_id'];
        $data_array['password'] = strtoupper(md5($this->configs['app_key']));
        $data_array['mobile'] = $mobile;
        $data_array['content'] = $data;
        $data_array['sendTime'] = '';

        //$data_str = http_build_query($data_array);

        $client = new \GuzzleHttp\Client();

        try {
            $resp = $client->request('POST', $url, [
                'form_params' => $data_array,
            ]);
        } catch (\Exception $e) {
            service('log')->addError('SmsGlobe.request error: ' . $e->getMessage());
            return false;
        }

        $contents = $resp->getBody()->getContents();
        return json_decode($contents, true);
    }
}
