<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const FULFILLMENT_STATUSES = ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

    public const FULFILLMENT_STATUS_LABELS = [
        'pending' => 'Menunggu Diproses',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $fillable = [
        'user_id', 'order_code', 'phone', 'address', 'delivery_date', 'time_slot',
        'total_price', 'status', 'fulfillment_status', 'payment_method', 'payment_reference', 'paid_at',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'paid_at' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'BC-'.now()->format('ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (static::where('order_code', $code)->exists());

        return $code;
    }
}
