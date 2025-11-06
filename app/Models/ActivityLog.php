<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
    'model_name',
    'model_id',
    'action',
    'information',
    'user_name',
    'ip_address',
];

}
