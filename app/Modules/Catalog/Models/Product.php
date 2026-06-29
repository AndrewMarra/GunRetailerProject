<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Catalog\Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    /** Allowed values enforced at the app layer (columns are portable strings). */
    public const TYPES = ['handgun', 'rifle', 'shotgun', 'ammunition', 'accessory'];
    public const CONDITIONS = ['new', 'used'];

    /** Whitelisted sort columns -> direction default (guards against SQL injection via ?sort=). */
    public const SORTABLE = ['name', 'price', 'created_at'];

    protected $fillable = [
        'name', 'slug', 'sku', 'manufacturer_id', 'category_id', 'type', 'condition',
        'caliber', 'capacity', 'description', 'price', 'msrp', 'stock_qty',
        'is_active', 'requires_ffl', 'is_featured', 'image_url', 'attributes',
    ];

    /** Surfaced to Inertia/JSON without a DB column. */
    protected $appends = ['in_stock'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'msrp' => 'decimal:2',
            'attributes' => 'array',
            'is_active' => 'boolean',
            'requires_ffl' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }

    // ----- Relationships -------------------------------------------------

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // ----- Accessors -----------------------------------------------------

    public function getInStockAttribute(): bool
    {
        return (int) $this->stock_qty > 0;
    }

    // ----- Query scopes (drive the storefront search/filter/sort) --------

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('sku', 'like', "%{$term}%")
                ->orWhere('caliber', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /** @param array<int,string>|string|null $types */
    public function scopeOfType(Builder $query, array|string|null $types): Builder
    {
        $types = array_values(array_filter((array) $types));

        return empty($types) ? $query : $query->whereIn('type', $types);
    }

    /** @param array<int,int>|int|null $ids */
    public function scopeByManufacturer(Builder $query, array|int|null $ids): Builder
    {
        $ids = array_values(array_filter((array) $ids));

        return empty($ids) ? $query : $query->whereIn('manufacturer_id', $ids);
    }

    public function scopePriceBetween(Builder $query, mixed $min, mixed $max): Builder
    {
        if (is_numeric($min)) {
            $query->where('price', '>=', $min);
        }
        if (is_numeric($max)) {
            $query->where('price', '<=', $max);
        }

        return $query;
    }

    public function scopeInStockOnly(Builder $query, bool $only = true): Builder
    {
        return $only ? $query->where('stock_qty', '>', 0) : $query;
    }

    /** Whitelisted ordering — falls back to a sensible default for unknown columns. */
    public function scopeSortedBy(Builder $query, ?string $column, ?string $direction = 'asc'): Builder
    {
        // Unknown/blank sort column => newest first.
        if (! in_array($column, self::SORTABLE, true)) {
            return $query->latest();
        }

        $direction = strtolower((string) $direction) === 'desc' ? 'desc' : 'asc';

        return $query->orderBy($column, $direction);
    }
}
