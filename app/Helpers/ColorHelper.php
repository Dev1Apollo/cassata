<?php

namespace App\Helpers;

class ColorHelper
{
    public static function generateColor($string)
    {
        $hash = 0;
        foreach (str_split($string) as $char) {
            $hash = ord($char) + (($hash << 5) - $hash);
        }
        
        $color = '#';
        for ($i = 0; $i < 3; $i++) {
            $value = ($hash >> ($i * 8)) & 0xFF;
            $color .= str_pad(dechex($value), 2, '0', STR_PAD_LEFT);
        }
        
        return $color;
    }
}