<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * User Agent Util
 * 仅在部分微信浏览器下测试过.
 */
class UserAgent
{
    protected $ua;

    /**
     * Os Type 0-unknow, 1-iOS, 2-Android.
     * @var int
     */
    protected $osType = 0;

    protected $osVersion = '';

    protected $deviceModel = '';

    protected $appType = '';

    protected $appVersion = '';

    public function __construct($ua = '')
    {
        $this->ua = empty($ua) ? $_SERVER['HTTP_USER_AGENT'] : $ua;

        $matchs = [];

        if (preg_match('/Android\s(\S*);/', $this->ua, $matchs)) {
            $this->osType = 2;
            $this->osVersion = $matchs[1];
            if (preg_match('/\(.*;.*;\s(.*?)\)/', $this->ua, $matchs)) {
                $this->deviceModel = $matchs[1];
            }
        } elseif (preg_match('/iPhone OS (.*?)\s.*?\)/', $this->ua, $matchs)) {
            $this->osType = 1;
            $this->osVersion = $matchs[1];
        }

        if (preg_match('/MicroMessenger\/(\S*?)\s/', $this->ua, $matchs)) {
            $this->appType = 'Wechat';
            $this->appVersion = $matchs[1];
        }
    }

    public function isWechat()
    {
        return boolval($this->appType == 'Wechat');
    }

    public function getAppType()
    {
        return $this->appType;
    }

    public function getAppVersion()
    {
        return $this->appVersion;
    }

    public function isAndroid()
    {
        return boolval($this->osType == 2);
    }

    public function isIOS()
    {
        return boolval($this->osType == 1);
    }

    public function getOsType()
    {
        return $this->osType;
    }

    public function getOsVersion()
    {
        return $this->osVersion;
    }

    public function getDeviceModel()
    {
        return $this->deviceModel;
    }
}
