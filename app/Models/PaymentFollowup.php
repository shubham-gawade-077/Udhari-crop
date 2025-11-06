<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentFollowup extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'invoice_id',
        'followup_date',
        'call_status',
        'remark',
        'next_followup_date',
    ];

    // ...existing code...
}