<?php 
namespace App\Http\Controllers\LeadFollowup;

use App\Http\Controllers\Controller;
use App\Http\Requests\Followup\FollowUpHistoryRequest;
use Illuminate\Http\Request;
use App\Services\Contracts\FollowUpServiceInterface;
use Illuminate\Support\Facades\Log;

class FollowUpController extends Controller
{
    protected $service;

    public function __construct(FollowUpServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the follow up types.
     */
    public function index()
    {
        try {
            $filterData = $this->service->getAllFilterData(); // Fetch filter data
            return view('followUp.index', compact('filterData'));
        } catch (\Exception $e) {
            Log::error('FollowUpStatusController@index error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Return data for DataTable listing.
     */
    public function datatable(Request $request)
    {
        try {
            return $this->service->getAllForDataTable($request);
        } catch (\Exception $e) {
            Log::error('FollowUpStatusController@datatable error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created follow up type in storage.
     */
    public function store(FollowUpHistoryRequest $request)
    {
        try {
            $validated = $request->validated();
            $followUpStatus = $this->service->updateCreateFollowUp($validated);
            return response()->json([
                'success' => true,
                'message' => 'Follow Up Type saved successfully.',
                'data' => $followUpStatus
            ]);
        } catch (\Exception $e) {
            Log::error('FollowUpStatusController@store error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request.'
            ], 500);
        }
    }

    /**
     * Update the specified follow up type in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $updated = $this->service->updateFollowUp($id, $request);
            return response()->json([
                'success' => true,
                'message' => 'Follow Up Type updated successfully.',
                'data' => $updated
            ]);
        } catch (\Exception $e) {
            Log::error('FollowUpStatusController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the follow up type.'
            ], 500);
        }
    }


    public function show(Request $request, $id)
    {
        try {
            $leadDatas = $this->service->getHistoryFollowUp($id);
            $tickets = $leadDatas['followUpHistory'];
            $leadData = $leadDatas['leadData'];
            $getStaffData = $leadDatas['getStaffData'];
            $followType = $leadDatas['followTypeData'];
            $followStatus = $leadDatas['followStatusData'];
            $followUpData = $leadDatas['followUpData'];
            return view('followUp.show', compact('leadData', 'tickets', 'getStaffData', 'followType', 'followStatus', 'followUpData'));
        } catch (\Exception $e) {
            Log::error('FollowUpStatusController@show error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving the follow up type.'
            ], 500);
        }
    }

}
