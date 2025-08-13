<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 开门消息.
 */
class LockOperationResult
{
    public static $map = [
        'app' => [
            '-1' => '取消开门',
            '2001' => '连接成功',
            '2002' => '操作成功',
            '2003' => '开门成功',
            '3001' => '连接失败',
            '3002' => '数据解析失败',
            '3003' => '接收底层数据异常',
            '3004' => '钥匙数据异常',
            '3005' => '不支持蓝牙3.0通信',
            '3006' => '不支持蓝牙4.0通信',
            '3007' => '蓝牙模块死机',
            '3008' => '发送数据异常',
            '3009' => '读取数据异常',
            '4001' => '密码错误',
            '4002' => '门锁已清除',
            '4003' => '室内已反锁',
            '4004' => '钥匙已禁用',
            '4005' => '钥匙配对已满',
            '4006' => '网络异常钥匙验证失败',
            '4007' => '钥匙已过期',
            '4008' => '钥匙被撤销',
            '4009' => '未按设置键',
        ],
        'card' => [
            '0' => '成功',
            '1' => '失败',
        ],
    ];

    /**
     * [getMessage description].
     * @param [type] $code [description]
     * @param string $type [description]
     * @return string
     */
    public static function getMessage($code, $type = 'app')
    {
        if (isset(self::$map[$type][$code])) {
            return self::$map[$type][$code];
        }
        return '';
    }
}
