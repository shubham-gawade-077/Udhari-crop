<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowupHistory extends Model
{
    protected $fillable = [
        'follow_up_id', 'staff_id', 'type_id', 'status_id', 'notes', 'contacted_at', 'lead_id',
        'tag', 'attachment'
    ];

    public function followUp()
    {
        return $this->belongsTo(FollowUp::class, 'follow_up_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function followupType()
    {
        return $this->belongsTo(FollowupType::class, 'type_id');
    }

    public function followupStatus()
    {
        return $this->belongsTo(FollowupStatus::class, 'status_id');
    }
}
