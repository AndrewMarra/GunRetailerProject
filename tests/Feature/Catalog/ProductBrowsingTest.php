<?php

namespace Tests\Feature\Catalog;

use App\Models\User;
use App\Modules\Catalog\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Catalog browsing tests. These use RefreshDatabase against the SQLite `testing`
 * connection (configured in phpunit.xml) — the throwaway test DB we can rebuild freely.
 */
class ProductBrowsingTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_index_lists_active_products(): void
    {
        Product::factory()->count(3)->create(['is_active' => true]);
        Product::factory()->create(['is_active' => false]);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Catalog/Index')
                ->has('products.data', 3)
                ->has('facets.manufacturers'));
    }

    public function test_search_filters_products_by_name(): void
    {
        Product::factory()->create(['name' => 'Glock 19 Gen5', 'is_active' => true]);
        Product::factory()->create(['name' => 'Remington 870', 'is_active' => true]);

        $this->get(route('catalog.index', ['search' => 'Glock']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('products.data', 1)
                ->where('products.data.0.name', 'Glock 19 Gen5'));
    }

    public function test_type_filter_limits_results(): void
    {
        Product::factory()->ofType('handgun')->create();
        Product::factory()->ofType('rifle')->create();

        $this->get(route('catalog.index', ['types' => ['handgun']]))
            ->assertInertia(fn (Assert $page) => $page
                ->has('products.data', 1)
                ->where('products.data.0.type', 'handgun'));
    }

    public function test_results_sort_by_price_ascending(): void
    {
        Product::factory()->create(['price' => 999.00, 'name' => 'Expensive']);
        Product::factory()->create(['price' => 9.00, 'name' => 'Cheap']);

        $this->get(route('catalog.index', ['sort' => 'price', 'direction' => 'asc']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data.0.name', 'Cheap'));
    }

    public function test_product_detail_page_loads_by_slug(): void
    {
        $product = Product::factory()->create(['is_active' => true]);

        $this->get(route('catalog.show', $product->slug))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Catalog/Show')
                ->where('product.id', $product->id));
    }

    public function test_inactive_product_is_forbidden_for_guests(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $this->get(route('catalog.show', $product->slug))->assertForbidden();
    }

    public function test_admin_may_view_inactive_product(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $product = Product::factory()->create(['is_active' => false]);

        $this->actingAs($admin)
            ->get(route('catalog.show', $product->slug))
            ->assertOk();
    }
}
