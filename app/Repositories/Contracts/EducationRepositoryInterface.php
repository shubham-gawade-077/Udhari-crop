<?php
namespace App\Repositories\Contracts;

interface EducationRepositoryInterface extends BaseRepositoryInterface
{
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
