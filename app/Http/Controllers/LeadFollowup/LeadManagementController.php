<?php 
namespace App\Http\Controllers\LeadFollowup;

use App\Http\Controllers\Controller;
use App\Http\Requests\Followup\LeadRequest;
use App\Repositories\Contracts\IndustryRepositoryInterface;
use App\Repositories\Contracts\LeadSourceRepositoryInterface;
use Illuminate\Http\Request;
use App\Services\Contracts\LeadServiceInterface;
use Illuminate\Support\Facades\Log;

class LeadManagementController extends Controller
{
    protected $service;
    protected $leadSourceRepository;
    protected $industryRepository;

    public function __construct(LeadServiceInterface $service, IndustryRepositoryInterface $industryRepository, LeadSourceRepositoryInterface $leadSourceRepository)
    {
        $this->service = $service;
        $this->leadSourceRepository = $leadSourceRepository;
        $this->industryRepository = $industryRepository;
    }


    public function create()
    {
        $leadSources = $this->leadSourceRepository->all(['id', 'name']);
        $industries = $this->industryRepository->all(['id', 'name']);
        return view('lead.create', compact('leadSources', 'industries'));
    }

    /**
     * Display a listing of the follow up types.
     */
    public function index()
    {
        try {
            return view('lead.index');
        } catch (\Exception $e) {
            Log::error('LeadManagementController@index error: ' . $e->getMessage(), ['exception' => $e]);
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
    public function store(LeadRequest $request)
    {
        try {
            $validated = $request->validated();
            $this->service->createLead($validated);
            return redirect()->route('lead.index')->with('success', 'Lead saved successfully.');
        } catch (\Exception $e) {
            Log::error('LeadManagementController@store error: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->route('lead.index')->with('error', 'An error occurred while processing your request.');
        }
    }

    /**
     * Get the specified follow up type for editing.
     */
    public function edit($id)
    {
        try {
            $lead = $this->service->getLeadById($id);
            $leadSources = $this->leadSourceRepository->all(['id', 'name']);
            $industries = $this->industryRepository->all(['id', 'name']);
            return view('lead.edit', compact('lead', 'leadSources', 'industries'));
        } catch (\Exception $e) {
            Log::error('LeadManagementController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified follow up type in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $updated = $this->service->updateLead($id, $request->all());
            return redirect()->route('lead.index')->with('success', 'Lead saved successfully.');
        } catch (\Exception $e) {
            Log::error('LeadManagementController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->route('lead.index')->with('error', 'An error occurred while updating the lead.');
        }
    }

    /**
     * Remove the specified follow up type from storage.
     */
    public function destroy($id)
    {
        try {
            $this->service->deleteLead($id);
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lead deleted successfully.'
                ]);
            }
            return redirect()->route('lead.index')->with('success', 'Lead deleted successfully.');
        } catch (\Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(), ['exception' => $e]);
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while deleting the lead.'
                ], 500);
            }
            return redirect()->route('lead.index')->with('error', 'An error occurred while deleting the lead.');
        }
    }

    public function search(Request $request)
    {
        try {
            $query = $request->input('query');
            return $this->service->globalSearch($request);
        } catch (\Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(), ['exception' => $e]);
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while retrieving the lead.'
                ], 500);
            }
            return redirect()->route('lead.index')->with('error', 'An error occurred while retrieving the lead.');
        }
    }
}
