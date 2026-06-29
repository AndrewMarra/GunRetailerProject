<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Accounts\Models\CustomerProfile;
use App\Modules\Catalog\Database\Seeders\CatalogSeeder;
use App\Modules\Compliance\Models\FflDealer;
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
    }
}
