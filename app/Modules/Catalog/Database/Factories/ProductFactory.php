<?php

namespace App\Modules\Catalog\Database\Factories;

use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Manufacturer;
use App\Modules\Catalog\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        // A random type by default; the seeder pins types via ofType() for a controlled mix.
        return array_merge(
            $this->commonDefaults(),
            $this->blueprint(fake()->randomElement(Product::TYPES)),
        );
    }

    /** Coherently regenerate the type-specific fields for a given product type. */
    public function ofType(string $type): static
    {
        return $this->state(fn () => $this->blueprint($type));
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true, 'stock_qty' => fake()->numberBetween(5, 40)]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock_qty' => 0]);
    }

    /** Fields that don't depend on the product type. */
    private function commonDefaults(): array
    {
        return [
            // Overridden by the seeder with real ids; auto-created for standalone test use.
            'manufacturer_id' => Manufacturer::factory(),
            'category_id' => Category::factory(),
            'condition' => fake()->boolean(80) ? 'new' : 'used',
            'description' => fake()->sentence(12),
            'stock_qty' => fake()->boolean(75) ? fake()->numberBetween(1, 60) : 0,
            'is_active' => true,
            'is_featured' => fake()->boolean(15),
            'attributes' => [
                'finish' => fake()->randomElement(['Black', 'FDE', 'OD Green', 'Stainless', 'Tungsten']),
                'weight_oz' => fake()->numberBetween(12, 140),
            ],
        ];
    }

    /** Type-appropriate name/caliber/price/etc. Shared by definition() and ofType(). */
    private function blueprint(string $type): array
    {
        [$name, $caliber, [$min, $max], $capacity] = $this->poolFor($type);

        $sku = strtoupper(Str::random(3)).'-'.fake()->unique()->numberBetween(10000, 99999);
        $price = fake()->randomFloat(2, $min, $max);

        return [
            'type' => $type,
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower($sku),
            'sku' => $sku,
            'caliber' => $caliber,
            'capacity' => $capacity,
            'price' => $price,
            'msrp' => fake()->boolean(60) ? round($price * fake()->randomFloat(2, 1.05, 1.30), 2) : null,
            'requires_ffl' => in_array($type, ['handgun', 'rifle', 'shotgun'], true),
            'image_url' => 'https://picsum.photos/seed/'.Str::lower($sku).'/600/400',
        ];
    }

    /** @return array{0:string,1:?string,2:array{0:int,1:int},3:?int} */
    private function poolFor(string $type): array
    {
        return match ($type) {
            'handgun' => [
                fake()->randomElement(['G19 Gen5', 'G17', 'P320', 'P365', 'M&P9 Shield', '1911 TLE', 'PPQ M2', 'Hellcat', 'XD-S Mod.2', 'LCP MAX', '92FS', '509 Tactical']),
                fake()->randomElement(['9mm', '.45 ACP', '.40 S&W', '.380 ACP', '10mm']),
                [349, 899],
                fake()->randomElement([7, 10, 12, 15, 17]),
            ],
            'rifle' => [
                fake()->randomElement(['AR-15 M4', '10/22 Carbine', 'AR-10', 'M&P15 Sport III', 'MPX', 'Mini-14 Ranch', 'Model 700 SPS', 'SCAR 17S', 'Precision Rifle', 'PSA AK-V']),
                fake()->randomElement(['5.56 NATO', '.223 Rem', '7.62x39', '.308 Win', '22 LR', '6.5 Creedmoor']),
                [499, 2499],
                fake()->randomElement([10, 20, 30]),
            ],
            'shotgun' => [
                fake()->randomElement(['870 Express', '590 Shockwave', '500 Field', 'Maverick 88', 'A300 Ultima', 'M4 Tactical', 'SXP Defender', 'Nova Pump']),
                fake()->randomElement(['12ga', '20ga', '.410 bore']),
                [299, 1599],
                fake()->randomElement([4, 5, 6, 8]),
            ],
            'ammunition' => [
                fake()->randomElement(['9mm 115gr FMJ (50ct)', '5.56 55gr (20ct)', '.45 ACP 230gr (50ct)', '.223 Rem (20ct)', '12ga 00 Buck (5ct)', '.308 150gr (20ct)', '22LR 40gr (500ct)', '7.62x39 (20ct)']),
                fake()->randomElement(['9mm', '5.56 NATO', '.45 ACP', '.223 Rem', '12ga', '.308 Win', '22 LR', '7.62x39']),
                [9, 349],
                null,
            ],
            default => [ // accessory
                fake()->randomElement(['Micro Red Dot', '1-6x LPVO', 'Holographic Sight', 'Weapon Light 1000lm', '2-Point Sling', '30rd PMAG', 'OWB Holster', 'Carbon Bipod', 'Suppressor Cover', 'Cleaning Kit']),
                null,
                [19, 599],
                null,
            ],
        };
    }
}
