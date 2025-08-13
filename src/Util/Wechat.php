<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 微信工具.
 */
class Wechat
{
    /**
     * 微信配置.
     * @var array
     */
    protected $config;

    /**
     * 微信 access_token.
     * @var string
     */
    protected $accessToken;

    /**
     * 实例.
     * @var \Tsl\Util\Wechat
     */
    private static $_instance;

    private function __construct()
    {
        $configs = include __DIR__ . '/../../wechat/config/config.php';
        $this->config = $configs['wechat'];
        $this->accessToken = service('redis')->get(ENV . '-Wechat-' . $this->config['app_id'] . '-AccessToken');
    }

    public static function getInstance()
    {
        if (! (self::$_instance instanceof self)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * 推送模板消息给用户.
     * @param string $uid 用户Id
     * @param string $templateId 模板Id
     * @param array $data 模板数据
     * @param mixed $url
     * @return \Tsl\Result
     */
    public function sendTemplateMessageToUser($uid, $templateId, $url, $data)
    {
        $db = service('db');
        $wechatUser = $db->builder()
            ->select('Id, UserId, OpenId')
            ->from('C_UserWechat')
            ->where('UserId = :UserId', [
                ':UserId' => $uid,
            ])->queryRow();

        if (! $wechatUser) {
            return \Tsl\Result::error(-1, '微信用户不存在!');
        }

        $body = [
            'touser' => $wechatUser['OpenId'],
            'template_id' => $templateId,
            'url' => $url,
            'data' => $data,
        ];

        try {
            $client = new \GuzzleHttp\Client();
            $resp = $client->request('POST', 'https://api.weixin.qq.com/cgi-bin/message/template/send', [
                'query' => [
                    'access_token' => $this->accessToken,
                ],
                'body' => json_encode($body),
            ]);
            $rst = json_decode($resp->getBody(), true);
            service('log')->addInfo('[Wechat][TemplateMessage][Api] body=' . json_encode($body) . ' access_token=' . $this->accessToken . ' response=' . $resp->getBody());
            if (isset($rst['errcode']) && $rst['errcode'] == 0) {
                return \Tsl\Result::success($rst['msgid']);
            }
        } catch (\Exception $e) {
            service('log')->addError('[Wechat][TemplateMessage][Api] body=' . json_encode($body) . ' access_token=' . $this->accessToken . ' exception=' . $e->getMessage());
        }
    }
}
