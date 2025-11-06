<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';
    protected $fillable = [
        'staff_profile_id', 'school', 'degree', 'field', 'from', 'to',
    ];
    public function staffProfile()
    {
        return $this->belongsTo(StaffProfile::class);
    }
}
