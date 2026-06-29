<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Catalog\Database\Factories\ManufacturerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Manufacturer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'country', 'logo_url'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Module factories live in the bundle, so point HasFactory at it explicitly.
    protected static function newFactory(): ManufacturerFactory
    {
        return ManufacturerFactory::new();
    }
}
