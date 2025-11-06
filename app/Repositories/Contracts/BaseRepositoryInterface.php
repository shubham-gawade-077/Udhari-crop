<?php
namespace App\Repositories\Contracts;

interface BaseRepositoryInterface
{
    public function create(array $data);
    public function all($columns = ['*']);
    public function paginate($perPage = 15, $columns = ['*']);
    public function findById(int $id, $relations = []);
    public function findBy($column, $value, $relations = []);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function with(array $relations);
    public function where(array $conditions, $or = false);
    public function addRelation($id, $relation, $relatedData);
    public function syncRelation($id, $relation, $relatedIds);
    public function getDataTableQuery($request, array $searchableColumns);
    public function getDataTableResponse($request, array $searchableColumns,array $where = [], array $with = []);
    public function deleteWithWhere(array $where=[]);
    public function updateOrCreate(array $attributes=[], array $values=[]);
}
