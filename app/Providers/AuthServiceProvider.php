<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Auth::macro('attemptCustom', function ($credentials) {
            if (Auth::validate($credentials)) {
                return Auth::once($credentials);
            }
            return false;
        });
    }
}
