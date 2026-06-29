<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

/**
 * Shared base controller. Pulling in AuthorizesRequests here means every controller
 * in the app (including each bundle's controllers) can call $this->authorize(...)
 * against its policies/gates without re-importing the trait.
 */
abstract class Controller
{
    use AuthorizesRequests;
    use ValidatesRequests;
}
