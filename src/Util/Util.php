<?php

declare(strict_types=1);


namespace Tsl\Util;


class Util
{
    public static function DebugLog($funcName)
    {
        $log = [
            'RequestId' => empty($_SERVER['HTTP_X_Request_ID']) ? '' : $_SERVER['HTTP_X_Request_ID'],
            'Function' => $funcName,
            'Date' => date('Y-m-d H:i:s'),
            'microtime' => microtime(true),
        ];

        $logFile = '/data/log/Debug201803.log';
        //  @file_put_contents($logFile, json_encode($log) . PHP_EOL, FILE_APPEND);
    }

    /**
     * 格式化头像地址
     *
     * @param string $v
     *
     * @return string
     */
    public static function formatAvatarUrl($v)
    {
        if ($v && $v[0] === '/') {
            return config('storage', 'v1_server') . $v;
        }

        return $v;
    }

    /**
     * 解析手机号.
     *
     * @param string $input
     * @param string $defaultCountryCode 默认国家码
     *
     * @return array
     */
    public static function parsePhone($input, $defaultCountryCode = '86')
    {
        if (preg_match('/^\+([\d+]{1,4})\s(.*)$/', $input, $match)) {
            $countryCode = $match[1];
            $phone = $match[2];
        } else {
            $countryCode = $defaultCountryCode;
            $phone = $input;
        }

        $phone = strtr($phone, [
            '-' => '',
            ' ' => '',
        ]);

        if (!preg_match('/^\d+$/', $phone)) {
            return false;
        }
        $checkPhone = self::checkPhone($phone, $countryCode);
        if (!$checkPhone) {
            return false;
        }

        return [$countryCode, $phone];
    }

    /**
     * 检查验证码
     * @see https://github.com/VincentSit/ChinaMobilePhoneNumberRegex
     *
     * @param int $phone
     * @param int $countryCode
     *
     * @return bool
     */
    public static function checkPhone($phone, $countryCode = '86')
    {
        if ($countryCode == '86') {
            // return (bool)preg_match('/^(?=\d{11}$)^1(?:3\d|5[^4\D]|7[^249\D]|8\d|47|99|66)\d{8}$/', $phone);
            return (bool)preg_match('/^(?=\d{11}$)^1\d{10}$/', $phone);
        }
        if ($countryCode == '1') {
            return (bool)preg_match('/^(([2-9][0-9]{2}))[2-9][0-9]{2}[0-9]{4}$/i', $phone);
        }
        if ($countryCode == '82') {
            return (bool)preg_match('/^010\d+$/i', $phone);
        }
        if ($countryCode == '852' || $countryCode == '853') {
            ///香港 澳门 8位数
            return (bool)preg_match('/^\d{8}$/i', $phone);
        }
        if ($countryCode == '886') {
            ///台湾 10位数
            return (bool)preg_match('/^\d{10}$/i', $phone);
        }

        return (bool)preg_match('/^\d+$/', $phone);
    }

    /**
     * 验证账号密码
     *
     * @param string $password
     *
     * @return
     */
    public static function validatePassword($password)
    {
        $len = strlen($password);
        if ($len > 32 || $len < 6) {
            return false;
        }

        return $password;
    }

    /**
     * 获取No, 用户订单号.
     * @return string
     */
    public static function getNo()
    {
        $time = explode(' ', microtime());
        return date('ymdHis', $time[1]) . sprintf('%03s', floor($time[0] * 1000)) . sprintf('%04s', mt_rand(0, 9999));
    }

    /**
     * 获取UUID.
     * @return string
     */
    public static function uuid()
    {
        return md5(uniqid(mt_rand() . '', true));
    }


    /**
     * 将整数转换为硬件识别的16进制.
     *
     * @param int $var
     *
     * @return string
     */
    public static function intToDeviceIntHex($var)
    {
        return implode('', array_reverse(str_split(sprintf('%08X', $var), 2)));
    }

    public static function str2hex($string)
    {
        $hex = '';
        for ($i = 0; $i < strlen($string); ++$i) {
            $hex .= (strlen(dechex(ord($string[$i]))) < 2) ? '0' . dechex(ord($string[$i])) : dechex(ord($string[$i]));
        }
        return $hex;
    }

    /*
     * 获取密码加密后的字符;
     */
    public static function GetMD5($pStr)
    {
        $data = mb_convert_encoding($pStr, 'UTF-16LE', 'UTF-8');
        $h = self::str2hex(md5($data, true));
        return strtoupper($h);
    }

    /**
     * 获取jPush;.
     *
     * @param mixed $appType
     */
    public static function getJpush($appType)
    {
        $configs = config('push');
        if (!array_key_exists($appType, $configs)) {
            return false;
        }
        $config = $configs[$appType];
        return new \JPush($config['app_key'], $config['secret'], null);
    }

    /*
     * 根据日期,获取年龄
     */
    public static function getAgeByDate($date)
    {
        if (empty($date)) {
            return 0;
        }
        $ageTime = time() - strtotime($date);
        $age = $ageTime / (3600 * 24 * 365);
        return intval($age);
    }

    /*
     * 根据日期,获取星座
     */
    public static function getXingzuoByDate($date)
    {
        if (empty($date)) {
            return '';
        }
        $date = date('m-d', strtotime($date));

        if ('03-21' <= $date && $date <= '04-19') {
            return __('Aries');
        }
        if ('04-20' <= $date && $date <= '05-20') {
            return __('Taurus');
        }
        if ('05-21' <= $date && $date <= '06-21') {
            return __('Gemini');
        }
        if ('06-22' <= $date && $date <= '07-22') {
            return __('Cancer');
        }
        if ('07-23' <= $date && $date <= '08-22') {
            return __('Leo');
        }
        if ('08-23' <= $date && $date <= '09-22') {
            return __('Virgo');
        }
        if ('09-23' <= $date && $date <= '10-23') {
            return __('Libra');
        }
        if ('10-24' <= $date && $date <= '11-22') {
            return __('Scorpio');
        }
        if ('11-23' <= $date && $date <= '12-21') {
            return __('Sagittarius');
        }
        if ('12-22' <= $date && $date <= '12-31') {
            return __('Capricornus');
        }
        if ('01-01' <= $date && $date <= '01-19') {
            return __('Capricornus');
        }
        if ('01-20' <= $date && $date <= '02-18') {
            return __('Aquarius');
        }
        if ('02-19' <= $date && $date <= '03-20') {
            return __('Pisces');
        }
        return '';
    }

    /*
     * 根据百度坐标获取距离
     */
    public static function getDistanceByLatitudeAndLongitude($lat1, $lng1, $lat2, $lng2)
    {
        $lat1 = floatval($lat1);
        $lng1 = floatval($lng1);
        $lat2 = floatval($lat2);
        $lng2 = floatval($lng2);

        $PI = 3.1415926535898;
        $EARTH_RADIUS = 6378.137; //地球半径（单位：千米）
        $radLat1 = $lat1 * ($PI / 180);
        $radLat2 = $lat2 * ($PI / 180);
        $a = $radLat1 - $radLat2;
        $b = ($lng1 * ($PI / 180)) - ($lng2 * ($PI / 180));
        $s = 2 * asin(sqrt(pow(sin($a / 2), 2) + cos($radLat1) * cos($radLat2) * pow(sin($b / 2), 2)));
        $s = $s * $EARTH_RADIUS;
        //$s = round($s * 10000000) / 10000000;
        if ($s < 1) {
            $s = round(($s * 1000)) . __('m');
        } elseif ($s > 1 && $s < 100) {
            $s = round($s, 1) . __('km');
        } else {
            $s = __('over_100km');
        }
        return $s;
    }

    /*
     * 获取用户头像
     */
    public static function getUserPhoto($PhotoUrl)
    {
        if ($PhotoUrl == '/images/defaultlogo.png' || $PhotoUrl == null) {
            $result = '';
        }
        if ($PhotoUrl) {
            if (!preg_match('/^http:\/\//', $PhotoUrl)) {
                $urlPrefix = (ENV === 'prod') ? 'http://file.tslsmart.com' : 'http://file.test.tslsmart.com';
                $result = $urlPrefix . $PhotoUrl;
            } else {
                $result = $PhotoUrl;
            }
        }
        return $result;
    }

    /**
     * get (today, yesterday, thismonth, lastmonth, thisyear, lastyear) timestamp.
     *
     * @param  [type] $str [description]
     * @param mixed $min
     * @param mixed $max
     *
     * @return [type] [description]
     */
    public static function getTimeFromString($str, $min = 0, $max = PHP_INT_MAX)
    {
        $time = false;
        switch (strtolower($str)) {
            case 'today':
                $time = strtotime(date('Y-m-d 00:00:00'));
                break;
            case 'yesterday':
                $time = strtotime('-1 day', strtotime(date('Y-m-d 00:00:00')));
                break;
            case 'thismonth':
                $time = strtotime(date('Y-m-01 00:00:00'));
                break;
            case 'lastmonth':
                $time = strtotime('-1 month', strtotime(date('Y-m-01 00:00:00')));
                break;
            case 'thisyear':
                $time = strtotime(date('Y-01-01 00:00:00'));
                break;
            case 'lastyear':
                $time = strtotime('-1 year', strtotime(date('Y-01-01 00:00:00')));
                break;
            case 'now':
                $time = time();
                break;
            default:
                $array = explode(',', $str);
                $date = date($array[0]);
                if (isset($array[1])) {
                    $time = strtotime($array[1], strtotime($date));
                } else {
                    $time = strtotime($date);
                }
                break;
        }
        if ($time === false) {
            if (preg_match('/^[\+|\-][0-9]{1,}$/', $str)) {
                $time = time() + intval($str);
            } elseif (is_numeric($str)) {
                $time = intval($str);
            }
        }

        if ($time > $max) {
            $time = $max;
        } elseif ($time < $min) {
            $time = $min;
        }

        return $time;
    }

    /*
     * 检查是否屏蔽社交
     */
    public static function blockSocial($UserId, $village = '')
    {
        $map = new \Tsl\Util\CaseInsensitiveMap($_POST);
        $UserId = $map['UserId'];

        $VillageBlockList = [
            '6b975e172cbc4dc8a8f7223b492484a7', //测试环境 屏蔽社交专用
            '38be788a3b384819b133c59a29e20e8c', //正式环境 新城国际公寓一期
            '2c06498b7a1a42d199b0e465ee5bd9bc', //正式环境 新城国际公寓三期
            '8dd7f700d42b446e9669feccc310d61f', //正式环境 新城国际公寓二期
            '00936ceb35ae49e0abf3d150e4baad25', //正式环境 新城国际公寓二组团期
            '1ad75d1da4fd40638c5267a7ada79414', //正式环境 新城国际公寓测试已停用
        ];
        $result = false;
        $BlocksVillage = '(';
        foreach ($VillageBlockList as $VillageId) {
            $BlocksVillage .= "'" . $VillageId . "',";
        }
        $BlocksVillage .= ')';

        $userVillage = service('db')->builder()
            ->select('H.Village_Id')
            ->from('P_HouseholdsInfo AS H')
            ->leftJoin('C_UserInfo AS U', 'U.PhoneNum = H.ContactPhoneNum')
            ->where('H.State = 0
                AND U.Id = :UserId', [
                ':UserId' => $UserId,
            ])
            ->queryColumn();

        foreach ($VillageBlockList as $VillageId) {
            if (in_array($VillageId, $userVillage)) {
                $result = true;
            }
        }
        return $result;
    }

    /*
     * 更具身份证获取用户信息
     */
    public static function getUserBirthFromIC($IC)
    {
        $result = [];
        if ($IC) {
            $result['Birthday'] = strtotime(strlen($IC) == 15 ? ('19' . substr($IC, 6, 6)) : substr($IC, 6, 8));
            $result['Sex'] = substr($IC, (strlen($IC) == 15 ? -2 : -1), 1) % 2 ? 1 : 0;
        }
        return $result;
    }

    /*
     * 校验身份证
     */
    public static function isCreditNo($vStr)
    {
        $vCity = [
            '11', '12', '13', '14', '15', '21', '22',
            '23', '31', '32', '33', '34', '35', '36',
            '37', '41', '42', '43', '44', '45', '46',
            '50', '51', '52', '53', '54', '61', '62',
            '63', '64', '65', '71', '81', '82', '91',
        ];
        if (!preg_match('/^([\d]{17}[xX\d]|[\d]{15})$/', $vStr)) {
            return false;
        }
        if (!in_array(substr($vStr, 0, 2), $vCity)) {
            return false;
        }
        $vStr = preg_replace('/[xX]$/i', 'a', $vStr);
        $vLength = strlen($vStr);
        if ($vLength == 18) {
            $vBirthday = substr($vStr, 6, 4) . '-' . substr($vStr, 10, 2) . '-' . substr($vStr, 12, 2);
        } else {
            $vBirthday = '19' . substr($vStr, 6, 2) . '-' . substr($vStr, 8, 2) . '-' . substr($vStr, 10, 2);
        }
        if (date('Y-m-d', strtotime($vBirthday)) != $vBirthday) {
            return false;
        }
        if ($vLength == 18) {
            $vSum = 0;
            for ($i = 17; $i >= 0; --$i) {
                $vSubStr = substr($vStr, 17 - $i, 1);
                $vSum += (pow(2, $i) % 11) * (($vSubStr == 'a') ? 10 : intval($vSubStr, 11));
            }
            if ($vSum % 11 != 1) {
                return false;
            }
        }
        return true;
    }

    /**
     * 计算两点地理坐标之间的距离.
     *
     * @param Decimal $longitude1 起点经度
     * @param Decimal $latitude1 起点纬度
     * @param Decimal $longitude2 终点经度
     * @param Decimal $latitude2 终点纬度
     * @param int $unit 单位 1:米 2:公里
     * @param int $decimal 精度 保留小数位数
     *
     * @return Decimal
     */
    public static function getDistance($longitude1, $latitude1, $longitude2, $latitude2, $unit = 2, $decimal = 2)
    {
        $EARTH_RADIUS = 6370.996; // 地球半径系数
        $PI = 3.1415926;

        $radLat1 = $latitude1 * $PI / 180.0;
        $radLat2 = $latitude2 * $PI / 180.0;

        $radLng1 = $longitude1 * $PI / 180.0;
        $radLng2 = $longitude2 * $PI / 180.0;

        $a = $radLat1 - $radLat2;
        $b = $radLng1 - $radLng2;

        $distance = 2 * asin(sqrt(pow(sin($a / 2), 2) + cos($radLat1) * cos($radLat2) * pow(sin($b / 2), 2)));
        $distance = $distance * $EARTH_RADIUS * 1000;

        if ($unit == 2) {
            $distance = $distance / 1000;
        }

        return round($distance, $decimal);
        // return abs(round($distance, $decimal));
    }

    /**
     * 判断是否合法车牌号.
     *
     * @param string $plateNumber 车牌号
     *
     * @return bool
     */
    public function isPlateNumber($plateNumber)
    {
        if (empty($plateNumber)) {
            return false;
        }

        #匹配民用车牌和使馆车牌
        # 判断标准
        # 1，第一位为汉字省份缩写
        # 2，第二位为大写字母城市编码
        # 3，后面是5位仅含字母和数字的组合

        $regular = '/[京津冀晋蒙辽吉黑沪苏浙皖闽赣鲁豫鄂湘粤桂琼川贵云渝藏陕甘青宁新使]{1}[A-Z]{1}[0-9a-zA-Z]{5}$/u';
        preg_match($regular, $plateNumber, $match);
        if (isset($match[0])) {
            return true;
        }

        #匹配特种车牌(挂,警,学,领,港,澳)
        #参考 https://wenku.baidu.com/view/4573909a964bcf84b9d57bc5.html

        $regular = '/[京津冀晋蒙辽吉黑沪苏浙皖闽赣鲁豫鄂湘粤桂琼川贵云渝藏陕甘青宁新]{1}[A-Z]{1}[0-9a-zA-Z]{4}[挂警学领港澳]{1}$/u';
        preg_match($regular, $plateNumber, $match);
        if (isset($match[0])) {
            return true;
        }

        #匹配武警车牌
        #参考 https://wenku.baidu.com/view/7fe0b333aaea998fcc220e48.html

        $regular = '/^WJ[京津冀晋蒙辽吉黑沪苏浙皖闽赣鲁豫鄂湘粤桂琼川贵云渝藏陕甘青宁新]?[0-9a-zA-Z]{5}$/ui';
        preg_match($regular, $plateNumber, $match);
        if (isset($match[0])) {
            return true;
        }

        #匹配军牌
        #参考 http://auto.sina.com.cn/service/2013-05-03/18111149551.shtml

        $regular = '/[A-Z]{2}[0-9]{5}$/';
        preg_match($regular, $plateNumber, $match);
        if (isset($match[0])) {
            return true;
        }

        return false;
    }

    ///信息脱敏
    public static function Desensitization($type, $content)
    {
        if (empty($content)) {
            return $content;
        }
        if ($type == 1) {
            ///姓名
            if (mb_strlen($content, 'utf-8') == 1) {
                return '*';
            }
            if (mb_strlen($content, 'utf-8') == 2) {
                return '*' . mb_substr($content, 1, 1, 'utf-8');
            }
            return '**' . mb_substr($content, mb_strlen($content, 'utf-8') - 1, 1, 'utf-8');
        }
        if ($type == 2) {
            ////手机号
            return substr($content, 0, 3) . '****' . substr($content, -4);
        }
        if ($type == 3) {
            ////身份证号
            return substr($content, 0, 4) . '****' . substr($content, -4);
        }
    }

    ///minio上传文件封装
    public static function UploadImg($prefix, $file_path)
    {
        $key = $prefix . '_' . date('YmdHis') . '_' . self::uuid() . '.png';

        $re = \Tsl\Util\Minio::uploadOjbectByUrl($file_path, $key);
        if ($re) {
            $img_url = \Tsl\Util\Minio::getObjectUrl($key);
            return ['status' => 1, 'img_key' => $key, 'img_url' => $img_url]; ///成功
        }
        return ['status' => 2]; ///错误
    }

    ///minio上传文件封装（传二进制字符）
    public static function UploadImgByContents($prefix, $data, $format = 'png')
    {
        $key = 'Capture/' . date('ymd') . '/' . $prefix . '_' . date('mdHis') . '_' . self::uuid() . '.' . $format;
        $re = \Tsl\Util\Minio::uploadByContents($data, $key);
        if ($re) {
            ///上传成功
            return $key;
        }
        ///上传失败
        return false;
    }

    ///minio获取文件地址
    public static function GetFileUrl($key)
    {
        if (empty($key)) {
            return '';
        }
        return \Tsl\Util\Minio::getObjectUrl($key);
    }

    /**
     * 检查文件是否存在.
     *
     * @param $file
     *
     * @return bool
     */
    public static function FileExits($file)
    {
        // 远程文件
        if (strtolower(substr($file, 0, 4)) == 'http') {
            $header = get_headers($file, true);
            return isset($header[0]) && (strpos($header[0], '200') || strpos($header[0], '304'));
            // 本地文件
        }
        return file_exists($file);
    }

    public static function getDefaultPassword()
    {
        $all['num'] = '0123456789';
        $all['low_char'] = 'abcdefghijklmnopqrstuvwxyz';
        $all['upper_char'] = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $all['mark'] = '!@#$%^&*';

        $password = '';

        foreach ($all as $item) {
            $password .= substr(str_shuffle($item), 0, 2);
        }

        return str_shuffle($password);
    }
  
    public static function getFileContents($url){
        if(empty($url)){
            return false;
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $r = curl_exec($ch);
        curl_close($ch);
        return $r;
    }

}
