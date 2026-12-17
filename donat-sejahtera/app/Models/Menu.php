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
}