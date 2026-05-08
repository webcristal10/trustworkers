<?php

namespace App\Support;

class WebsiteContext
{
    public static function id()
    {
        return request('website_id');
    }

    public static function apply($query, $table = null)
    {
        if (!request()->has('website_id')) {
            return $query;
        }

        $column = $table ? $table . '.website_id' : 'website_id';

        return $query->where($column, request('website_id'));
    }
}
