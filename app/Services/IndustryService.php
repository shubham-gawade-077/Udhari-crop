<?php

namespace App\Services;

use App\Services\Contracts\IndustryServiceInterface;
use App\Repositories\Contracts\IndustryRepositoryInterface;

class IndustryService implements IndustryServiceInterface
{
    protected $industryRepo;

    public function __construct(IndustryRepositoryInterface $industryRepo)
    {
        $this->industryRepo = $industryRepo;
    }

    public function create(array $data)
    {
        $data['parent_id'] = $data['type'];
        unset($data['type']);   
        return $this->industryRepo->create($data);
    }

    public function getAllForDataTable($request)
    {
        $columns = ['id', 'name', 'parent_id'];
        $result = $this->industryRepo->getDataTableResponse($request, $columns);
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];

        // Build a lookup for parent names
        $industryLookup = $data->pluck('name', 'id');

        $data = $data->values()->map(function ($item, $key) use ($start, $industryLookup) {
            $item['DT_RowIndex'] = $start + $key + 1;
            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

            // Add parent name if parent_id exists and is not 0
            $parentName = (empty($item['parent_id']) || $item['parent_id'] == 0)
                ? 'Self'
                : (isset($industryLookup[$item['parent_id']]) ? $industryLookup[$item['parent_id']] : null);
            $item['parent_name'] = $parentName;

            $editBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-primary btn-edit" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>' : '';
            $deleteBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-danger btn-delete" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>' : '';
            $item['action'] = $editBtn . ' ' . $deleteBtn;

            return $item;
        });

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function getAll()
    {
        return $this->industryRepo->where(['parent_id' => null])->get();
    }

    public function findById($id)
    {
        return $this->industryRepo->findById($id);
    }

    public function update($id, array $data)
    {
        $data['parent_id'] = $data['type'];
        unset($data['type']);   
        return $this->industryRepo->update($id, $data);
    }

    public function delete($id)
    {
        $parentId = $this->industryRepo->findBy('parent_id', $id);
        if(isset($parentId->id)){
            throw new \Exception("Cannot delete industry with child industries.");

        }
        return $this->industryRepo->delete($id);
    }

    public function getSubindustries($industryId)
    {
        return $this->industryRepo->where(['parent_id' => $industryId])->get();
    }
}