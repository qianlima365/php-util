<?php

declare(strict_types=1);


namespace Tsl\Util;

/**
 * TOTP time online password.
 */
class TOTP
{
    /* See RFC 4226 and RFC 6238 */
    protected $Algo = 'sha1';

    protected $Digits = 8;

    protected $Interval = 120;

    public function __construct()
    {
    }

    public function SetDigits($Value)
    {
        $this->Digits = $Value;
    }

    public function SetInterval($Value)
    {
        $this->Interval = $Value;
    }

    public function HOTP($Seed, $Count = 0)
    {
        $countStr = strtoupper(dechex($Count));
        $BinCount = str_pad($countStr, 16, '0', STR_PAD_LEFT);
        $BinCount = hex2bin($BinCount);
        $Seed = hex2bin($Seed);
        $Hash = hash_hmac($this->Algo, $BinCount, $Seed);
        $hmac_result = [];
        foreach (str_split($Hash, 2) as $hex) {
            $hmac_result[] = hexdec($hex);
        }
        $Offset = (int) $hmac_result[count($hmac_result) - 1] & 0xf;
        $code = (int) ($hmac_result[$Offset] & 0x7f) << 24
            | (int) ($hmac_result[$Offset + 1] & 0xff) << 16
            | (int) ($hmac_result[$Offset + 2] & 0xff) << 8
            | (int) ($hmac_result[$Offset + 3] & 0xff);
        $code = $code % pow(10, $this->Digits);
        $code = str_pad($code, $this->Digits, '0', STR_PAD_LEFT);
        return $code;
    }

    public function TOTP($Seed, $Time = null)
    {
        if ($Time === null) {
            $Time = time();
        }
        $TimeSlice = floor($Time / $this->Interval);
        return $this->HOTP($Seed, $TimeSlice);
    }
}
