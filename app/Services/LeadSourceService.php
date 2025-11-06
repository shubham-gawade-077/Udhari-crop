<?php

namespace App\Services;

use App\Services\Contracts\LeadSourceServiceInterface;
use App\Repositories\Eloquent\LeadSourceRepository;
use Illuminate\Support\Facades\Log;

class LeadSourceService implements LeadSourceServiceInterface
{
    protected $repo;
    public function __construct(LeadSourceRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all lead sources for DataTables server-side processing.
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
            Log::error('LeadSourceService@getAllForDataTable error: ' . $e->getMessage(), ['exception' => $e]);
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
     * Create a new lead source.
     *
     * @param array $data
     * @return mixed
     */
    public function createLeadSource(array $data)
    {
        try {
            return $this->repo->create($data);
        } catch (\Exception $e) {
            Log::error('LeadSourceService@createLeadSource error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    /**
     * Get a lead source by its ID.
     *
     * @param int $id
     * @return mixed
     */
    public function getLeadSourceById($id)
    {
        try {
            return $this->repo->findById($id);
        } catch (\Exception $e) {
            Log::error('LeadSourceService@getLeadSourceById error: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    /**
     * Update a lead source by its ID.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateLeadSource($id, $data)
    {
        try {
            $leadSource = $this->repo->findById($id);
            if (!$leadSource) {
                throw new \Exception('Lead Source not found');
            }
            $leadSource->name = $data['name'];
            $leadSource->save();
            return $leadSource;
        } catch (\Exception $e) {
            Log::error('LeadSourceService@updateLeadSource error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }

    public function deleteLeadSource($id): bool
    {
        try {
            $leadSource = $this->repo->findById($id);
            if (!$leadSource) {
                return false;
            }
            $leadSource->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('LeadSourceService@deleteLeadSource error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }
}
