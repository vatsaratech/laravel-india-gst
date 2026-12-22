<?php

declare(strict_types=1);

namespace Vatsara\IndiaGst\Support;

/**
 * Formats numbers in the Indian numbering system (Lakhs/Crores) and English words.
 */
final class InrFormatter
{
    private const ONES = [
        0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
    ];

    private const TENS = [
        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
    ];

    public static function format(float|int $amount, int $decimals = 2, bool $withSymbol = true): string
    {
        $negative = $amount < 0;
        $fixed = number_format(abs((float) $amount), $decimals, '.', '');
        [$intPart, $decPart] = array_pad(explode('.', $fixed), 2, '');

        if (strlen($intPart) > 3) {
            $lastThree = substr($intPart, -3);
            $rest = substr($intPart, 0, -3);
            $restFormatted = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $grouped = $restFormatted.','.$lastThree;
        } else {
            $grouped = $intPart;
        }

        $formatted = $decimals > 0 ? $grouped.'.'.$decPart : $grouped;
        $prefix = ($negative ? '-' : '').($withSymbol ? '₹' : '');

        return $prefix.$formatted;
    }

    public static function toWords(float|int $amount, bool $withCurrency = true): string
    {
        $negative = $amount < 0;
        $fixed = number_format(abs((float) $amount), 2, '.', '');
        [$rupeesStr, $paiseStr] = explode('.', $fixed);

        $rupees = (int) $rupeesStr;
        $paise = (int) $paiseStr;

        $rupeeWords = $rupees === 0 ? 'Zero' : self::integerToIndianWords($rupees);

        if (! $withCurrency) {
            return ($negative ? 'Minus ' : '').$rupeeWords;
        }

        $result = $rupeeWords.' '.($rupees === 1 ? 'Rupee' : 'Rupees');

        if ($paise > 0) {
            $result .= ' and '.self::integerToIndianWords($paise).' '.($paise === 1 ? 'Paisa' : 'Paise');
        }

        return ($negative ? 'Minus ' : '').$result.' Only';
    }

    private static function integerToIndianWords(int $number): string
    {
        if ($number < 20) {
            return self::ONES[$number];
        }

        if ($number < 100) {
            $ten = intdiv($number, 10);
            $rem = $number % 10;

            return self::TENS[$ten].($rem > 0 ? ' '.self::ONES[$rem] : '');
        }

        $parts = [];

        $crore = intdiv($number, 10_000_000);
        if ($crore > 0) {
            $parts[] = self::integerToIndianWords($crore).' Crore';
            $number %= 10_000_000;
        }

        $lakh = intdiv($number, 100_000);
        if ($lakh > 0) {
            $parts[] = self::integerToIndianWords($lakh).' Lakh';
            $number %= 100_000;
        }

        $thousand = intdiv($number, 1_000);
        if ($thousand > 0) {
            $parts[] = self::integerToIndianWords($thousand).' Thousand';
            $number %= 1_000;
        }

        $hundred = intdiv($number, 100);
        if ($hundred > 0) {
            $parts[] = self::ONES[$hundred].' Hundred';
            $number %= 100;
        }

        if ($number > 0) {
            $parts[] = self::integerToIndianWords($number);
        }

        return implode(' ', $parts);
    }
}
