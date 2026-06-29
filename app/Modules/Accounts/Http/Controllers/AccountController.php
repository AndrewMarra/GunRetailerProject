<?php

namespace App\Modules\Accounts\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Accounts\Http\Requests\UpdateCustomerProfileRequest;
use App\Modules\Accounts\Models\CustomerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountController extends Controller
{
    /** The account settings / identity-verification page. */
    public function edit(Request $request): Response
    {
        return Inertia::render('Account/Edit', [
            // Safe to pass directly: the model hides ssn/id_number/paths and appends only
            // masked, derived fields (ssn_last4, age, has_id_front/back).
            'profile' => $request->user()->customerProfile,
            'idTypes' => CustomerProfile::ID_TYPES,
            'states' => $this->states(),
        ]);
    }

    public function update(UpdateCustomerProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->customerProfile ?? new CustomerProfile(['user_id' => $user->id]);

        $this->authorize('update', $profile);

        $profile->fill($request->safe()->only([
            'date_of_birth', 'phone', 'id_type', 'address_line1', 'city', 'state', 'postal_code',
        ]));
        $profile->user_id = $user->id;
        $profile->certified_eligible = $request->boolean('certified_eligible');
        $profile->newsletter_opt_in = $request->boolean('newsletter_opt_in');

        // Only overwrite the encrypted values when the user actually re-supplied them.
        if ($request->filled('ssn')) {
            $profile->ssn = $request->input('ssn');
        }
        if ($request->filled('id_number')) {
            $profile->id_number = $request->input('id_number');
        }

        // Store uploaded ID photos on the private 'local' disk, replacing any prior file.
        foreach (['front' => 'id_front', 'back' => 'id_back'] as $side => $field) {
            if ($request->hasFile($field)) {
                $this->deleteIfExists($profile->{"id_{$side}_path"});
                $profile->{"id_{$side}_path"} = $request->file($field)->store("identity/{$user->id}", 'local');
            }
        }

        $profile->save();

        return back()->with('success', 'Your account details have been saved.');
    }

    /** Streams a stored ID photo, but only to its owner (or an admin) via the policy. */
    public function document(Request $request, string $field): StreamedResponse
    {
        abort_unless(in_array($field, ['front', 'back'], true), 404);

        $profile = $request->user()->customerProfile;
        $path = $profile?->documentPath($field);

        abort_if(blank($path) || ! Storage::disk('local')->exists($path), 404);

        $this->authorize('view', $profile);

        return Storage::disk('local')->response($path);
    }

    private function deleteIfExists(?string $path): void
    {
        if (filled($path) && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }

    /** @return array<int,string> */
    private function states(): array
    {
        return [
            'AL', 'AK', 'AZ', 'AR', 'CA', 'CO', 'CT', 'DE', 'FL', 'GA', 'HI', 'ID', 'IL', 'IN', 'IA',
            'KS', 'KY', 'LA', 'ME', 'MD', 'MA', 'MI', 'MN', 'MS', 'MO', 'MT', 'NE', 'NV', 'NH', 'NJ',
            'NM', 'NY', 'NC', 'ND', 'OH', 'OK', 'OR', 'PA', 'RI', 'SC', 'SD', 'TN', 'TX', 'UT', 'VT',
            'VA', 'WA', 'WV', 'WI', 'WY',
        ];
    }
}
