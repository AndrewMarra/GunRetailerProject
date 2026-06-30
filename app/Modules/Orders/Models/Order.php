<?php

namespace App\Modules\Orders\Models;

use App\Models\User;
use App\Modules\Compliance\Models\FflDealer;
use App\Modules\Orders\Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
    public const SHIPPING_METHODS = ['ffl_transfer', 'home_delivery', 'in_store_pickup'];

    protected $fillable = [
        'user_id', 'order_number', 'status', 'shipping_method', 'ffl_dealer_id',
        'pickup_date', 'subtotal', 'tax', 'shipping', 'total', 'notes', 'placed_at',
    ];

    protected $appends = ['item_count'];

    protected function casts(): array
    {
        return [
            'pickup_date' => 'date:Y-m-d',
            'placed_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fflDealer(): BelongsTo
    {
        return $this->belongsTo(FflDealer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getItemCountAttribute(): int
    {
        return (int) ($this->items_count ?? $this->items()->sum('quantity'));
    }
}
