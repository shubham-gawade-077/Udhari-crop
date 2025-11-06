<?php
namespace App\Repositories\Contracts;

interface StaffProfileRepositoryInterface extends BaseRepositoryInterface
{
    public function createWithUser(array $data);
    public function updateProfile(int $id, array $data);
}
