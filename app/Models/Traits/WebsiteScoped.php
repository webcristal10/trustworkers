<?php

namespace App\Models\Traits;

trait WebsiteScoped
{
    protected static function bootWebsiteScoped()
    {
        static::addGlobalScope('website', function ($builder) {
            $builder->where('website_id', request('website_id'));
        });

        static::creating(function ($model) {
            if (request()->has('website_id')) {
                $model->website_id = request('website_id');
            }
        });
    }
}
