<?php 
namespace App\Http\Controllers\LeadFollowup;

use App\Http\Controllers\Controller;
use App\Http\Requests\Followup\LeadSourceRequest;
use Illuminate\Http\Request;
use App\Services\Contracts\LeadSourceServiceInterface;
use Illuminate\Support\Facades\Log;

class LeadSourceController extends Controller
{
    protected $service;

    public function __construct(LeadSourceServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the lead sources.
     */
    public function index()
    {
        try {
            return view('leadSource.index');
        } catch (\Exception $e) {
            Log::error('LeadSourceController@index error: ' . $e->getMessage(), ['exception' => $e]);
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
            Log::error('LeadSourceController@datatable error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created lead source in storage.
     */
    public function store(LeadSourceRequest $request)
    {
        try {
            $validated = $request->validated();
            $leadSource = $this->service->createLeadSource($validated);
            return response()->json([
                'success' => true,
                'message' => 'Lead Source saved successfully.',
                'data' => $leadSource
            ]);
        } catch (\Exception $e) {
            Log::error('LeadSourceController@store error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request.'
            ], 500);
        }
    }

    /**
     * Get the specified lead source for editing.
     */
    public function edit($id)
    {
        try {
            $leadSource = $this->service->getLeadSourceById($id);
            return response()->json($leadSource);
        } catch (\Exception $e) {
            Log::error('LeadSourceController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified lead source in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $updated = $this->service->updateLeadSource($id, $request);
            return response()->json([
                'success' => true,
                'message' => 'Lead Source updated successfully.',
                'data' => $updated
            ]);
        } catch (\Exception $e) {
            Log::error('LeadSourceController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the lead source.'
            ], 500);
        }
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy($id)
    {
        try {
            $this->service->deleteLeadSource($id);
            return response()->json([
                'success' => true,
                'message' => 'Lead Source deleted successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
