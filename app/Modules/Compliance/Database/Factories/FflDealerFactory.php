<?php

namespace App\Modules\Compliance\Database\Factories;

use App\Modules\Compliance\Models\FflDealer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FflDealer>
 */
class FflDealerFactory extends Factory
{
    protected $model = FflDealer::class;

    public function definition(): array
    {
        return [
            'license_number' => fake()->unique()->numerify('#-##-###-##-##-#####'),
            'business_name' => fake()->company().' '.fake()->randomElement(['Firearms', 'Guns & Ammo', 'Tactical', 'Outfitters', 'Sporting Goods', 'Armory']),
            'owner_name' => fake()->name(),
            'license_type' => fake()->randomElement(FflDealer::LICENSE_TYPES),
            'phone' => fake()->numerify('(###) ###-####'),
            'city' => fake()->city(),
            'state' => fake()->randomElement(['TX', 'CA', 'FL', 'OH', 'PA', 'GA', 'NC', 'AZ', 'VA', 'CO', 'WA', 'MI']),
            'status' => fake()->randomElement(['active', 'active', 'active', 'pending', 'expired', 'revoked']),
            'expiration_date' => fake()->dateTimeBetween('-1 year', '+3 years')->format('Y-m-d'),
            'premises_check' => fake()->boolean(70),
        ];
    }
}
