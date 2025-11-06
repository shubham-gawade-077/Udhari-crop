<?php
namespace App\Repositories\Eloquent;

use App\Models\FollowupStatus;
use App\Repositories\Contracts\FollowUpStatusRepositoryInterface;

class FollowUpStatusRepository extends BaseRepository implements FollowUpStatusRepositoryInterface
{
    public function __construct(FollowupStatus $model)
    {
        parent::__construct($model);
    }
}
