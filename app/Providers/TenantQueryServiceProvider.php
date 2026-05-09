<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Builder;

class TenantQueryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Builder::macro('tenant', function () {
            if (request()->has('website_id')) {
                $this->where('website_id', request('website_id'));
            }
            return $this;
        });
    }
}
