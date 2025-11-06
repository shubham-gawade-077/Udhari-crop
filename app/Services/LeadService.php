<?php

namespace App\Services;

use App\Repositories\Contracts\LeadRepositoryInterface;
use App\Repositories\Contracts\FollowUpHistoryRepositoryInterface;
use App\Repositories\Contracts\FollowUpRepositoryInterface;
use App\Services\Contracts\LeadServiceInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LeadService implements LeadServiceInterface
{
    protected $repo;
    protected $followUpRepo;
    protected $followUpHistoryRepo;
    protected $userRepo;
    protected $customerRepo;

    public function __construct(LeadRepositoryInterface $repo, FollowUpRepositoryInterface $followUpRepo, FollowUpHistoryRepositoryInterface $followUpHistoryRepo, UserRepositoryInterface $userRepo, CustomerRepositoryInterface $customerRepo)
    {
        $this->repo = $repo;
        $this->followUpRepo = $followUpRepo;
        $this->followUpHistoryRepo = $followUpHistoryRepo;
        $this->userRepo = $userRepo;
        $this->customerRepo = $customerRepo;
    }

    public function createLead(array $data)
    {
        DB::beginTransaction();
        try {
            $data['created_by_id'] = Auth::id();
            $data['service_interest'] = $data['service_interest'] == 'Yes' ? 1 : 0;
            $numbers = array_values(
                array_filter($data['alternative_number'], fn($num) => !is_null($num) && $num !== '')
            );
            $data['alternative_number'] = !empty($numbers) ? json_encode($numbers) : null;
            $lead = $this->repo->create($data);
            $followUpData = $this->prepareFollowUp($lead->toArray());
            $this->followUpRepo->create($followUpData);
            DB::commit();
            return $lead;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LeadService@createLead error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    /**
     * Get all users for DataTables server-side processing.
     *
     * @param Request $request
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation|\Illuminate\Support\Collection
     */
    public function getAllForDataTable($request)
    {
        $columns = [
            'name', 'email', 'mobile', 'company', 'source_id', 'referred_by', 'created_by_id', 'notes'
        ];
        $result = $this->repo->getDataTableResponse($request, $columns,[],['staff','leadSource']);
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];
        $data = $data->values()->map(function ($item, $key) use ($start) {
            $item['DT_RowIndex'] = $start + $key + 1;

            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

            // Address info from userable relation
            $item['source_id'] = $item->leadSource->name ?? '-';
            $item['created_by_id'] = $item->staff->name ?? '-';

            $viewBtn = $id ? '<a href="' . route('lead.edit', $id) . '" class="btn btn-sm btn-primary me-1" title="View">
                                <i class="fas fa-pencil-alt"></i>
                            </a>' : '';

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
    }

    public function getLeadById($id)
    {
        try {
            return $this->repo->findById($id);
        } catch (\Exception $e) {
            Log::error('LeadService@getLeadById error: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    public function updateLead($id, $data)
    {
        try {
            $data['service_interest'] = $data['service_interest'] == 'Yes' ? 1 : 0;
            $numbers = array_values(
                array_filter($data['alternative_number'], fn($num) => !is_null($num) && $num !== '')
            );
            $data['alternative_number'] = !empty($numbers) ? json_encode($numbers) : null;
            $this->repo->update($id, $data);
            return true;
        } catch (\Exception $e) {
            Log::error('LeadService@updateLead error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }


    public function deleteLead($id): bool
    {
        DB::beginTransaction();
        try {
            // Delete related follow ups and follow up history
            $this->followUpHistoryRepo->deleteWithWhere(['lead_id' => $id]);
            $this->followUpRepo->deleteWithWhere(['lead_id' => $id]);
            $this->repo->delete($id);
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('LeadService@deleteLead error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    public function prepareFollowUp($data)
    {
        try {
            return [
                'staff_id'          => $data['created_by_id'] ?? null,
                'lead_id'           => $data['id'] ?? null,
                'type_id'           => null,
                'status_id'         => null,
                'notes'             => 'Lead Created',
                'last_contact_date' => Carbon::parse($data['created_at'])->format('Y-m-d') ?? null,
                'next_followup_date'=> null,
            ];

        } catch (\Exception $e) {
            Log::error('LeadService@deleteLead error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    public function prepareFollowHistory($data ,$contacted_at = null)
    {
        try {
            return [
                'follow_up_id' => $data['id'] ?? null,
                'staff_id'     => $data['staff_id'] ?? null,
                'lead_id'       => $data['lead_id'] ?? null,
                'type_id'      => null,
                'status_id'    => null,
                'notes'        => "Lead Created",
                'contacted_at' => $contacted_at ?? null,
            ];

        } catch (\Exception $e) {
            Log::error('LeadService@deleteLead error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    public function globalSearch($request)
    {
        try {
            $query = $request->input('query', '');
            if (empty($query)) {
                return response()->json([], 200);
            }

            $results = collect();

            // Define repositories and searchable columns
            $searchMap = [
                'leads' => ['repo' => $this->repo, 'columns' => ['name', 'email', 'mobile', 'company']],
                'users' => ['repo' => $this->userRepo, 'columns' => ['name', 'email', 'phone']],
            ];

            foreach ($searchMap as $type => $data) {
                $searchConditions = [];
                foreach ($data['columns'] as $column) {
                    $searchConditions[] = [$column, 'LIKE', '%' . $query . '%'];
                }

                $items = $data['repo']->where($searchConditions,true)->limit(10)->get();
                
                foreach ($items as $item) {
                    $url = ($type === 'leads') 
                    ? route('lead.edit', $item->id) 
                    : (($item->roleType == 2) 
                        ? route('staff.show', $item->id) 
                        : (($item->roleType == 3) 
                            ? route('customer.edit', $item->id) 
                            : '#'
                        )
                    );
                    $results->push([
                        'type' => $type,
                        'id' => $item->id,
                        'name' => $item->name,
                        'email' => $item->email ?? null,
                        'mobile' => $item->mobile ?? null,
                        'company' => $item->company ?? null,
                        'url' => $url,
                    ]);
                }
            }
            
            return response()->json($results, 200);
        } catch (\Exception $e) {
            Log::error('GlobalSearch error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'data' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
