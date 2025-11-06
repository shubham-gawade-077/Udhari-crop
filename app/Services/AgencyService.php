<?php

namespace App\Services;

use App\Services\Contracts\AgencyServiceInterface;
use App\Repositories\Contracts\AgencyRepositoryInterface;

class AgencyService implements AgencyServiceInterface
{
    protected $repo;

    public function __construct(AgencyRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function create(array $data)
    {
        return $this->repo->create($data);
    }

    public function getAllForDataTable($request)
    {
        $columns = ['id', 'name'];
        
        if(auth()->user()->roleType === null || auth()->user()->roleType === 2)
        {
            $where=[];
        }else
        {
            $where=['client_id'=>auth()->user()->id];
        }
        $result = $this->repo->getDataTableResponse($request, $columns, $where);
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];

        // Build a lookup for parent names
        $agencyLookup = $data->pluck('name', 'id');

        $data = $data->values()->map(function ($item, $key) use ($start, $agencyLookup) {
            $item['DT_RowIndex'] = $start + $key + 1;
            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);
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
        return $this->repo->where([])->get();
    }

    public function findById($id)
    {
        return $this->repo->findById($id);
    }

    public function update($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }

    public function getAgenciesByCustomer($customerId)
    {
        return $this->repo->where(['client_id' => $customerId])->get();
    }
}