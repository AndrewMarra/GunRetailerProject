<?php

namespace App\Modules\Orders\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Product;
use App\Modules\Compliance\Models\FflDealer;
use App\Modules\Orders\Http\Requests\PlaceOrderRequest;
use App\Modules\Orders\Models\Order;
use App\Modules\Orders\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): Response|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return Inertia::render('Checkout/Index', [
            'items' => $this->cart->items(),
            'summary' => $this->cart->summary(),
            'shippingMethods' => Order::SHIPPING_METHODS,
            'fflDealers' => FflDealer::query()
                ->where('status', 'active')
                ->orderBy('business_name')
                ->get(['id', 'business_name', 'city', 'state']),
        ]);
    }

    public function store(PlaceOrderRequest $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $items = $this->cart->items();
        $summary = $this->cart->summary();
        $data = $request->validated();

        // Order + line items + stock decrements must all commit or all roll back.
        $order = DB::transaction(function () use ($request, $items, $summary, $data) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'ARM-'.strtoupper(Str::random(8)),
                'status' => 'pending',
                'shipping_method' => $data['shipping_method'],
                'ffl_dealer_id' => $data['ffl_dealer_id'] ?? null,
                'pickup_date' => $data['pickup_date'] ?? null,
                'subtotal' => $summary['subtotal'],
                'tax' => $summary['tax'],
                'shipping' => $summary['shipping'],
                'total' => $summary['total'],
                'notes' => $data['notes'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'sku' => $item['sku'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $item['line_total'],
                ]);

                Product::whereKey($item['product_id'])->decrement('stock_qty', $item['quantity']);
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} placed!");
    }
}
