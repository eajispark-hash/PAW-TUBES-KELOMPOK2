<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'menu_id',
        'menu_name',
        'menu_category',
        'menu_img',
        'options',
        'unit_price',
        'quantity',
        'subtotal',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    /**
     * Pesanan induk dari item ini.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Referensi menu asli dari tabel menus.
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
