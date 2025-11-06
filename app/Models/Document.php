<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'staff_profile_id', 'document_name', 'document_path',
    ];

    public function staffProfile()
    {
        return $this->belongsTo(StaffProfile::class);
    }
}
