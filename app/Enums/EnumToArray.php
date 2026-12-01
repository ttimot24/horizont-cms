<?php

namespace App\Enums;

trait EnumToArray
{
    /**
     * names
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * array
     */
    public static function array(): array
    {
        return array_combine(self::values(), self::names());
    }
}
