<?php

declare(strict_types=1);


namespace Tsl\Util;

class Developer
{
    public static function request($api, $form)
    {
        $url = config('develop_api', 'url');
        $client = new \GuzzleHttp\Client();
        try {
            $response = $client->request('POST', $url . $api, [
                'form_params' => $form,
            ]);
        } catch (\Exception $e) {
            var_dump($e);
            exit;
        }

        $result = json_decode($response->getBody(), true);

        // var_dump($result);exit;
        if (! $result) {
            return \Tsl\Result::error($result['ErrorCode'], $result['Message']);
        }
        if ($result['ErrorCode'] == 0) {
            return  \Tsl\Result::success($result['Data']);
        }
        return \Tsl\Result::error($result['ErrorCode'], $result['Message']);
    }

    public static function openApi($api, $form)
    {
        $url = config('develop_api', 'url');
        $client = new \GuzzleHttp\Client();
        $data = $form;
        ksort($data);
        $payload = '';
        foreach ($data as $key => $value) {
            $payload .= $key . '=' . $value . '&';
        }
        $payload = substr($payload, 0, -1);
        $payload .= $form['ProductKey'];
        $payload = mb_strtolower($payload, 'UTF-8');
        $SignData = md5($payload);
        $form['SignData'] = $SignData;
        try {
            $response = $client->request('POST', $url . $api, [
                'form_params' => $form,
            ]);
            service('log')->addInfo('[Developer_Openapi] ' . 'result : ' . $response->getBody()->getContents());
        } catch (\Exception $e) {
            service('log')->addError('Developer_Openapi_ERROR_params :[' . $api . '] =>' . json_encode($form) . '; exception=' . $e->getMessage());
            var_dump($e->getMessage());
            exit;
        }

        $result = json_decode($response->getBody(), true);
        service('log')->addInfo('[Developer][request] api' . $api . ' form=' . json_encode($form) . ' result=' . json_encode($result));

        //var_dump($response);exit;
        if (! $result) {
            return \Tsl\Result::error($result['ErrorCode'], $result['Message']);
        }
        if ($result['ErrorCode'] == 0) {
            return  \Tsl\Result::success($result['Data']);
        }
        return \Tsl\Result::error($result['ErrorCode'], $result['Message']);
    }
}
