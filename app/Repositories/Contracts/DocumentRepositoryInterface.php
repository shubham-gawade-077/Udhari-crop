<?php
namespace App\Repositories\Contracts;

interface DocumentRepositoryInterface extends BaseRepositoryInterface
{
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
