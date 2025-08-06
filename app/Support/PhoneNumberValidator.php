<?php

namespace App\Support;

class PhoneNumberValidator
{
    private static array $patterns = [
        'Cameroon'   => '/^\(237\)\ ?[2368]\d{7,8}$/',
        'Ethiopia'   => '/^\(251\)\ ?[1-59]\d{8}$/',
        'Morocco'    => '/^\(212\)\ ?[5-9]\d{8}$/',
        'Mozambique' => '/^\(258\)\ ?[28]\d{7,8}$/',
        'Uganda'     => '/^\(256\)\ ?\d{9}$/',
    ];

    public static function validate(string $country, string $phone): bool
    {
        if (!isset(self::$patterns[$country])) {
            return false;
        }

        return preg_match(self::$patterns[$country], $phone) === 1;
    }
}
