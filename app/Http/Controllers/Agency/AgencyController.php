<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Services\Contracts\AgencyServiceInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AgencyController extends Controller
{
    protected $agencyService;
    protected $userRepository;

    public function __construct(AgencyServiceInterface $agencyService, UserRepositoryInterface $userRepository)
    {
        $this->agencyService = $agencyService;
        $this->userRepository = $userRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $users = $this->userRepository->where(['roleType' => 3])->get();
            return view('Agency.index', compact('users'));
        } catch (\Exception $e) {
            Log::error('AgencyController@index error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function datatable(Request $request)
    {
        return $this->agencyService->getAllForDataTable($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'client_id' => 'nullable',
            ]);
            $result = $this->agencyService->create($validated);

            if ($request->ajax()) {
                if ($result) {
                    return response()->json(['success' => true, 'message' => 'Agency created successfully.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to create agency.']);
                }
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('AgencyController@store validation error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors($e->validator->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('AgencyController@store error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $agency = $this->agencyService->findById($id);
            return view('Agency.show', compact('agency'));
        } catch (\Exception $e) {
            Log::error('AgencyController@show error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            return  $this->agencyService->findById($id);
        } catch (\Exception $e) {
            Log::error('AgencyController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'client_id' => 'nullable',
                'name' => 'required|string|max:255',
            ]);
            $result = $this->agencyService->update($id, $validated);
            if ($request->ajax()) {
                if ($result) {
                    return response()->json(['success' => true, 'message' => 'Agency updated successfully.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to update agency.']);
                }
            }
        } catch (\Exception $e) {
            Log::error('AgencyController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $deleted = $this->agencyService->delete($id);

            if (request()->ajax()) {
                if ($deleted) {
                    return response()->json(['success' => true, 'message' => 'Agency deleted successfully.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to delete agency.'], 422);
                }
            }

            return redirect()->route('agency.index')->with('success', 'Agency deleted successfully.');
        } catch (\Exception $e) {
            Log::error('AgencyController@destroy error: ' . $e->getMessage(), ['exception' => $e]);
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getAgenciesByCustomer($customerId)
    {
        try {
            $agencies = $this->agencyService->getAgenciesByCustomer($customerId);
            return response()->json(['success' => true, 'data' => $agencies]);
        } catch (\Exception $e) {
            Log::error('AgencyController@getAgenciesByCustomer error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
