<?php

namespace App\Enum;

enum Categories:string
{
    //
    case Fashion ='fashion';

    case Sport ='sport';

    case Music = 'music';

    case Food = 'food';

    case Health = 'health';

    public static function values():array
    {
        return array_column(self::cases(),'value');
    }
}
