<?php
namespace App\Repositories\Eloquent;

use App\Models\Subcustomer;
use App\Repositories\Contracts\SubCustomerRepositoryInterface;

class SubCustomerRepository extends BaseRepository implements SubCustomerRepositoryInterface
{
    public function __construct(Subcustomer $model)
    {
        parent::__construct($model);
    }
    public function findByMobile($mobile)
{
    return $this->model->where('mobile', $mobile)->first();
}

}
