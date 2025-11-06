<?php

namespace App\Http\Controllers\Industry;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\IndustryService;
use Illuminate\Support\Facades\Log;

class IndustryController extends Controller
{
    protected $industryService;

    public function __construct(IndustryService $industryService)
    {
        $this->industryService = $industryService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $industries = $this->industryService->getAll();
            return view('Industry.index', compact('industries'));
        } catch (\Exception $e) {
            Log::error('IndustryController@index error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function datatable(Request $request)
    {
        return $this->industryService->getAllForDataTable($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'industry_id' => 'nullable|integer',
                'type' => 'nullable|string|max:255',
                'name' => 'required|string|max:255',
            ]);
            $result = $this->industryService->create($validated);

            if ($request->ajax()) {
                if ($result) {
                    return response()->json(['success' => true, 'message' => 'Industry created successfully.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to create industry.']);
                }
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('IndustryController@store validation error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors($e->validator->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('IndustryController@store error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $industry = $this->industryService->findById($id);
            return view('Industry.show', compact('industry'));
        } catch (\Exception $e) {
            Log::error('IndustryController@show error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            return  $this->industryService->findById($id);
        } catch (\Exception $e) {
            Log::error('IndustryController@edit error: ' . $e->getMessage(), ['exception' => $e]);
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
                'type' => 'nullable|string|max:255',
                'name' => 'required|string|max:255',
            ]);
            $result = $this->industryService->update($id, $validated);
            if ($request->ajax()) {
                if ($result) {
                    return response()->json(['success' => true, 'message' => 'Industry updated successfully.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to update industry.']);
                }
            }
        } catch (\Exception $e) {
            Log::error('IndustryController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $deleted = $this->industryService->delete($id);

            if (request()->ajax()) {
                if ($deleted) {
                    return response()->json(['success' => true, 'message' => 'Industry deleted successfully.']);
                } else {
                    return response()->json(['success' => false, 'message' => 'Failed to delete industry.'], 422);
                }
            }

            return redirect()->route('industry.index')->with('success', 'Industry deleted successfully.');
        } catch (\Exception $e) {
            Log::error('IndustryController@destroy error: ' . $e->getMessage(), ['exception' => $e]);
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function subindustry($industryId)
    {
        try {
            $subindustries = $this->industryService->getSubindustries($industryId);
            return response()->json(['success' => true, 'data' => $subindustries]);
        } catch (\Exception $e) {
            Log::error('IndustryController@subindustry error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }   
    }
}
