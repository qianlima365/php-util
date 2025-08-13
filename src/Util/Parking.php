<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * 停车场服务
 */
class Parking
{
    /**
     * 获取停车Api Server.
     * @return string
     */
    public static function getApiServer()
    {
        return config('parking_api')['server'];
    }

    /**
     * 获取预支付信息.
     * @param string $parkingId 停车场Id
     * @param string $enterNumber 进厂车牌号
     * @param int $enterTime 进厂时间
     * @param array $options
     *                       - ThirdEnterChannelId
     * @return \Tsl\Result
     */
    public static function getPrePaymentInfo($parkingId, $enterNumber, $enterTime, $options = [])
    {
        $server = self::getApiServer();

        $form_params = [
            'ParkingId' => $parkingId,
            'EnterTime' => $enterTime,
            'EnterNumber' => $enterNumber,
        ];

        $form_params = array_merge($form_params, $options);

        try {
            $client = new \GuzzleHttp\Client();
            $resp = $client->request('POST', $server . 'GetPrePaymentInfo', [
                'form_params' => $form_params,
            ]);

            $body = $resp->getBody();
            service('log')->addInfo('[Api][Parking][GetPrePaymentInfo] form_params=' . json_encode($form_params) . ' response=' . $body);
            $json = json_decode($body, true);
            if (! $json) {
                $error_messsage = __('system_error');
                return Tsl\Result::error(-1, $error_messsage);
            }
            return new \Tsl\Result($json['ErrorCode'], $json['Message'], $json['Data']);
        } catch (\Exception $e) {
            service('log')->addInfo('GetPrePaymentInfo ' . $e->getMessage(), $form_params);
            $error_messsage = __('system_error');
            return \Tsl\Result::error(-1, $error_messsage);
        }
    }

    /**
     * 支付成功通知停车场.
     * @param string $parkingId 停车场Id
     * @param array $options
     *                       - EnterNumber 进厂车牌号
     *                       - EnterTime   进厂时间
     *                       - Amount      费用总额
     *                       - PayTime     支付时间
     */
    public static function paymentNotification($parkingId, $options = [])
    {
        $server = self::getApiServer();

        $form_params = [
            'ParkingId' => $parkingId,
        ];
        $form_params = array_merge($form_params, $options);

        try {
            $client = new \GuzzleHttp\Client();

            $resp = $client->request('POST', $server . 'PayCallback', [
                'form_params' => $form_params,
            ]);
            $body = $resp->getBody();
            service('log')->addInfo('[Api][Parking][PaymentNotification] form_params=' . json_encode($form_params) . ' response=' . $body);
            $json = json_decode($body, true);
            if (! $json) {
                $error_messsage = __('system_error');
                return Tsl\Result::error(-1, $error_messsage);
            }
            return new \Tsl\Result($json['ErrorCode'], $json['Message'], $json['Data']);
        } catch (\Exception $e) {
            service('log')->addInfo('PaymentNotification' . $e->getMessage(), $form_params);
            $error_messsage = __('system_error');
            return \Tsl\Result::error(-1, $error_messsage);
        }
    }
}
