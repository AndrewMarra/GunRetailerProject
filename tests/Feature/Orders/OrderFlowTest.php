<?php

namespace Tests\Feature\Orders;

use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Orders\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_added_to_the_session_cart(): void
    {
        $product = Product::factory()->create(['price' => 100, 'stock_qty' => 10]);

        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect();

        $this->get(route('cart.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Cart/Index')
                ->has('items', 1)
                ->where('items.0.quantity', 2)
                ->where('summary.subtotal', 200));
    }

    public function test_guests_cannot_reach_checkout(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_placing_an_order_persists_items_and_decrements_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 250, 'stock_qty' => 5]);

        $this->actingAs($user)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_method' => 'home_delivery',
            'agree_terms' => true,
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame($user->id, $order->user_id);
        $this->assertEqualsWithDelta(500, (float) $order->subtotal, 0.01);
        $this->assertCount(1, $order->items);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertSame(3, $product->fresh()->stock_qty); // 5 - 2 (decremented in the transaction)

        // Cart was cleared after a successful checkout.
        $this->actingAs($user)->get(route('cart.index'))
            ->assertInertia(fn (Assert $page) => $page->has('items', 0));
    }

    public function test_ffl_transfer_requires_a_dealer_and_agreed_terms(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock_qty' => 5]);
        $this->actingAs($user)->post(route('cart.store'), ['product_id' => $product->id]);

        $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_method' => 'ffl_transfer',
            'agree_terms' => false,
        ])->assertSessionHasErrors(['ffl_dealer_id', 'agree_terms']);
    }

    public function test_order_history_lists_only_the_users_own_orders(): void
    {
        $user = User::factory()->create();
        Order::factory()->count(3)->for($user)->create();
        Order::factory()->count(2)->create(); // belong to other users

        $this->actingAs($user)->get(route('orders.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Orders/Index')
                ->has('orders', 3));
    }

    public function test_a_user_cannot_view_another_users_order(): void
    {
        $owner = User::factory()->create();
        $order = Order::factory()->for($owner)->create();

        $this->actingAs(User::factory()->create())
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }
}
