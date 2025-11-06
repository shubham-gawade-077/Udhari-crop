<?php

namespace App\Repositories\Contracts;

interface SubCustomerRepositoryInterface extends BaseRepositoryInterface
{
        public function findByMobile($mobile);

}
