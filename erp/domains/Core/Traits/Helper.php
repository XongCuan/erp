<?php

namespace Domains\Core\Traits;
use Illuminate\Support\Str;

trait Helper
{

    public static function uniqidReal($lenght = 13)
    {
        if (function_exists("random_bytes"))
        {
            $bytes = random_bytes(ceil($lenght / 2));
        } elseif (function_exists("openssl_random_pseudo_bytes")) {

            $bytes = openssl_random_pseudo_bytes(ceil($lenght / 2));
        } else {

            throw new \Exception("no cryptographically secure random function available");
        }

        return Str::upper(substr(bin2hex($bytes), 0, $lenght));
    }

    public static function formatPrice($price, $position_current = '', $currency = '') {
        
        if($position_current == '')
        {
            $position_current = 'right';
        }

        $current = $currency ?: 'đ';

        return $position_current == 'left' ? $current.number_format($price) : number_format($price).$current;
    }

    public static function formatDate($date, $format = null)
    {
        if($date)
        {
            $format = $format ?: 'd-m-Y';
            return date($format, strtotime($date));
        }

        return null;
    }

    public static function formatDatetime($datetime, $format = null)
    {
        if($datetime)
        {
            $format = $format ?: 'd-m-Y H:i';
            return date($format, strtotime($datetime));
        }
        return null;
    }


    public static function generateCode($modelClass, string $prefix = '', string $codeColumn = 'code', int $length = 6): string
    {
        $existingCodes = $modelClass::whereNotNull($codeColumn)
            ->where($codeColumn, 'like', $prefix . '%')
            ->pluck($codeColumn)
            ->toArray();
        
        $maxNumber = 0;
        foreach ($existingCodes as $code) {
            $number = (int) preg_replace('/[^0-9]/', '', $code);
            if ($number > $maxNumber) {
                $maxNumber = $number;
            }
        }
        
        $nextNumber = $maxNumber + 1;
        $newCode = $prefix . str_pad($nextNumber, $length, '0', STR_PAD_LEFT);
        
        while ($modelClass::where($codeColumn, $newCode)->exists()) {
            $nextNumber++;
            $newCode = $prefix . str_pad($nextNumber, $length, '0', STR_PAD_LEFT);
        }
        
        return $newCode;
    }

}