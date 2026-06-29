<?php

namespace App\Modules\Compliance\Models;

use App\Modules\Compliance\Database\Factories\FflDealerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FflDealer extends Model
{
    use HasFactory;

    public const LICENSE_TYPES = [
        '01 - Dealer',
        '02 - Pawnbroker',
        '06 - Manufacturer of Ammunition',
        '07 - Manufacturer of Firearms',
        '08 - Importer',
    ];

    public const STATUSES = ['active', 'pending', 'expired', 'revoked'];

    protected $fillable = [
        'license_number', 'business_name', 'owner_name', 'license_type',
        'phone', 'city', 'state', 'status', 'expiration_date', 'premises_check',
    ];

    protected function casts(): array
    {
        return [
            'expiration_date' => 'date',
            'premises_check' => 'boolean',
        ];
    }

    protected static function newFactory(): FflDealerFactory
    {
        return FflDealerFactory::new();
    }
}
