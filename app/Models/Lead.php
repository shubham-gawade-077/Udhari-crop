<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name', 'email', 'mobile', 'company', 'source_id', 'referred_by', 'created_by_id', 'notes',
        'location',
        'alternative_number',
        'service_interest',
        'industry',
        'subindustry',
        'leadtype',
    ];


    public function leadSource()
    {
        return $this->belongsTo(LeadSource::class, 'source_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class, 'lead_id');
    }
}
