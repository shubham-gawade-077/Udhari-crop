<?php
namespace App\Repositories\Eloquent;

use App\Models\Experience;
use App\Repositories\Contracts\ExperienceRepositoryInterface;
use App\Repositories\Contracts\BaseRepositoryInterface;

class ExperienceRepository extends BaseRepository implements ExperienceRepositoryInterface
{
    public function __construct(Experience $model)
    {
        parent::__construct($model);
    }
}
