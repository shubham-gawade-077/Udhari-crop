<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Services\Contracts\StaffServiceInterface;
use App\Http\Requests\Staff\StoreStaffProfileRequest;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class StaffController extends Controller
{
    protected $dashboardService;
    protected $staffService;

    public function __construct(DashboardService $dashboardService, StaffServiceInterface $staffService)
    {
        $this->dashboardService = $dashboardService;
        $this->staffService = $staffService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('Staff.index');
        } catch (\Exception $e) {
            Log::error('StaffController@index error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function datatable(Request $request)
    {
        return $this->staffService->getAllForDataTable($request);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('Staff.create');
        } catch (\Exception $e) {
            Log::error('StaffController@create error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStaffProfileRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->staffService->createStaffProfile($validated, $request);
            if ($result) {
                return redirect()->route('staff.index')->with('success', 'Staff created successfully.');
            } else {
                return back()->withErrors(['error' => 'Failed to create staff profile.'])->withInput();
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('StaffController@store validation error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors($e->validator->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('StaffController@store error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $staff = $this->staffService->getStaffProfileById($id);
            return view('Staff.show', compact('staff'));
        } catch (\Exception $e) {
            Log::error('StaffController@show error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $staff = $this->staffService->getStaffProfileById($id);
            return view('Staff.edit', compact('staff'));
        } catch (\Exception $e) {
            Log::error('StaffController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Move all grouping logic to the service
            $this->staffService->updateStaffProfile($id, $request);

            return redirect()->route('staff.index')->with('success', 'Staff updated successfully.');
        } catch (\Exception $e) {
            Log::error('StaffController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Call the service to delete staff by id
            $deleted = $this->staffService->deleteStaffProfile($id);

            if (request()->ajax()) {
                if ($deleted) {
                    return response()->json(['success' => true, 'message' => 'Staff deleted successfully.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to delete staff.'], 422);
                }
            }

            return redirect()->route('staff.index')->with('success', 'Staff deleted successfully.');
        } catch (\Exception $e) {
            Log::error('StaffController@destroy error: ' . $e->getMessage(), ['exception' => $e]);
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
