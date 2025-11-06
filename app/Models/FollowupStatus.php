<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowupStatus extends Model
{
    protected $fillable = ['name'];

    public function followUps()
    {
        return $this->hasMany(FollowUp::class, 'status_id');
    }

    public function followupHistories()
    {
        return $this->hasMany(FollowupHistory::class, 'status_id');
    }
}
