<?php
namespace App\Repositories\Eloquent;

use App\Models\Agency;
use App\Repositories\Contracts\AgencyRepositoryInterface;

class AgencyRepository extends BaseRepository implements AgencyRepositoryInterface
{
    public function __construct(Agency $model)
    {
        parent::__construct($model);
    }
}
    