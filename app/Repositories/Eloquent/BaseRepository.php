<?php
namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Http\Request;
abstract class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    public function __construct($model)
    {
        $this->model = $model;
    }


    /**
     * Create a new model instance.
     * @param array $data
     * @return mixed
     * @throws \Exception
     */
    public function create(array $data)
    {
        try {
            return $this->model::create($data);
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Get all model records.
     * @param array $columns
     * @return mixed
     * @throws \Exception
     */
    public function all($columns = ['*'])
    {
        try {
            return $this->model::all($columns);
            // return $this->model->select($columns)->get();

        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Paginate model records.
     * @param int $perPage
     * @param array $columns
     * @return mixed
     * @throws \Exception
     */
    public function paginate($perPage = 15, $columns = ['*'])
    {
        try {
            return $this->model::paginate($perPage, $columns);
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Find a model by ID, optionally loading relations.
     * @param int $id
     * @param array $relations
     * @return mixed
     * @throws \Exception
     */
    public function findById(int $id, $relations = [])
    {

        try {
            if (!empty($relations)) {
                return $this->model::with($relations)->findOrFail($id);
            }
            return $this->model::findOrFail($id);
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Find a model by column and value, optionally loading relations.
     * @param string $column
     * @param mixed $value
     * @param array $relations
     * @return mixed
     * @throws \Exception
     */
    public function findBy($column, $value, $relations = [])
    {
        try {
            $query = $this->model::where($column, $value);
            if (!empty($relations)) {
                $query->with($relations);
            }
            return $query->first();
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Update a model by ID.
     * @param int $id
     * @param array $data
     * @return mixed
     * @throws \Exception
     */
    public function update(int $id, array $data)
    {
        try {
            $instance = $this->model::findOrFail($id);
            $instance->update($data);
            return $instance;
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Delete a model by ID.
     * @param int $id
     * @return mixed
     * @throws \Exception
     */
    public function delete(int $id)
    {
        try {
            return $this->model::destroy($id);
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Delete a model by ID.
     * @param int $id
     * @return mixed
     * @throws \Exception
     */
    public function deleteWithWhere(array $where=[])
    {
        try {
            $instance = $this->model::where($where);
            return $instance->delete();
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Eager load relations.
     * @param array $relations
     * @return mixed
     * @throws \Exception
     */
    public function with(array $relations)
    {
        try {
            return $this->model::with($relations);
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Query with where conditions.
     * @param array $conditions
     * @return mixed
     * @throws \Exception
     */
    public function where(array $conditions, $or = false)
    {
        try {
            $query = $this->model::query();

            if ($or) {
                // OR condition
                $query->where(function ($q) use ($conditions) {
                    foreach ($conditions as $condition) {
                        [$column, $operator, $value] = $condition;
                        $q->orWhere($column, $operator, $value);
                    }
                });
            } else {
                // Keep old behavior (AND)
                $query->where($conditions);
            }

            return $query;
        } catch (\Exception $e) {
            throw $e;
        }
    }



    /**
     * Add a related model to a relation.
     * @param int $id
     * @param string $relation
     * @param array $relatedData
     * @return mixed
     * @throws \Exception
     */
    public function addRelation($id, $relation, $relatedData)
    {
        try {
            $instance = $this->model::findOrFail($id);
            return $instance->$relation()->create($relatedData);
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Sync related models to a relation.
     * @param int $id
     * @param string $relation
     * @param array $relatedIds
     * @return mixed
     * @throws \Exception
     */
    public function syncRelation($id, $relation, $relatedIds)
    {
        try {
            $instance = $this->model::findOrFail($id);
            return $instance->$relation()->sync($relatedIds);
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Build a query for DataTables server-side processing.
     *
     * @param Request $request
     * @param array $searchableColumns
     * @return \Illuminate\Database\Eloquent\Builder
     * @throws \Exception
     */
    /**
     * Build a query for DataTables server-side processing, with optional eager loading.
     *
     * @param Request $request
     * @param array $searchableColumns
     * @param array $where
     * @param array $with
     * @return \Illuminate\Database\Eloquent\Builder
     * @throws \Exception
     */
    public function getDataTableQuery($request, array $searchableColumns, array $where = [], array $with = [])
    {
        try {
            $query = $this->model::query();
            if (!empty($with)) {
                $query->with($with);
            }
            if (!empty($where)) {
                $query->where($where);
            }
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search, $searchableColumns) {
                    foreach ($searchableColumns as $column) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                });
            }

            $orderColumnIndex = $request->input('order.0.column', 0);
            $orderDir = $request->input('order.0.dir', 'asc');
            $orderColumn = $request->input("columns.{$orderColumnIndex}.data", 'id');

            if (in_array($orderColumn, $searchableColumns)) {
                $query->orderBy($orderColumn, $orderDir);
            }

            return $query;
        } catch (\Exception $e) {
            throw $e;
        }
    }


    /**
     * Return a JSON response for DataTables server-side processing.
     *
     * @param Request $request
     * @param array $searchableColumns
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    // public function getDataTableResponse($request, array $searchableColumns,array $where = [], array $with = [])
    // {
    //     try {
    //         $query = $this->getDataTableQuery($request, $searchableColumns, $where, $with);
    //         $recordsFiltered = $query->count();
    //         $recordsTotal = $this->model->where($where)->count();

    //         $start = $request->input('start', 0);
    //         $length = $request->input('length', 10);
    //         $data= $query->skip($start)->take($length)->get();
    //         return ['data'=>$data,'start'=>$start, 'recordsTotal'=>$recordsTotal, 'recordsFiltered'=>$recordsFiltered];

    //         // Add DT_RowIndex and action for DataTables
            
    //     } catch (\Exception $e) {
    //         throw $e;
    //     }
    // }

    public function getDataTableResponse($request, array $searchableColumns, array $where = [], array $with = [])
    {
        try {
            $query = $this->model->with($with);

            // Apply filters (direct & relation-based)
            foreach ($where as $field => $value) {
                if (is_array($value) && $value[0] === 'between') {
                    $query->whereBetween($field, $value[1]);

                } elseif (is_array($value) && $value[0] === 'between_columns') {
                    [$colStart, $colEnd] = $value[1];
                    $query->whereColumn($colStart, '<=', $field)
                        ->whereColumn($colEnd, '>=', $field);

                } elseif (is_array($value) && in_array($value[0], ['=', '!=', '>', '>=', '<', '<='])) {
                    $query->where($field, $value[0], $value[1]);

                } elseif (str_contains($field, '.')) {
                    [$relation, $column] = explode('.', $field, 2);
                    $query->whereHas($relation, function ($q) use ($column, $value) {
                        if (is_array($value) && $value[0] === 'between') {
                            $q->whereBetween($column, $value[1]);
                        } elseif (is_array($value) && in_array($value[0], ['=', '!=', '>', '>=', '<', '<='])) {
                            $q->where($column, $value[0], $value[1]);
                        } else {
                            $q->where($column, $value);
                        }
                    });

                } else {
                    $query->where($field, $value);
                }
            }


            // Apply search if needed
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search, $searchableColumns) {
                    foreach ($searchableColumns as $col) {
                        if (str_contains($col, '.')) {
                            // search in relation
                            [$relation, $column] = explode('.', $col, 2);
                            $q->orWhereHas($relation, function ($q2) use ($column, $search) {
                                $q2->where($column, 'like', "%{$search}%");
                            });
                        } else {
                            // search in direct column
                            $q->orWhere($col, 'like', "%{$search}%");
                        }
                    }
                });
            }

            // Count before pagination
            $recordsFiltered = $query->count();
            $recordsTotal = $this->model->count();

            // Pagination
            $start = $request->input('start', 0);
            $length = $request->input('length', 10);
            $data = $query->skip($start)->take($length)->get();

            return [
                'data' => $data,
                'start' => $start,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
            ];

        } catch (\Exception $e) {
            throw $e;
        }
    }



    /**
     * Update an existing model or create a new one.
     * @param array $attributes
     * @param array $values
     * @return mixed
     * @throws \Exception
     */
    public function updateOrCreate(array $attributes=[], array $values=[])
    {
        try {
            return $this->model::updateOrCreate($attributes, $values);
        } catch (\Exception $e) {
            throw $e;
        }
    }

}
