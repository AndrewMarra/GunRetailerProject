<?php

namespace App\Modules\Catalog\Database\Factories;

use App\Modules\Catalog\Models\Manufacturer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Manufacturer>
 */
class ManufacturerFactory extends Factory
{
    protected $model = Manufacturer::class;

    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
            'country' => fake()->randomElement(['USA', 'Austria', 'Germany', 'Italy', 'Brazil', 'Croatia']),
            'logo_url' => null,
        ];
    }
}
