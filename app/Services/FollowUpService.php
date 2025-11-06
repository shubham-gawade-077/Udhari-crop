<?php

namespace App\Services;

use App\Services\Contracts\FollowUpServiceInterface;
use App\Repositories\Contracts\{FollowUpRepositoryInterface,FollowUpTypeRepositoryInterface,FollowUpStatusRepositoryInterface};
use App\Repositories\Contracts\FollowUpHistoryRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\LeadRepositoryInterface;
use App\Repositories\Contracts\IndustryRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FollowUpService implements FollowUpServiceInterface
{
    protected $repo;
    protected $userRepo;
    protected $followUpHistoryRepo;
    protected $leadRepo;
    protected $followUpTypeRepo;
    protected $followUpStatusRepo;
    protected $industryRepository;
    /**
     * FollowUpService constructor.
     *
     * @param FollowUpRepositoryInterface $repo
     * @param UserRepositoryInterface $userRepo
     * @param FollowUpHistoryRepositoryInterface $followUpHistoryRepo
     * @param LeadRepositoryInterface $leadRepo
     */
    public function __construct(FollowUpRepositoryInterface $repo, UserRepositoryInterface $userRepo, FollowUpHistoryRepositoryInterface $followUpHistoryRepo, LeadRepositoryInterface $leadRepo, FollowUpTypeRepositoryInterface $followUpTypeRepo, FollowUpStatusRepositoryInterface $followUpStatusRepo, IndustryRepositoryInterface $industryRepository)
    {
        $this->repo = $repo;
        $this->userRepo = $userRepo;
        $this->followUpHistoryRepo = $followUpHistoryRepo;
        $this->leadRepo = $leadRepo;
        $this->followUpTypeRepo = $followUpTypeRepo;
        $this->followUpStatusRepo = $followUpStatusRepo;
        $this->industryRepository = $industryRepository;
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
                'staff_id', 'lead_id', 'type_id', 'status_id', 'notes', 'last_contact_date', 'next_followup_date'
            ];
            $getStaffData = $this->userRepo->where(['roleType' => 2])->get();
            
            // Build filter conditions
            $filter = [];
            if(Auth::user()->role_id!=1 && Auth::user()->roleType==2){
                $filter['staff_id'] = Auth::id();
            }
            if ($request->filled('status_id')) {
                $filter['status_id'] = $request->input('status_id');
            }
            if ($request->filled('staff_id')) {
                $filter['staff_id'] = $request->input('staff_id');
            }
            if ($request->filled('tag')) {
                $filter['tag'] = $request->input('tag');
            }
            if ($request->filled('industry')) {
                $filter['lead.industry'] = $request->input('industry');
            }
            if ($request->filled('leadtype')) {
                $filter['lead.leadtype'] = $request->input('leadtype');
            }
            if ($request->filled('subindustry')) {
                $filter['lead.subindustry'] = $request->input('subindustry');
            }
            if ($request->filled('service_interest')) {
                $filter['lead.service_interest'] = $request->input('service_interest');
            }
            if ($request->filled('demo') && $request->input('demo')==1) {
                $filter['demo_start_date'] = ['<=', now()->format('Y-m-d')];
            }
            if ($request->filled('demo') && $request->input('demo')==1) {
                $filter['demo_end_date'] = ['>=', now()->format('Y-m-d')];
            }
            if ($request->filled('followup_type_id')) {
                $filter['type_id'] = $request->input('followup_type_id');
            }
            if ($request->filled('next_followup_date')) {
                $filter['next_followup_date'] = $request->input('next_followup_date');
            }

            $result = $this->repo->getDataTableResponse($request, $columns, $filter, ['followupType','followupStatus','lead','staff','lead.leadSource']);
            $data = $result['data'];
            $start = $result['start'];
            $recordsTotal = $result['recordsTotal'];
            $recordsFiltered = $result['recordsFiltered'];
            $data = $data->values()->map(function ($item, $key) use ($start, $getStaffData) {
                $item['DT_RowIndex'] = $start + $key + 1;

                $id = isset($item['lead_id']) 
                    ? $item['lead_id'] 
                    : (isset($item->lead_id) ? $item->lead_id : null);

                $url = $id ? route('followup.show', $id) : '#';

                $item['leadData'] = "
                    <div class=\"ms-1 ms-sm-3\">
                        <p class=\"fw-semi-bold mb-3 mb-sm-2\">
                            <a href=\"{$url}\">" . ($item->lead->name ?? 'Lead') . "</a>
                        </p>
                        <div class=\"row align-items-center gx-0 gy-2\">
                            <div class=\"col-auto lh-1 me-3\">
                                <small class=\"badge rounded badge-subtle-success\">" . ($item->lead->mobile ?? '-') . "</small>
                            </div>
                        </div>
                    </div>
                ";

                $item['status'] = ($item->followupStatus->name ?? '-');


                // Dynamic staff select
                $staffOptions = "<option value=''>None</option>";
                foreach ($getStaffData as $staff) {
                    $staffOptions .= "<option value='" . htmlspecialchars($staff->id) . "'";
                    if (isset($item['staff_id']) && $item['staff_id'] == $staff->id) {
                        $staffOptions .= " selected";
                    }
                    $staffOptions .= ">" . htmlspecialchars($staff->name) . "</option>";
                }
                $item['staff_id'] = "<select class=\"form-select form-select-sm\">$staffOptions</select>";

                return $item;
            });
            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('FollowUpService@getAllForDataTable error: ' . $e->getMessage(), ['exception' => $e]);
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
     * Update a follow up Status by its ID.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateFollowUp($id, $data)
    {
        try {
            $followUp = $this->repo->findById($id);
            if (!$followUp) {
                throw new \Exception('Follow Up Status not found');
            }
            $followUp->staff_id = $data['staff_id'];
            $followUp->save();
            return $followUp;
        } catch (\Exception $e) {
            Log::error('FollowUpService@updateFollowUp error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }

    /**
     * Update a follow up Status by its ID.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function getHistoryFollowUp($id)
    {
        try {
            $followUp = $this->leadRepo->findById($id,['leadSource','staff']);
            if (!$followUp) {
                throw new \Exception('Lead not found');
            }
            $followUpHistory = $this->followUpHistoryRepo->where(['lead_id' => $id])->with(['followupType','followupStatus','staff'])->orderBy('id','desc')->get();

            $getStaffData=$this->userRepo->where(['roleType' => 2])->get();
            $followTypeData=$this->followUpTypeRepo->all();
            $followStatusData=$this->followUpStatusRepo->all();
            $followUpData = $this->repo->findBy('lead_id', $id);
            return ['leadData' => $followUp, 'followUpHistory' => $followUpHistory, 'getStaffData' => $getStaffData, 'followTypeData' => $followTypeData,'followStatusData' => $followStatusData, 'followUpData' => $followUpData];
        } catch (\Exception $e) {
            Log::error('FollowUpService@getHistoryFollowUp error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }


    public function getAllFilterData()
    {
        try {
            $getStaffData=$this->userRepo->where(['roleType' => 2])->get();
            $followTypeData=$this->followUpTypeRepo->all();
            $followStatusData=$this->followUpStatusRepo->all();
            $industries = $this->industryRepository->all(['id', 'name']);
            return ['getStaffData' => $getStaffData, 'followTypeData' => $followTypeData,'followStatusData' => $followStatusData,'industries' => $industries];
        } catch (\Exception $e) {
            Log::error('FollowUpService@getHistoryFollowUp error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }

    /**
     * Store a new follow up history record.
     *
     * @param array $data
     * @return mixed
     */
    public function storeHistoryFollowUp($data)
    {
        try {
            $history = $this->followUpHistoryRepo->create($data);
            return $history;
        } catch (\Exception $e) {
            Log::error('FollowUpService@storeHistoryFollowUp error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }

    public function updateCreateFollowUp($data)
    {
        try {
            // Handle attachment upload if present and is an UploadedFile
            if (isset($data['attachment']) && $data['attachment'] instanceof \Illuminate\Http\UploadedFile) {
                $data['attachment'] = $data['attachment']->store('attachments', 'public');
            }

            $followUpData = $this->repo->findBy('lead_id', $data['lead_id']);
            if (isset($followUpData->id)) {
                if ((isset($followUpData->next_followup_date)) && $followUpData->next_followup_date != null) {
                    $data['last_contact_date'] = $followUpData->next_followup_date;
                }
            }
            $history = $this->repo->updateOrCreate(['lead_id' => $data['lead_id']], $data);
            return $history;
        } catch (\Exception $e) {
            Log::error('FollowUpService@updateCreateFollowUp error: ' . $e->getMessage(), ['exception' => $e]);
            throw $e;
        }
    }
}

// This file should be renamed to FollowUpService.php to match the class name.
