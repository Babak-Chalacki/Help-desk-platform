<?php

namespace App\Http\Middleware;

use Filament\Http\Middleware\Authenticate;
use Illuminate\Http\Request;

class RedirectToAdminLogin extends Authenticate
{
    protected function redirectTo($request): ?string
    {
        return route('admin.login');
    }
}
