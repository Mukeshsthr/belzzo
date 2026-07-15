<?php

namespace App\Services;

class AmountToWordsService
{
    private static array $ones = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
        'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen',
    ];

    private static array $tens = [
        '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety',
    ];

    public static function convert(float $amount): string
    {
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        if ($rupees === 0 && $paise === 0) {
            return 'Zero Rupees Only';
        }

        $words = self::numberToIndianWords($rupees);

        if ($paise > 0) {
            $words .= ' and ' . self::numberToIndianWords($paise) . ' Paise';
        }

        return trim($words) . ' Rupees Only';
    }

    private static function numberToIndianWords(int $number): string
    {
        if ($number === 0) {
            return '';
        }

        if ($number < 20) {
            return self::$ones[$number];
        }

        if ($number < 100) {
            return self::$tens[(int) floor($number / 10)] . ($number % 10 ? ' ' . self::$ones[$number % 10] : '');
        }

        if ($number < 1000) {
            return self::$ones[(int) floor($number / 100)] . ' Hundred' . ($number % 100 ? ' ' . self::numberToIndianWords($number % 100) : '');
        }

        if ($number < 100000) {
            return self::numberToIndianWords((int) floor($number / 1000)) . ' Thousand' . ($number % 1000 ? ' ' . self::numberToIndianWords($number % 1000) : '');
        }

        if ($number < 10000000) {
            return self::numberToIndianWords((int) floor($number / 100000)) . ' Lakh' . ($number % 100000 ? ' ' . self::numberToIndianWords($number % 100000) : '');
        }

        return self::numberToIndianWords((int) floor($number / 10000000)) . ' Crore' . ($number % 10000000 ? ' ' . self::numberToIndianWords($number % 10000000) : '');
    }
}
