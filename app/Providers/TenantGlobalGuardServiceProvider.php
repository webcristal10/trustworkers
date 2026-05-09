<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Builder;

class TenantGlobalGuardServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Builder::macro('scopeTenant', function () {
            if (request()->has('website_id')) {
                return $this->where('website_id', request('website_id'));
            }

            return $this;
        });
    }
}
