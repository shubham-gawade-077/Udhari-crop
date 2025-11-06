<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    protected $fillable = [
        'staff_id', 'lead_id', 'type_id', 'status_id', 'notes', 'last_contact_date', 'next_followup_date',
        'demo_start_date', 'demo_end_date', 'tag', 'attachment'
    ];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    public function followupType()
    {
        return $this->belongsTo(FollowupType::class, 'type_id');
    }

    public function followupStatus()
    {
        return $this->belongsTo(FollowupStatus::class, 'status_id');
    }

    public function followupHistories()
    {
        return $this->hasMany(FollowupHistory::class, 'follow_up_id');
    }
}
