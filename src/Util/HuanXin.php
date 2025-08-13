<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 百度地图SDK.
 */
class HuanXin
{
    protected $configs;

    public function __construct($configs)
    {
        $this->configs = $configs;
        $this->url = 'https://a1.easemob.com/' . $this->configs['org_name'] . '/' . $this->configs['app_name'];

        $url = $this->url . '/token';
        $data = [
            'grant_type' => 'client_credentials',
            'client_id' => $this->configs['ClientId'],
            'client_secret' => $this->configs['ClientSecret'],
        ];
        $rs = json_decode($this->curl($url, $data), true);
        $this->token = $rs['access_token'];
    }

    /*
    * 注册IM用户(授权注册)
    */
    public function hx_register($username, $password, $nickname)
    {
        $url = $this->url . '/users';
        $data = [
            'username' => $username,
            'password' => $password,
            'nickname' => $nickname,
        ];
        $header = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->token,
        ];
        return $this->curl($url, $data, $header, 'POST');
    }

    /*
    * 给IM用户的添加好友
    */
    public function hx_contacts($owner_username, $friend_username)
    {
        $url = $this->url . "/users/{$owner_username}/contacts/users/{$friend_username}";
        $header = [
            'Authorization: Bearer ' . $this->token,
        ];
        return $this->curl($url, '', $header, 'POST');
    }

    /*
    * 解除IM用户的好友关系
    */
    public function hx_contacts_delete($owner_username, $friend_username)
    {
        $url = $this->url . "/users/{$owner_username}/contacts/users/{$friend_username}";
        $header = [
            'Authorization: Bearer ' . $this->token,
        ];
        return $this->curl($url, '', $header, 'DELETE');
    }

    /*
    * 往 IM 用户的黑名单中加人
    */
    public function hx_block($owner_username, $block_username)
    {
        $url = $this->url . "/users/{$owner_username}/blocks/users";
        $data = [
            'usernames' => [$block_username],
        ];
        $header = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->token,
        ];
        return $this->curl($url, $data, $header, 'POST');
    }

    /*
    * 从 IM 用户的黑名单中减人
    */
    public function hx_unblock($owner_username, $block_username)
    {
        $url = $this->url . "/users/{$owner_username}/blocks/users/{$block_username}";
        $header = [
            'Authorization: Bearer ' . $this->token,
        ];
        return $this->curl($url, '', $header, 'DELETE');
    }

    /*
    * 获取IM用户[单个]
    */
    public function hx_user_info($username)
    {
        $url = $this->url . "/users/{$username}";
        $header = [
            'Authorization: Bearer ' . $this->token,
        ];
        return $this->curl($url, '', $header, 'GET');
    }

    /*
    * 删除IM用户[单个]
    */
    public function hx_user_delete($username)
    {
        $url = $this->url . "/users/{$username}";
        $header = [
            'Authorization: Bearer ' . $this->token,
        ];
        return $this->curl($url, '', $header, 'DELETE');
    }

    /*
    * 修改用户昵称
    */
    public function hx_user_update_nickname($username, $nickname)
    {
        $url = $this->url . "/users/{$username}";
        $header = [
            'Authorization: Bearer ' . $this->token,
        ];
        $data['nickname'] = $nickname;
        return $this->curl($url, $data, $header, 'PUT');
    }

    /*
    *
    * curl
    */
    private function curl($url, $data, $header = false, $method = 'POST')
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        if ($header) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        }
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        return curl_exec($ch);
    }
}
