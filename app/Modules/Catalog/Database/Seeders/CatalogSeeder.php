<?php

namespace App\Modules\Catalog\Database\Seeders;

use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Manufacturer;
use App\Modules\Catalog\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $manufacturers = collect([
            ['name' => 'Glock', 'country' => 'Austria'],
            ['name' => 'Smith & Wesson', 'country' => 'USA'],
            ['name' => 'Sig Sauer', 'country' => 'USA'],
            ['name' => 'Sturm, Ruger & Co.', 'country' => 'USA'],
            ['name' => 'Remington', 'country' => 'USA'],
            ['name' => 'Mossberg', 'country' => 'USA'],
            ['name' => 'Colt', 'country' => 'USA'],
            ['name' => 'Beretta', 'country' => 'Italy'],
            ['name' => 'Springfield Armory', 'country' => 'USA'],
            ['name' => 'Winchester', 'country' => 'USA'],
            ['name' => 'Federal Premium', 'country' => 'USA'],
            ['name' => 'Magpul', 'country' => 'USA'],
            ['name' => 'Vortex Optics', 'country' => 'USA'],
            ['name' => 'Aimpoint', 'country' => 'Sweden'],
            ['name' => 'Benelli', 'country' => 'Italy'],
            ['name' => 'FN America', 'country' => 'USA'],
            ['name' => 'Heckler & Koch', 'country' => 'Germany'],
            ['name' => 'CZ', 'country' => 'Czechia'],
        ])->map(fn (array $m) => Manufacturer::create([
            'name' => $m['name'],
            'slug' => Str::slug($m['name']),
            'country' => $m['country'],
        ]));

        $manufacturerIds = $manufacturers->pluck('id')->all();

        // Category tree: Firearms -> {Handguns, Rifles, Shotguns}, plus flat categories.
        $firearms = Category::create(['name' => 'Firearms', 'slug' => 'firearms', 'sort_order' => 1]);
        $handguns = Category::create(['name' => 'Handguns', 'slug' => 'handguns', 'parent_id' => $firearms->id, 'sort_order' => 1]);
        $rifles = Category::create(['name' => 'Rifles', 'slug' => 'rifles', 'parent_id' => $firearms->id, 'sort_order' => 2]);
        $shotguns = Category::create(['name' => 'Shotguns', 'slug' => 'shotguns', 'parent_id' => $firearms->id, 'sort_order' => 3]);
        $ammo = Category::create(['name' => 'Ammunition', 'slug' => 'ammunition', 'sort_order' => 2]);
        $optics = Category::create(['name' => 'Optics & Sights', 'slug' => 'optics-sights', 'sort_order' => 3]);
        $accessories = Category::create(['name' => 'Accessories', 'slug' => 'accessories', 'sort_order' => 4]);

        $categoryByType = [
            'handgun' => $handguns->id,
            'rifle' => $rifles->id,
            'shotgun' => $shotguns->id,
            'ammunition' => $ammo->id,
            'accessory' => $accessories->id,
        ];

        $counts = [
            'handgun' => 22,
            'rifle' => 20,
            'shotgun' => 12,
            'ammunition' => 16,
            'accessory' => 14,
        ];

        foreach ($counts as $type => $count) {
            // Override the FK defaults at create() time so no throwaway manufacturers/categories
            // are persisted (the closure is evaluated per product).
            Product::factory()
                ->count($count)
                ->ofType($type)
                ->create([
                    'category_id' => $categoryByType[$type],
                    'manufacturer_id' => fn () => Arr::random($manufacturerIds),
                ]);
        }

        // Re-home optics-style accessories into "Optics & Sights" for a fuller category tree.
        Product::query()
            ->where('type', 'accessory')
            ->where(function ($q) {
                foreach (['Dot', 'LPVO', 'Sight', 'Scope', 'Holographic'] as $kw) {
                    $q->orWhere('name', 'like', "%{$kw}%");
                }
            })
            ->update(['category_id' => $optics->id]);

        // Guarantee a handful of in-stock, featured products for the storefront rail.
        // (Select-then-update avoids UPDATE ... LIMIT, which SQLite doesn't support.)
        $featuredIds = Product::query()->inRandomOrder()->limit(8)->pluck('id');
        Product::whereIn('id', $featuredIds)->update(['is_featured' => true, 'stock_qty' => 25]);
    }
}
