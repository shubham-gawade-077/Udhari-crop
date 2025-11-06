<?php
namespace App\Repositories\Eloquent;

use App\Models\FollowupType;
use App\Repositories\Contracts\FollowUpTypeRepositoryInterface;

class FollowUpTypeRepository extends BaseRepository implements FollowUpTypeRepositoryInterface
{
    public function __construct(FollowupType $model)
    {
        parent::__construct($model);
    }
}
