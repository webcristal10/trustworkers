<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\WebsiteScoped;

class VisitorEvent extends Model
{
    use WebsiteScoped;

    protected $table = 'visitor_events';
    protected $guarded = [];
}
