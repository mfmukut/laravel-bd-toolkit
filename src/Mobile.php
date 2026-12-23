<?php
declare(strict_types=1);

namespace OpenTools\BdToolkit;

use Closure;

final class Mobile
{
    public static function local(string $input): ?string
    {
        $clean = preg_replace('/[\p{Zs}\t-]+/u', '', Digits::ascii($input));
        if (!is_string($clean) || !preg_match('/^(?:0|(?:\+|00)?880)(1[3-9]\d{8})$/D', $clean, $match)) {
            return null;
        }
        return '0' . $match[1];
    }

    public static function international(string $input): ?string
    {
        $number = self::local($input);
        return $number === null ? null : '+88' . $number;
    }

    public static function rule(): Closure
    {
        return static function (string $attribute, mixed $value, Closure $fail): void {
            if (!is_string($value) || self::local($value) === null) {
                $fail("The {$attribute} field must contain a Bangladeshi mobile number.");
            }
        };
    }
}
