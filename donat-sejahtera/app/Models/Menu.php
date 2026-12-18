<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'desc',
        'img',
    ];

    /**
     * Konversi harga string (misal "7k", "25k") menjadi nominal Rupiah integer.
     */
    public function priceInRupiah(): int
    {
        $raw = trim((string) $this->price);
        $num = (int) preg_replace('/\D/', '', $raw);

        if ($num <= 0) {
            return 0;
        }

        return str_contains(strtolower($raw), 'k') ? $num * 1000 : $num;
    }

    /**
     * Normalisasi input harga (misal "15000" -> "15k", "15k" -> "15k").
     */
    public static function normalizePriceLabel(string $input): string
    {
        $trimmed = trim($input);
        $digits = (int) preg_replace('/\D/', '', $trimmed);

        if ($digits <= 0) {
            return $trimmed;
        }

        if (str_contains(strtolower($trimmed), 'k')) {
            return $digits . 'k';
        }

        if ($digits >= 1000 && $digits % 1000 === 0) {
            return ($digits / 1000) . 'k';
        }

        return (string) $digits;
    }
}