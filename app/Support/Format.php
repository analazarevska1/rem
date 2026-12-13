<?php

namespace App\Support;

use Carbon\CarbonInterface;

/** Localised display of money (integer cents), percentages and dates. */
class Format
{
    public static function number(int|float $value, int $decimals = 0): string
    {
        return number_format($value, $decimals, __('app.format.decimal'), __('app.format.thousands'));
    }

    public static function money(int $cents): string
    {
        $decimals = $cents % 100 === 0 ? 0 : 2;

        return __('app.format.money', ['n' => self::number($cents / 100, $decimals)]);
    }

    public static function percent(float $value, bool $signed = false): string
    {
        return ($signed && $value > 0 ? '+' : '').self::number($value, 1).'%';
    }

    public static function date(?CarbonInterface $date): string
    {
        return $date ? $date->copy()->setTimezone('Europe/Skopje')->locale(app()->getLocale())->translatedFormat(__('app.format.date')) : '—';
    }

    public static function month(CarbonInterface $date): string
    {
        return $date->copy()->locale(app()->getLocale())->translatedFormat('M');
    }
}
