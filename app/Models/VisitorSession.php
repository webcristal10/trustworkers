<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\WebsiteScoped;

class VisitorSession extends Model
{
    use WebsiteScoped;

    protected $table = 'visitor_sessions';
    protected $guarded = [];
}
