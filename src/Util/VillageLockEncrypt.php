<?php

declare(strict_types=1);


namespace Tsl\Util;


class VillageLockEncrypt
{
    private static $_subKey = [[]];

    #region 常量
    private static $BitIp = [25, 17, 54, 33, 9, 38, 34, 1, 11, 48, 29, 56, 27, 50, 51, 40, 19, 58, 21, 5, 44, 31, 45, 7, 61, 47, 13, 57, 23, 15, 53, 46, 24, 16, 8, 39, 0, 26, 18, 10, 2, 49, 12, 4, 36, 30, 14, 6, 41, 59, 63, 22, 62, 32, 37, 42, 28, 20, 43, 52, 3, 35, 60, 55];

    private static $BitCp = [36, 7, 40, 60, 43, 19, 47, 23, 34, 4, 39, 8, 42, 26, 46, 29, 33, 1, 38, 16, 57, 18, 51, 28, 32, 0, 37, 12, 56, 10, 45, 21, 53, 3, 6, 61, 44, 54, 5, 35, 15, 48, 55, 58, 20, 22, 31, 25, 9, 41, 13, 14, 59, 30, 2, 63, 11, 27, 17, 49, 62, 24, 52, 50];

    private static $BitPmc = [
        [56, 0, 53, 29, 17, 44, 24, 8, 20, 23, 43, 16, 7, 46, 36, 57, 2, 19, 42, 35, 32, 15, 31, 26, 54, 60, 33, 9, 38, 11, 61, 30, 10, 47, 40, 5, 52, 25, 41, 27, 62, 63, 6, 58, 13, 21, 3, 28, 18, 49, 55, 59, 39, 51, 12, 37, 14, 1, 4, 34, 22, 45, 48, 50],
        [63, 10, 47, 58, 39, 38, 51, 42, 23, 54, 3, 21, 14, 55, 49, 29, 37, 28, 56, 40, 61, 43, 60, 18, 16, 57, 26, 9, 30, 34, 11, 33, 1, 27, 53, 12, 36, 48, 52, 22, 46, 8, 45, 44, 59, 15, 5, 6, 13, 24, 35, 31, 2, 62, 41, 0, 4, 25, 50, 20, 7, 17, 32, 19],
        [8, 5, 46, 4, 39, 44, 63, 52, 2, 54, 56, 62, 21, 32, 50, 48, 20, 22, 47, 57, 60, 37, 12, 34, 9, 41, 27, 11, 6, 18, 33, 14, 24, 31, 28, 55, 36, 23, 16, 40, 51, 25, 61, 43, 17, 3, 35, 53, 0, 7, 10, 58, 15, 1, 13, 19, 38, 45, 29, 42, 49, 26, 59, 30],
        [26, 52, 25, 7, 48, 49, 56, 30, 27, 11, 22, 47, 8, 16, 40, 10, 9, 24, 50, 62, 57, 44, 34, 14, 4, 55, 59, 5, 39, 23, 17, 58, 12, 3, 63, 43, 6, 20, 51, 42, 45, 28, 31, 54, 53, 1, 41, 35, 13, 60, 21, 61, 19, 2, 46, 15, 36, 33, 18, 37, 0, 32, 38, 29],
        [42, 48, 16, 38, 41, 57, 53, 3, 52, 14, 61, 33, 26, 19, 32, 58, 10, 1, 9, 24, 43, 8, 15, 5, 56, 2, 40, 36, 7, 0, 17, 20, 45, 37, 6, 13, 25, 34, 11, 27, 30, 12, 63, 31, 28, 47, 4, 51, 62, 22, 55, 44, 29, 35, 59, 23, 46, 50, 39, 60, 49, 18, 21, 54],
        [51, 44, 45, 12, 10, 19, 9, 57, 53, 0, 49, 8, 29, 7, 22, 36, 13, 58, 35, 15, 50, 23, 59, 52, 63, 4, 30, 43, 26, 33, 42, 1, 14, 24, 55, 38, 5, 32, 48, 28, 21, 31, 17, 46, 41, 47, 60, 25, 20, 11, 61, 3, 6, 16, 2, 40, 39, 18, 62, 37, 34, 27, 56, 54],
        [19, 61, 20, 15, 0, 59, 60, 12, 10, 16, 35, 36, 34, 5, 27, 8, 43, 3, 54, 7, 57, 58, 26, 56, 13, 1, 23, 50, 11, 6, 25, 22, 31, 44, 62, 53, 14, 33, 39, 48, 52, 2, 40, 41, 29, 17, 18, 4, 47, 28, 63, 24, 9, 32, 21, 46, 49, 30, 38, 37, 51, 45, 42, 55],
        [33, 24, 29, 28, 30, 51, 20, 25, 0, 57, 22, 34, 13, 44, 31, 17, 49, 16, 18, 50, 4, 48, 5, 38, 41, 12, 63, 26, 55, 37, 52, 60, 27, 9, 21, 19, 45, 39, 54, 15, 53, 7, 43, 46, 62, 11, 14, 36, 56, 1, 10, 23, 42, 61, 8, 35, 40, 59, 47, 32, 2, 58, 6, 3,
        ],
        [21, 55, 35, 48, 60, 14, 12, 7, 15, 2, 5, 29, 27, 37, 13, 8, 34, 59, 10, 49, 33, 30, 51, 47, 57, 28, 63, 3, 11, 56, 53, 44, 54, 32, 61, 24, 6, 40, 43, 46, 20, 41, 31, 38, 62, 50, 16, 17, 58, 0, 22, 18, 42, 52, 23, 39, 1, 19, 25, 9, 26, 45, 36, 4,
        ],
        [21, 44, 43, 30, 22, 27, 1, 61, 26, 20, 53, 55, 13, 7, 46, 0, 48, 60, 2, 28, 17, 36, 12, 10, 25, 49, 34, 47, 14, 19, 45, 57, 6, 33, 56, 39, 18, 37, 52, 16, 58, 41, 3, 15, 51, 9, 62, 24, 23, 32, 4, 35, 31, 8, 11, 54, 38, 40, 63, 29, 5, 42, 59, 50],
        [59, 26, 54, 18, 31, 43, 23, 34, 13, 53, 19, 55, 36, 32, 38, 60, 37, 7, 2, 39, 20, 63, 8, 9, 28, 14, 50, 46, 21, 6, 47, 35, 22, 17, 41, 27, 16, 0, 5, 57, 45, 56, 29, 10, 49, 12, 42, 25, 24, 11, 40, 4, 30, 1, 52, 61, 58, 51, 3, 44, 62, 33, 15, 48,
        ],
        [48, 60, 32, 34, 55, 30, 46, 52, 56, 38, 6, 17, 5, 54, 15, 11, 44, 9, 10, 43, 53, 39, 19, 18, 33, 28, 41, 29, 12, 24, 14, 47, 23, 7, 31, 59, 62, 50, 13, 4, 61, 36, 3, 0, 49, 35, 2, 37, 42, 63, 21, 25, 8, 45, 16, 40, 22, 58, 1, 51, 20, 26, 27, 57],
        [11, 44, 10, 0, 57, 23, 52, 58, 15, 31, 24, 20, 25, 13, 30, 3, 2, 54, 5, 47, 36, 17, 8, 22, 38, 50, 7, 21, 40, 33, 37, 14, 43, 46, 27, 9, 60, 16, 61, 28, 59, 56, 63, 19, 32, 18, 48, 26, 62, 45, 51, 42, 49, 1, 35, 12, 39, 41, 55, 6, 29, 53, 34, 4,
        ],
        [11, 42, 45, 51, 32, 1, 9, 35, 7, 12, 53, 8, 20, 41, 54, 62, 55, 38, 15, 26, 5, 16, 39, 10, 19, 21, 33, 6, 61, 17, 63, 28, 58, 0, 48, 3, 23, 29, 37, 44, 13, 43, 27, 60, 36, 22, 30, 25, 4, 59, 34, 47, 2, 24, 46, 50, 52, 31, 18, 40, 57, 14, 49, 56,
        ],
        [47, 23, 35, 5, 6, 57, 12, 10, 31, 21, 51, 37, 33, 22, 1, 24, 17, 39, 58, 30, 54, 61, 63, 3, 60, 38, 40, 20, 59, 48, 2, 53, 27, 29, 19, 34, 16, 45, 26, 44, 4, 25, 32, 0, 15, 55, 36, 46, 43, 42, 7, 41, 11, 56, 18, 9, 14, 50, 13, 28, 8, 49, 62, 52,
        ],
        [32, 53, 46, 30, 42, 17, 44, 25, 12, 60, 10, 41, 27, 11, 57, 31, 9, 63, 34, 4, 47, 56, 48, 54, 1, 40, 45, 8, 5, 22, 35, 33, 7, 36, 26, 3, 58, 50, 49, 15, 37, 19, 61, 52, 0, 21, 23, 39, 62, 29, 51, 55, 13, 18, 24, 2, 38, 43, 6, 14, 16, 20, 28, 59,
        ],
    ];

    public static function EncryStrHex($str, $key = '1986102920120303')
    {
        $strResult = '';
        $temp;
        $s = '';
        $k = '';
        for ($i = 0; $i <= strlen($str) / 2 - 1; ++$i) {
            $temp = substr($str, $i * 2, 2);
            $b = hexdec($temp);
            $s = $s . $b . '#';
        }
        for ($i = 0; $i <= strlen($key) / 2 - 1; ++$i) {
            $temp = substr($key, $i * 2, 2);
            $asd = hexdec($temp);
            $k = $k . $asd . '#';
        }
        $tempResult = self::EncryStr($s, $k);
        $tempArr = explode('&', $tempResult);
        for ($i = 0; $i <= count($tempArr) - 1; ++$i) {
            if ($tempArr[$i] === null || strlen(trim($tempArr[$i])) === 0) {
                continue;
            }
            $temp = dechex(intval($tempArr[$i]));
            if (strlen($temp) == 1) {
                $temp = '0' . $temp;
            }
            $strResult = $strResult . $temp;
        }
        return strtoupper($strResult);
    }

    public static function DecryStrHex($str, $key)
    {
        $strResult = '';
        $temp;
        $s = '';
        $k = '';
        $len = strlen($str);
        for ($i = 0; $i <= $len / 2 - 1; ++$i) {
            $temp = substr($str, $i * 2, 2);
            $b = hexdec($temp);
            $s = $s . $b . '#';
        }

        $len = strlen($key);
        for ($i = 0; $i <= $len / 2 - 1; ++$i) {
            $temp = substr($key, $i * 2, 2);
            $asd = hexdec($temp);
            $k = $k . $asd . '#';
        }

        $tempResult = self::DecryStr1($s, $k);
        $tempArr = explode('&', $tempResult);
        $len = count($tempArr);

        for ($i = 0; $i <= $len - 1; ++$i) {
            if ($tempArr[$i] === null || strlen(trim($tempArr[$i])) === 0) {
                continue;
            }
            $temp = dechex(intval($tempArr[$i]));
            if (strlen($temp) == 1) {
                $temp = '0' . $temp;
            }
            $strResult = $strResult . $temp;
        }
        return strtoupper($strResult);
    }

    public static function DecryStrHexBy($key)
    {
        return self::DecryStrHex($key, '1986102920120303');
    }

    public static function EncryStrHexBy($key, $k = '1986102920120303')
    {
        $remainder = strlen($key) % 16;
        if ($remainder != 0) {
            $remainder = floor(strlen($key) / 16) + 1;
            //不为16的倍数补足到16位
            for ($i = strlen($key); $i < $remainder * 16; ++$i) {
                $key = $key . '0';
            }
        }
        $magnification = strlen($key) / 16;
        $resultStr = '';
        for ($i = 0; $i < $magnification; ++$i) {
            $tempKey = substr($key, $i * 16, 16);
            $resultStr .= self::EncryStrHex($tempKey, $k);
        }
        return $resultStr;
    }

    public static function GenerateCipher($macAddress, $password, $temp = null)
    {
        if (! $macAddress || ! $password) {
            return false;
        }

        $result = '';
        $result .= $macAddress;
        if (strlen($temp) == 24) {
            $result .= $temp;
            $result .= '00000000';
        } else {
            $result .= '00000000';
            $result .= $macAddress;
            $result .= '000000000000';
        }
        $password = substr(self::DecryStrHexBy($password), 0, 6);
        $result .= $password;
        $result .= '000000';
        return self::EncryStrHexBy($result);
    }

    /**
     * 家庭门锁/酒店锁开门密文.
     * @param string $macAddress
     * @param string $password 加密后的密码
     * @param string $uuid 长度24
     * @param string $index 长度6
     * @param mixed $lockType
     */
    public static function GenerateHomeLockCipher($macAddress, $password, $uuid, $index, $lockType = 0)
    {
        if (! $macAddress || ! $password || ! $uuid || ! $index) {
            return false;
        }

        if (strlen($macAddress) != 12) {
            return false;
        }

        if (strlen($password) == 16) {
            $password = substr(self::DecryStrHexBy($password), 0, 6);
        }

        if (strlen($password) != 6) {
            return false;
        }

        if (strlen($uuid) != 24) {
            return false;
        }

        if (strlen($index) != 6) {
            return false;
        }

        if (strlen($lockType) == 1) {
            $lockType = '0' . $lockType;
        }

        $date = date('ymdHi');

        $result = $macAddress . $uuid . $password . $index . $lockType . $date;
        return self::EncryStrHexBy($result);
    }

    #endregion

    private static function InitPermutation(&$inData)
    {
        $newData = [0, 0, 0, 0, 0, 0, 0, 0];
        for ($i = 0; $i <= 63; ++$i) {
            if (($inData[self::$BitIp[$i] >> 3] & (1 << (7 - (self::$BitIp[$i] & 0x07)))) != 0) {
                $newData[$i >> 3] = $newData[$i >> 3] | (1 << (7 - ($i & 0x07)));
            }
        }
        for ($i = 0; $i <= 7; ++$i) {
            $inData[$i] = $newData[$i];
        }
    }

    private static function ConversePermutation(&$inData)
    {
        $newData = [0, 0, 0, 0, 0, 0, 0, 0];
        for ($i = 0; $i <= 63; ++$i) {
            if (($inData[self::$BitCp[$i] >> 3] & (1 << (7 - (self::$BitCp[$i] & 0x07)))) != 0) {
                $newData[$i >> 3] = $newData[$i >> 3] | (1 << (7 - ($i & 0x07)));
            }
        }
        for ($i = 0; $i <= 7; ++$i) {
            $inData[$i] = $newData[$i];
        }
    }

    private static function MakeKey($inKey)
    {
        $newData = [0, 0, 0, 0, 0, 0, 0, 0];
        $outKey = [];
        for ($i = 0; $i <= 7; ++$i) {
            for ($j = 0; $j <= 63; ++$j) {
                if (($inKey[self::$BitPmc[$i][$j] >> 3] & (1 << (7 - (self::$BitPmc[$i][$j] & 0x07)))) != 0) {
                    $b = $newData[$j >> 3] | (1 << (7 - ($j & 0x07)));
                    $newData[$j >> 3] = $b;
                }
            }
            for ($k = 0; $k <= 7; ++$k) {
                $outKey[$i][$k] = $newData[$k];
            }
            $newData = [0, 0, 0, 0, 0, 0, 0, 0];
        }
        return $outKey;
    }

    private static function DesData($desMode, &$inData, &$outData)
    {
        $i;
        $j;
        if ($desMode == TdesMode::DmEncry) {
            for ($i = 0; $i <= 7; ++$i) {
                for ($j = 0; $j <= 7; ++$j) {
                    $inData[$j] = $inData[$j] ^ self::$_subKey[$i][$j];
                }
            }
            for ($j = 0; $j <= 7; ++$j) {
                $outData[$j] = $inData[$j];
            }
        } else {
            if ($desMode == TdesMode::DmDecry) {
                for ($i = 7; $i >= 0; --$i) {
                    for ($j = 0; $j <= 7; ++$j) {
                        $inData[$j] = $inData[$j] ^ self::$_subKey[$i][$j];
                    }
                }
                for ($j = 0; $j <= 7; ++$j) {
                    $outData[$j] = $inData[$j];
                }
            }
        }
    }

    private static function EncryStr($str, $key)
    {
        $strByte = [0, 0, 0, 0, 0, 0, 0, 0];
        $outByte = [0, 0, 0, 0, 0, 0, 0, 0];
        $keyByte = [0, 0, 0, 0, 0, 0, 0, 0];
        $strResult = '';
        $sss = explode('#', $key);
        $yyy = explode('#', $str);
        for ($j = 0; $j <= 7; ++$j) {
            $keyByte[$j] = intval($sss[$j]);
        }
        self::$_subKey = self::MakeKey($keyByte);
        for ($j = 0; $j <= 7; ++$j) {
            $strByte[$j] = intval($yyy[$j]);
        }
        self::InitPermutation($strByte);
        self::DesData(TdesMode::DmEncry, $strByte, $outByte);
        for ($j = 0; $j <= 7; ++$j) {
            $strResult = $strResult . $outByte[$j] . '&';
        }
        return $strResult;
    }

    private static function DecryStr1($str, $key)
    {
        $strByte = [0, 0, 0, 0, 0, 0, 0, 0];
        $outByte = [0, 0, 0, 0, 0, 0, 0, 0];
        $keyByte = [0, 0, 0, 0, 0, 0, 0, 0];
        $strResult = '';
        $sss = explode('#', $key);
        $yyy = explode('#', $str);
        for ($j = 0; $j <= 7; ++$j) {
            $keyByte[$j] = intval($sss[$j]);
        }
        self::$_subKey = self::MakeKey($keyByte);

        for ($j = 0; $j <= 7; ++$j) {
            $strByte[$j] = intval($yyy[$j]);
        }
        self::DesData(TdesMode::DmDecry, $strByte, $outByte);
        self::ConversePermutation($outByte);
        for ($j = 0; $j <= 7; ++$j) {
            $strResult = $strResult . $outByte[$j] . '&';
        }

        return $strResult;
    }
}
