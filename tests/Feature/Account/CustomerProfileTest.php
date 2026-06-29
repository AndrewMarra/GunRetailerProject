<?php

namespace Tests\Feature\Account;

use App\Models\User;
use App\Modules\Accounts\Models\CustomerProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CustomerProfileTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string,mixed> */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'date_of_birth' => '1990-05-05',
            'phone' => '(555) 123-4567',
            'id_type' => 'drivers_license',
            'id_number' => 'D1234567',
            'ssn' => '123-45-6789',
            'address_line1' => '123 Main St',
            'city' => 'Austin',
            'state' => 'TX',
            'postal_code' => '78701',
            'id_front' => UploadedFile::fake()->image('front.jpg'),
            'certified_eligible' => true,
        ], $overrides);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('account.edit'))->assertRedirect(route('login'));
    }

    public function test_user_can_view_account_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('account.edit'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Account/Edit')
                ->has('idTypes')
                ->has('states'));
    }

    public function test_user_can_save_profile_and_ssn_is_stored_encrypted(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('account.update'), $this->validPayload())
            ->assertRedirect()
            ->assertSessionHas('success');

        $profile = $user->fresh()->customerProfile;
        $this->assertNotNull($profile);
        $this->assertSame('123-45-6789', $profile->ssn); // decrypts via the cast

        // The raw column must hold ciphertext, not the plaintext SSN.
        $raw = DB::table('customer_profiles')->where('id', $profile->id)->value('ssn');
        $this->assertNotEmpty($raw);
        $this->assertNotSame('123-45-6789', $raw);

        Storage::disk('local')->assertExists($profile->id_front_path);
    }

    public function test_applicants_under_18_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('account.update'), $this->validPayload([
                'date_of_birth' => now()->subYears(16)->format('Y-m-d'),
            ]))
            ->assertSessionHasErrors('date_of_birth');
    }

    public function test_eligibility_must_be_certified(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('account.update'), $this->validPayload(['certified_eligible' => false]))
            ->assertSessionHasErrors('certified_eligible');
    }

    public function test_ssn_and_id_number_are_never_serialized_to_the_client(): void
    {
        $user = User::factory()->create();
        CustomerProfile::factory()->for($user)->create(['ssn' => '999-88-7777']);

        $this->actingAs($user)->get(route('account.edit'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('profile.ssn_last4', '•••-••-7777')
                ->missing('profile.ssn')
                ->missing('profile.id_number'));
    }

    public function test_owner_can_stream_their_uploaded_document(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('account.update'), $this->validPayload());

        // Re-resolve the user so we don't read the stale (null) relation cached on the
        // same in-memory instance during the upload request.
        $user = $user->fresh();

        $this->actingAs($user)->get(route('account.document', 'front'))->assertOk();
        $this->actingAs($user)->get(route('account.document', 'back'))->assertNotFound();
    }
}
