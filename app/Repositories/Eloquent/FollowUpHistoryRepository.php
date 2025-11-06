<?php
namespace App\Repositories\Eloquent;

use App\Models\FollowupHistory;
use App\Repositories\Contracts\FollowUpHistoryRepositoryInterface;

class FollowUpHistoryRepository extends BaseRepository implements FollowUpHistoryRepositoryInterface
{
    public function __construct(FollowupHistory $model)
    {
        parent::__construct($model);
    }
}
