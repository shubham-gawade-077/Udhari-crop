<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // If client_id is not provided, assign logged-in user id
            if (empty($model->client_id) && Auth::check()) {
                $model->client_id = Auth::id();
            }
        });
    }
}
