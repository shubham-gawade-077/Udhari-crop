<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // if you want authentication
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'customer_type',
        'category',
        'contact_person',
        'house_no',
        'street',
        'area',
        'city',
        'pincode',
        'state',
        'country',
        'gst_number',
        'pan_number',
        'business_type',
        'alternate_mobiles',
        'address',
        'profile_picture',
    ];

    protected $hidden = [
        'password',
    ];
}
