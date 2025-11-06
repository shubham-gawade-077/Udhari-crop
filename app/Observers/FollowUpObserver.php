<?php

namespace App\Observers;

use App\Models\FollowUp;
use App\Models\FollowupHistory;

class FollowUpObserver
{
    /**
     * Handle the FollowUp "created" event.
     */
    public function created(FollowUp $followUp): void
    {
        //
    }

    /**
     * Handle the FollowUp "updated" event.
     */
    public function updated(FollowUp $followUp): void
    {
        FollowupHistory::create([
            'follow_up_id' => $followUp->id,
            'staff_id'     => $followUp->getOriginal('staff_id'),
            'lead_id'      => $followUp->getOriginal('lead_id'),
            'type_id'      => $followUp->getOriginal('type_id'),
            'status_id'    => $followUp->getOriginal('status_id'),
            'notes'        => $followUp->getOriginal('notes'),
            'tag'          => $followUp->getOriginal('tag'),
            'attachment'   => $followUp->getOriginal('attachment'),
            'contacted_at' => now(),
        ]);
    }

    /**
     * Handle the FollowUp "deleted" event.
     */
    public function deleted(FollowUp $followUp): void
    {
        //
    }

    /**
     * Handle the FollowUp "restored" event.
     */
    public function restored(FollowUp $followUp): void
    {
        //
    }

    /**
     * Handle the FollowUp "force deleted" event.
     */
    public function forceDeleted(FollowUp $followUp): void
    {
        //
    }
}
