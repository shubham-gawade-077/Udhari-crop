<?php

namespace App\Services;

use App\Services\Contracts\FollowUpStatusServiceInterface;
use App\Repositories\Contracts\FollowUpStatusRepositoryInterface;
use Illuminate\Support\Facades\Log;

class FollowUpStatusService implements FollowUpStatusServiceInterface
{
    protected $repo;
    public function __construct(FollowUpStatusRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all follow up Statuss for DataTables server-side processing.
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
            Log::error('FollowUpStatusService@getAllForDataTable error: ' . $e->getMessage(), ['exception' => $e]);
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
     * Create a new follow up Status.
     *
     * @param array $data
     * @return mixed
     */
    public function createFollowUpStatus(array $data)
    {
        try {
            return $this->repo->create($data);
        } catch (\Exception $e) {
            Log::error('FollowUpStatusService@createFollowUpStatus error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    /**
     * Get a follow up Status by its ID.
     *
     * @param int $id
     * @return mixed
     */
    public function getFollowUpStatusById($id)
    {
        try {
            return $this->repo->findById($id);
        } catch (\Exception $e) {
            Log::error('FollowUpStatusService@getFollowUpStatusById error: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    /**
     * Update a follow up Status by its ID.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateFollowUpStatus($id, $data)
    {
        try {
            $followUpStatus = $this->repo->findById($id);
            if (!$followUpStatus) {
                throw new \Exception('Follow Up Status not found');
            }
            $followUpStatus->name = $data['name'];
            $followUpStatus->save();
            return $followUpStatus;
        } catch (\Exception $e) {
            Log::error('FollowUpStatusService@updateFollowUpStatus error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }

    public function deleteFollowUpStatus($id): bool
    {
        try {
            $followUpStatus = $this->repo->findById($id);
            if (!$followUpStatus) {
                return false;
            }
            $followUpStatus->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('FollowUpStatusService@deleteFollowUpStatus error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }
}

// This file should be renamed to FollowUpStatusService.php to match the class name.
