<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowupType extends Model
{
    protected $fillable = ['name'];
    protected $table = 'followup_types';

    public function followUps()
    {
        return $this->hasMany(Followup::class, 'type_id');
    }

    public function followupHistories()
    {
        return $this->hasMany(FollowupHistory::class, 'type_id');
    }   
}
