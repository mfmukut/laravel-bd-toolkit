<?php
declare(strict_types=1);

namespace OpenTools\BdToolkit;

final class Digits
{
    private const MAP = [
        '০'=>'0', '১'=>'1', '২'=>'2', '৩'=>'3', '৪'=>'4',
        '৫'=>'5', '৬'=>'6', '৭'=>'7', '৮'=>'8', '৯'=>'9',
    ];

    public static function ascii(string $text): string
    {
        return strtr($text, self::MAP);
    }

    public static function bengali(string $text): string
    {
        return strtr($text, array_flip(self::MAP));
    }
}
