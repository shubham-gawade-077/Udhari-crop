<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Subcustomer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'category',
        'agency_id',
        'contact_numbers',
        'contact_persons',
        'house_no',
        'street',
        'area',
        'city',
        'pincode',
        'state',
        'country',
        'gst_number',
        'pan_number',
        'client_id',
    ];

    /**
     * Automatically encode contact_numbers to JSON before saving
     */
    public function setContactNumbersAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['contact_numbers'] = json_encode($value);
        } elseif (is_null($value)) {
            $this->attributes['contact_numbers'] = null;
        } else {
            $this->attributes['contact_numbers'] = $value;
        }
    }

    /**
     * Automatically decode contact_numbers when retrieving
     */
    public function getContactNumbersAttribute($value)
    {
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : $value;
    }

    /**
     * Automatically encode contact_persons to JSON before saving
     */
    public function setContactPersonsAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['contact_persons'] = json_encode($value);
        } elseif (is_null($value)) {
            $this->attributes['contact_persons'] = null;
        } else {
            $this->attributes['contact_persons'] = $value;
        }
    }

    /**
     * Automatically decode contact_persons when retrieving
     */
    public function getContactPersonsAttribute($value)
    {
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : $value;
    }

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