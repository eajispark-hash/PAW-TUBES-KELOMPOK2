<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    public const ALLOWED_ORDER_TYPES = ['Take Away', 'Dine In', 'Delivery'];
    public const ALLOWED_PAYMENT_METHODS = ['Tunai', 'QRIS', 'Transfer Bank'];
    public const ALLOWED_STATUSES = ['Berhasil', 'Diproses', 'Dibatalkan'];
    public const ALLOWED_SOURCES = ['Web', 'Luar Web'];

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'order_type',
        'payment_method',
        'source',
        'notes',
        'total_items',
        'total_price',
        'status',
        'sold_at',
    ];

    protected $casts = [
        'sold_at' => 'datetime',
    ];

    /**
     * Item-item pesanan pada transaksi ini.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Akun user pemesan (jika login saat checkout).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung rentang tanggal UTC untuk periode (week, month, year).
     */
    public static function periodRange(string $period): ?array
    {
        $now = now('Asia/Jakarta');

        return match ($period) {
            'week' => [$now->copy()->startOfWeek()->utc(), $now->copy()->endOfWeek()->utc()],
            'month' => [$now->copy()->startOfMonth()->utc(), $now->copy()->endOfMonth()->utc()],
            'year' => [$now->copy()->startOfYear()->utc(), $now->copy()->endOfYear()->utc()],
            default => null,
        };
    }

    /**
     * Filter transaksi berdasarkan rentang waktu (week, month, year, all).
     */
    public function scopeInPeriod(Builder $query, string $period): Builder
    {
        $range = self::periodRange($period);

        if (! $range) {
            return $query;
        }

        return $query->whereBetween(DB::raw('COALESCE(sold_at, created_at)'), $range);
    }

    /**
     * Hasilkan nomor pesanan unik dengan format SD-YYYYMMDD-XXXX.
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'SD-' . now('Asia/Jakarta')->format('Ymd');

        do {
            $candidate = $prefix . '-' . strtoupper(Str::random(4));
        } while (self::where('order_number', $candidate)->exists());

        return $candidate;
    }
}
