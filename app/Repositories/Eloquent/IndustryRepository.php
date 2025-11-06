<?php
namespace App\Repositories\Eloquent;

use App\Models\Industry;
use App\Models\StaffProfile;
use App\Models\User;
use App\Repositories\Contracts\IndustryRepositoryInterface;
use Illuminate\Support\Facades\DB;

class IndustryRepository extends BaseRepository implements IndustryRepositoryInterface
{
    public function __construct(Industry $model)
    {
        parent::__construct($model);
    }
}
