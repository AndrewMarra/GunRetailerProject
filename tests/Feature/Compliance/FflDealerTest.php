<?php

namespace Tests\Feature\Compliance;

use App\Models\User;
use App\Modules\Compliance\Models\FflDealer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FflDealerTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('compliance.ffl-dealers.index'))->assertRedirect(route('login'));
    }

    public function test_non_admins_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('compliance.ffl-dealers.index'))
            ->assertForbidden();
    }

    public function test_admin_sees_the_directory(): void
    {
        $this->actingAs($this->admin())
            ->get(route('compliance.ffl-dealers.index'))
            ->assertOk()
            ->assertSee('FFL Dealer Directory')
            ->assertSee('ffl-table', false);
    }

    public function test_datatables_endpoint_returns_server_side_shape(): void
    {
        FflDealer::factory()->count(15)->create();

        $this->actingAs($this->admin())
            ->getJson(route('compliance.ffl-dealers.data', ['draw' => 3, 'start' => 0, 'length' => 10]))
            ->assertOk()
            ->assertJson(['draw' => 3, 'recordsTotal' => 15, 'recordsFiltered' => 15])
            ->assertJsonCount(10, 'data');
    }

    public function test_datatables_global_search_filters_rows(): void
    {
        FflDealer::factory()->create(['business_name' => 'Lone Star Armory']);
        FflDealer::factory()->count(5)->create();

        $response = $this->actingAs($this->admin())
            ->getJson(route('compliance.ffl-dealers.data', [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => 'Lone Star'],
            ]))
            ->assertOk()
            ->assertJson(['recordsFiltered' => 1]);

        $this->assertSame('Lone Star Armory', $response->json('data.0.business_name'));
    }

    public function test_non_admin_cannot_hit_the_data_endpoint(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson(route('compliance.ffl-dealers.data'))
            ->assertForbidden();
    }

    public function test_admin_can_view_create_form(): void
    {
        $this->actingAs($this->admin())
            ->get(route('compliance.ffl-dealers.create'))
            ->assertOk()
            ->assertSee('New FFL Dealer')
            ->assertSee('License #');
    }

    public function test_edit_form_binds_existing_values(): void
    {
        $dealer = FflDealer::factory()->create(['business_name' => 'Editable Co']);

        $this->actingAs($this->admin())
            ->get(route('compliance.ffl-dealers.edit', $dealer))
            ->assertOk()
            ->assertSee('Edit FFL Dealer')
            ->assertSee('Editable Co', false); // value bound into the form via spatie/html
    }

    public function test_admin_can_create_a_dealer(): void
    {
        $this->actingAs($this->admin())
            ->post(route('compliance.ffl-dealers.store'), [
                'license_number' => '1-23-456-78-9A-12345',
                'business_name' => 'New Dealer LLC',
                'owner_name' => 'Jane Doe',
                'license_type' => '01 - Dealer',
                'phone' => '(555) 111-2222',
                'city' => 'Austin',
                'state' => 'TX',
                'status' => 'active',
                'expiration_date' => '2030-01-01',
                'premises_check' => 1,
            ])
            ->assertRedirect(route('compliance.ffl-dealers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('ffl_dealers', [
            'license_number' => '1-23-456-78-9A-12345',
            'business_name' => 'New Dealer LLC',
            'premises_check' => true,
        ]);
    }

    public function test_store_validation_rejects_bad_input(): void
    {
        $this->actingAs($this->admin())
            ->post(route('compliance.ffl-dealers.store'), [
                'business_name' => '',
                'license_type' => 'invalid',
                'state' => 'Texas',
                'status' => 'nope',
            ])
            ->assertSessionHasErrors([
                'license_number', 'business_name', 'license_type', 'state', 'status', 'expiration_date',
            ]);
    }
}
