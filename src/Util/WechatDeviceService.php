<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 微信设备接口工具类.
 */
class WechatDeviceService
{
    /**
     * @var string
     */
    protected $accessToken;

    /**
     * @var int
     */
    protected $expireTime;

    /**
     * @var int
     */
    protected $defaultProductId;

    /**
     * @var mixed
     */
    protected $deviceType;

    /**
     * @var \Tsl\Util\WechatDeviceService
     */
    private static $_instance;

    /**
     * @var mixed
     */
    private $appId;

    /**
     * @var mixed
     */
    private $secret;

    /**
     * @param $appId
     * @param $secret
     * @param $productId
     * @param $device_type
     */
    private function __construct($appId, $secret, $productId, $device_type)
    {
        $this->defaultProductId = $productId;
        $this->deviceType = $device_type;
        $this->appId = $appId;
        $this->secret = $secret;
    }

    /**
     * @param $appId
     * @param $secret
     * @param $productId
     * @param $device_type
     */
    public static function getInstance($appId, $secret, $productId, $device_type)
    {
        if (! (self::$_instance instanceof self)) {
            self::$_instance = new self($appId, $secret, $productId, $device_type);
        }
        return self::$_instance;
    }

    /**
     * @param $productId
     * @return mixed
     */
    public function getDeviceIdAndQrcode($productId = null)
    {
        $this->refreshAccessToken();
        $client = new \GuzzleHttp\Client();
        if (empty($productId)) {
            $productId = $this->defaultProductId;
        }

        $rst = $this->request('https://api.weixin.qq.com/device/getqrcode', ['productId' => $productId]);

        if ($rst['base_resp']['errcode'] == 0) {
            unset($rst['base_resp']);
            return [
                'DeviceId' => $rst['deviceid'],
                'Qrcode' => $rst['qrticket'],
            ];
        }
        service('log')->addError('[Wechat][Device] 获取设备二维码失败');
        return false;
    }

    /**
     * @param $device   array | object  {"id":"gh_af9cfe05e87a_f4b05e6488cef728","mac":"dc2c26207051","connect_protocol":"3|1","auth_key":"000102030405060708090a0b0c0d0e0f","close_strategy":"1","conn_strategy":"1","crypt_method":"0","auth_ver":"0","manu_mac_pos":"-1","ser_mac_pos":"-2"}
     * @param $product_id
     * @param null $op_type
     * @return mixed
     */
    public function authorizeDevice($device, $product_id = null, $op_type = 0)
    {
        $this->refreshAccessToken();
        if (empty($product_id)) {
            $product_id = $this->defaultProductId;
        }
        $body = [
            'product_id' => $product_id,
            'op_type' => $op_type,
        ];
        if (is_array($device)) {
            $device_list = $device;
        } else {
            $device_list = [$device];
        }
        $body['device_num'] = count($device_list);
        $body['device_list'] = $device_list;

        $rst = $this->request('https://api.weixin.qq.com/device/authorize_device', $body);

        if (empty($rst['resp'])) {
            service('log')->addError('[Wechat][Device] 授权设备失败');
            return false;
        }
        service('log')->addInfo('[Wechat][Device] 授权设备成功');
        $list = [];
        foreach ($rst['resp'] as $key => $value) {
            if ($value['errcode'] == 0 || $value['errcode'] == 100002) {
                $list[$value['base_info']['device_id']] = [
                    'DeviceId' => $value['base_info']['device_id'],
                    'DeviceType' => $value['base_info']['device_type'],
                ];
            } else {
                service('log')->addError('[Wechat][Device] 授权设备失败, DeviceId:' . $device_list[$key]['id'] . ', err:' . json_encode($value));
                $list = false;
            }
            service('log')->addInfo('[Wechat_ljw][Device] 授权设备的微信返回结果' . json_encode($value));
        }
        return $list;
    }

    /**
     * @param $deviceId
     * @return mixed
     */
    public function createQrcode($deviceId)
    {
        $this->refreshAccessToken();
        $deviceIds = $deviceId;
        if (! is_array($deviceId)) {
            $deviceIds = [$deviceId];
        }

        $body = [
            'device_num' => count($deviceIds),
            'device_id_list' => $deviceIds,
        ];

        $rst = $this->request('https://api.weixin.qq.com/device/create_qrcode', $body);

        if ($rst && $rst['errcode'] == 0) {
            service('log')->addInfo('[Wechat][Device] 创建二维码成功');
            $list = [];
            foreach ($rst['code_list'] as $key => $value) {
                $list[$value['device_id']] = [
                    'DeviceId' => $value['device_id'],
                    'Qrcode' => $value['ticket'],
                ];
            }
            return $list;
        }
        service('log')->addError('[Wechat][Device] 创建二维码错误');
    }

    /**
     * @param $deviceId
     * @param $openId
     */
    public function compelBindDevice($deviceId, $openId)
    {
        $this->refreshAccessToken();
        $query = ['access_token' => $this->accessToken];
        $body = [
            'device_id' => $deviceId,
            'openid' => $openId,
        ];

        $rst = $this->request('https://api.weixin.qq.com/device/compel_bind', $body);
        if (! isset($rst['base_resp']['errcode']) || $rst['base_resp']['errcode'] != 0) {
            service('log')->addError('[Wechat][Device] 绑定设备失败');
            return false;
        }
        service('log')->addInfo('[Wechat][Device] 绑定设备成功');
        return true;
    }

    /**
     * bind device.
     * @param string $deviceId
     * @param string $openId
     * @param string $ticket
     * @return bool
     */
    public function bindDevice($deviceId, $openId, $ticket)
    {
        $this->refreshAccessToken();
        $query = ['access_token' => $this->accessToken];
        $body = [
            'device_id' => $deviceId,
            'openid' => $openId,
            'ticket' => $ticket,
        ];

        $rst = $this->request('https://api.weixin.qq.com/device/bind', $body);
        if (! isset($rst['base_resp']['errcode']) || $rst['base_resp']['errcode'] != 0) {
            service('log')->addError('[Wechat][Device] device_id=>' . $body['device_id'] . ' 绑定设备失败');
            return false;
        }
        service('log')->addInfo('[Wechat][Device] device_id=>' . $body['device_id'] . ' 绑定设备成功');
        return true;
    }

    /**
     * unbind device.
     * @param string $deviceId
     * @param string $openId
     * @param string $ticket
     * @return bool
     */
    public function unbindDevice($deviceId, $openId, $ticket)
    {
        $this->refreshAccessToken();
        $query = ['access_token' => $this->accessToken];
        $body = [
            'device_id' => $deviceId,
            'openid' => $openId,
            'ticket' => $ticket,
        ];

        $rst = $this->request('https://api.weixin.qq.com/device/unbind', $body);
        if (! isset($rst['base_resp']['errcode']) || $rst['base_resp']['errcode'] != 0) {
            service('log')->addError('[Wechat][Device] device_id=>' . $body['device_id'] . ' 解除绑定设备失败');
            return false;
        }
        service('log')->addInfo('[Wechat][Device] device_id=>' . $body['device_id'] . ' 解除绑定设备成功');
        return true;
    }

    /**
     * @param $deviceId
     * @param $openId
     */
    public function compelUnBindDevice($deviceId, $openId)
    {
        $this->refreshAccessToken();
        $query = ['access_token' => $this->accessToken];
        $body = [
            'device_id' => $deviceId,
            'openid' => $openId,
        ];

        $rst = $this->request('https://api.weixin.qq.com/device/compel_unbind', $body);
        if (! isset($rst['base_resp']['errcode']) || $rst['base_resp']['errcode'] != 0) {
            service('log')->addError('[Wechat][Device] 解除绑定设备失败');
            return false;
        }
        service('log')->addInfo('[Wechat][Device] 解除绑定设备成功');
        return true;
    }

    /**
     * @param $deviceId
     * @param $openId
     * @param $content  base64
     */
    public function sendDataToDevice($deviceId, $openId, $content)
    {
        $this->refreshAccessToken();
        $body = [
            'device_type' => $this->deviceType,
            'device_id' => $deviceId,
            'open_id' => $openId,
            'content' => $content,
        ];

        $rst = $this->request('https://api.weixin.qq.com/device/transmsg', $body);
        ///ljw_wechat_test
        // $data = array(
//         'CallbackContent'=>var_export($rst,true),
//          'SendContent'=>$body['content'],
//          'DeviceId'=>$body['device_id'],
//          );
        //  service('db')->builder()->insert('ljw_wechat_test',$data);
        if (isset($rst['ret']) && $rst['ret'] == 0) {
            service('log')->addInfo('[Wechat][Device] 设备消息发送成功');
            return true;
        }
        service('log')->addError('[Wechat][Device] 设备消息发送失败');
        return false;
    }

    /**
     * 请求微信Api.
     * @param string $url api 地址
     * @param array $body 请求参数
     * @return array
     */
    protected function request($url, $body)
    {
        $this->refreshAccessToken();

        $client = new \GuzzleHttp\Client();
        $resp = $client->request('POST', $url, [
            'query' => [
                'access_token' => $this->accessToken,
            ],
            'body' => json_encode($body),
        ]);
        $contents = $resp->getBody()->getContents();
        $rst = json_decode($contents, true);

        service('log')->addDebug('[Wechat][Device][Api]', [
            'url' => $url,
            'access_token' => $this->accessToken,
            'body' => $body,
            'response' => $contents,
        ]);

        return $rst;
    }

    private function refreshAccessToken()
    {
        if (! empty($this->accessToken) && $this->expireTime > time()) {
            return;
        }

        $redis = service('redis');

        $this->accessToken = $redis->get(ENV . '-Wechat-' . $this->appId . '-AccessToken');
        $this->expireTime = $redis->get(ENV . '-Wechat-' . $this->appId . '-AccessToken-ExpiresAt');
    }
}
