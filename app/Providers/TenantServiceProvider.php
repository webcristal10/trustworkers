<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Builder;

class TenantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // GLOBAL AUTO SCOPE (SAAS CORE)
        Builder::macro('forWebsite', function () {
            if (request()->has('website_id')) {
                $this->where('website_id', request('website_id'));
            }
            return $this;
        });
    }
}
