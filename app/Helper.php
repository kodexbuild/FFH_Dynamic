<?php

namespace App;

class Helper
{

    public static function lowercase($str)
    {
        $value = strtolower($str);
        return $value;
    }
    public static function capitalize($str)
    {
        $value = ucwords($str);
        return $value;
    }

    public static function formatAmount($value)
    {
        $val = number_format($value, 2);
        return '$' . $val;
    }

    public static function formatNumber($value)
    {
        $val = number_format($value, 2);
        return $val;
    }
}
