<?php

namespace App\Modules\Accounts\Database\Factories;

use App\Models\User;
use App\Modules\Accounts\Models\CustomerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerProfile>
 */
class CustomerProfileFactory extends Factory
{
    protected $model = CustomerProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'date_of_birth' => fake()->dateTimeBetween('-70 years', '-21 years')->format('Y-m-d'),
            'phone' => fake()->numerify('(###) ###-####'),
            'id_type' => fake()->randomElement(CustomerProfile::ID_TYPES),
            'id_number' => strtoupper(fake()->bothify('?#######')), // encrypted on save
            'ssn' => fake()->numerify('###-##-####'),               // encrypted on save
            'address_line1' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->randomElement(['TX', 'CA', 'FL', 'OH', 'PA', 'GA', 'NC', 'AZ', 'VA', 'CO']),
            'postal_code' => fake()->postcode(),
            'certified_eligible' => true,
            'newsletter_opt_in' => fake()->boolean(),
            'verification_status' => 'pending',
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => ['verification_status' => 'verified']);
    }
}
