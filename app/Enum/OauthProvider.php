<?php

namespace App\Enum;

enum OauthProvider:string
{
    //
    case Google='google';

    public static function values():array
    {
        return array_column(self::cases(), 'value');
    }
}
