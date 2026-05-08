<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class WebsiteScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (request()->has('website_id')) {
            $builder->where($model->getTable() . '.website_id', request('website_id'));
        }
    }
}
