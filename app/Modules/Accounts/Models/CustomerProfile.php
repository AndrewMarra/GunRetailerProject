<?php

namespace App\Modules\Accounts\Models;

use App\Models\User;
use App\Modules\Accounts\Database\Factories\CustomerProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerProfile extends Model
{
    use HasFactory;

    public const ID_TYPES = ['drivers_license', 'state_id', 'passport', 'military_id'];

    protected $fillable = [
        'user_id', 'date_of_birth', 'phone', 'id_type', 'id_number', 'ssn',
        'address_line1', 'city', 'state', 'postal_code',
        'id_front_path', 'id_back_path', 'certified_eligible', 'newsletter_opt_in',
        'verification_status',
    ];

    /**
     * Never serialize the sensitive raw values (the 'encrypted' cast would otherwise
     * expose decrypted SSN/ID to Inertia). Only the derived/masked accessors below
     * are sent to the client.
     */
    protected $hidden = ['ssn', 'id_number', 'id_front_path', 'id_back_path'];

    protected $appends = ['ssn_last4', 'age', 'has_id_front', 'has_id_back'];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date:Y-m-d',
            'id_number' => 'encrypted',
            'ssn' => 'encrypted',
            'certified_eligible' => 'boolean',
            'newsletter_opt_in' => 'boolean',
        ];
    }

    protected static function newFactory(): CustomerProfileFactory
    {
        return CustomerProfileFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ----- Safe, client-facing accessors --------------------------------

    public function getSsnLast4Attribute(): ?string
    {
        if (blank($this->ssn)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', (string) $this->ssn);

        return '•••-••-'.substr($digits, -4);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function getHasIdFrontAttribute(): bool
    {
        return filled($this->id_front_path);
    }

    public function getHasIdBackAttribute(): bool
    {
        return filled($this->id_back_path);
    }

    /** Path on the 'local' disk for a given document side, or null. */
    public function documentPath(string $field): ?string
    {
        return match ($field) {
            'front' => $this->id_front_path,
            'back' => $this->id_back_path,
            default => null,
        };
    }
}
