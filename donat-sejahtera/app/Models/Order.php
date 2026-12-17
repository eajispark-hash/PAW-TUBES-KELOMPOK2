<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'order_type',
        'payment_method',
        'notes',
        'total_items',
        'total_price',
        'status',
    ];

    /**
     * Item-item pesanan pada transaksi ini.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
