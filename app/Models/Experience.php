<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'staff_profile_id', 'company', 'position', 'city', 'description', 'from', 'to', 'current',
    ];

    public function staffProfile()
    {
        return $this->belongsTo(StaffProfile::class);
    }
}
