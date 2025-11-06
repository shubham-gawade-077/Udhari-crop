<?php
namespace App\Repositories\Eloquent;

use App\Models\LeadSource;
use App\Repositories\Contracts\LeadSourceRepositoryInterface;

class LeadSourceRepository extends BaseRepository implements LeadSourceRepositoryInterface
{
    public function __construct(LeadSource $model)
    {
        parent::__construct($model);
    }
}
