<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    // protected $primaryKey = 'id';

protected $fillable = [
    'invoice_number',
    'customer_id',
    'client_id',
    'invoice_date',
    'total_amount',
    'received_amount',
    'balance_due',
    'payment_status',
    'remarks',
];

 
}