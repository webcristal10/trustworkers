<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\WebsiteScoped;

class Lead extends Model
{
    use WebsiteScoped;

    protected $table = 'leads';
    protected $guarded = [];
}
