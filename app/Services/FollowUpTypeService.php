<?php

namespace App\Services;

use App\Services\Contracts\FollowUpTypeServiceInterface;
use App\Repositories\Contracts\FollowUpTypeRepositoryInterface;
use Illuminate\Support\Facades\Log;

class FollowUpTypeService implements FollowUpTypeServiceInterface
{
    protected $repo;
    public function __construct(FollowUpTypeRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all follow up types for DataTables server-side processing.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllForDataTable($request)
    {
        try {
            $columns = [
                'id', 'name'
            ];
            $result = $this->repo->getDataTableResponse($request, $columns);
            $data = $result['data'];
            $start = $result['start'];
            $recordsTotal = $result['recordsTotal'];
            $recordsFiltered = $result['recordsFiltered'];
            $data = $data->values()->map(function ($item, $key) use ($start) {
                $item['DT_RowIndex'] = $start + $key + 1;

                $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

                $item['name'] = "<a href='#' ><b>{$item->name}</b></a>" ?? '-';

                $viewBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-primary me-1 btn-edit" title="View">
                                <i class="fas fa-pencil-alt"></i>
                            </button>' : '';

                $deleteBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-danger btn-delete" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>' : '';
                $item['action'] = $viewBtn . $deleteBtn;

                return $item;
            });
            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('FollowUpTypeService@getAllForDataTable error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'draw' => 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new follow up type.
     *
     * @param array $data
     * @return mixed
     */
    public function createFollowUpType(array $data)
    {
        try {
            return $this->repo->create($data);
        } catch (\Exception $e) {
            Log::error('FollowUpTypeService@createFollowUpType error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    /**
     * Get a follow up type by its ID.
     *
     * @param int $id
     * @return mixed
     */
    public function getFollowUpTypeById($id)
    {
        try {
            return $this->repo->findById($id);
        } catch (\Exception $e) {
            Log::error('FollowUpTypeService@getFollowUpTypeById error: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    /**
     * Update a follow up type by its ID.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateFollowUpType($id, $data)
    {
        try {
            $followUpType = $this->repo->findById($id);
            if (!$followUpType) {
                throw new \Exception('Follow Up Type not found');
            }
            $followUpType->name = $data['name'];
            $followUpType->save();
            return $followUpType;
        } catch (\Exception $e) {
            Log::error('FollowUpTypeService@updateFollowUpType error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }

    public function deleteFollowUpType($id): bool
    {
        try {
            $followUpType = $this->repo->findById($id);
            if (!$followUpType) {
                return false;
            }
            $followUpType->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('FollowUpTypeService@deleteFollowUpType error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }
}

// This file should be renamed to FollowUpTypeService.php to match the class name.
