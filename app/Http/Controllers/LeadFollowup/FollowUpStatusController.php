<?php 
namespace App\Http\Controllers\LeadFollowup;

use App\Http\Controllers\Controller;
use App\Http\Requests\Followup\FollowUpStatusRequest;
use Illuminate\Http\Request;
use App\Services\Contracts\FollowUpStatusServiceInterface;
use Illuminate\Support\Facades\Log;

class FollowUpStatusController extends Controller
{
    protected $service;

    public function __construct(FollowUpStatusServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the follow up types.
     */
    public function index()
    {
        try {
            return view('followUpStatus.index');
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
    public function store(FollowUpStatusRequest $request)
    {
        try {
            $validated = $request->validated();
            $followUpStatus = $this->service->createFollowUpStatus($validated);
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
     * Get the specified follow up type for editing.
     */
    public function edit($id)
    {
        try {
            $followUpStatus = $this->service->getFollowUpStatusById($id);
            return response()->json($followUpStatus);
        } catch (\Exception $e) {
            Log::error('FollowUpStatusController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified follow up type in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $updated = $this->service->updateFollowUpStatus($id, $request);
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

    /**
     * Remove the specified follow up type from storage.
     */
    public function destroy($id)
    {
        try {
            $this->service->deleteFollowUpStatus($id);
            return response()->json([
                'success' => true,
                'message' => 'Follow Up Type deleted successfully.'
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
