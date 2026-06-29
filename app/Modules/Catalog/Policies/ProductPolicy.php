<?php

namespace App\Modules\Catalog\Policies;

use App\Models\User;
use App\Modules\Catalog\Models\Product;

/**
 * Registered explicitly in CatalogServiceProvider::boot() via Gate::policy(),
 * since module policies live outside the auto-discovered App\Policies namespace.
 */
class ProductPolicy
{
    /** Browsing the catalog is open to everyone, including guests. */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /** Inactive products are visible to admins only. */
    public function view(?User $user, Product $product): bool
    {
        return $product->is_active || (bool) $user?->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Product $product): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->is_admin;
    }
}
