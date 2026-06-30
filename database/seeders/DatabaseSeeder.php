<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Accounts\Models\CustomerProfile;
use App\Modules\Catalog\Database\Seeders\CatalogSeeder;
use App\Modules\Catalog\Models\Product;
use App\Modules\Compliance\Models\FflDealer;
use App\Modules\Orders\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Known logins for local dev (password: "password").
        User::factory()->create([
            'name' => 'Admin Owner',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);

        $test = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Give the test user a complete, verified identity profile to demo the account page.
        CustomerProfile::factory()->verified()->for($test)->create([
            'newsletter_opt_in' => true,
        ]);

        // Compliance directory for the jQuery DataTables admin page.
        FflDealer::factory()->count(60)->create();

        $this->call(CatalogSeeder::class);

        // Sample order history for the test user so the Orders (TanStack) table has data.
        $products = Product::query()->inRandomOrder()->take(20)->get();
        Order::factory()->count(5)->for($test)->create()->each(function (Order $order) use ($products) {
            $subtotal = 0;
            foreach ($products->random(random_int(1, 3)) as $product) {
                $qty = random_int(1, 3);
                $lineTotal = round((float) $product->price * $qty, 2);
                $subtotal += $lineTotal;
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ]);
            }
            $tax = round($subtotal * 0.0825, 2);
            $order->update(['subtotal' => $subtotal, 'tax' => $tax, 'total' => round($subtotal + $tax, 2)]);
        });
    }
}
