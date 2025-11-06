<?php
namespace App\Repositories\Eloquent;

use App\Models\Education;
use App\Repositories\Contracts\EducationRepositoryInterface;
use App\Repositories\Contracts\BaseRepositoryInterface;

class EducationRepository extends BaseRepository implements EducationRepositoryInterface
{
    public function __construct(Education $model)
    {
        parent::__construct($model);
    }
}
