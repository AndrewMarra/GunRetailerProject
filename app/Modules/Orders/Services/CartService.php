<?php

namespace App\Modules\Orders\Services;

use App\Modules\Catalog\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping cart. Stored as a simple [productId => quantity] map so a
 * guest can build a cart before authenticating; checkout converts it into an Order.
 */
class CartService
{
    private const KEY = 'cart';
    public const TAX_RATE = 0.0825;

    /** @return array<int,int> */
    public function raw(): array
    {
        return session()->get(self::KEY, []);
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $cart = $this->raw();
        $cart[$productId] = ($cart[$productId] ?? 0) + max(1, $quantity);
        session()->put(self::KEY, $cart);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = $this->raw();

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }

        session()->put(self::KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        session()->put(self::KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    /** Enrich the raw cart with current product data + line totals. */
    public function items(): Collection
    {
        $cart = $this->raw();

        if ($cart === []) {
            return collect();
        }

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(function (int $quantity, int $id) use ($products) {
                $product = $products->get($id);

                if (! $product) {
                    return null;
                }

                return [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'sku' => $product->sku,
                    'price' => (float) $product->price,
                    'quantity' => $quantity,
                    'line_total' => round((float) $product->price * $quantity, 2),
                    'image_url' => $product->image_url,
                    'requires_ffl' => (bool) $product->requires_ffl,
                ];
            })
            ->filter()
            ->values();
    }

    /** @return array<string,mixed> */
    public function summary(): array
    {
        $items = $this->items();
        $subtotal = round((float) $items->sum('line_total'), 2);
        $tax = round($subtotal * self::TAX_RATE, 2);

        return [
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => 0.0,
            'total' => round($subtotal + $tax, 2),
            'requires_ffl' => $items->contains('requires_ffl', true),
        ];
    }
}
