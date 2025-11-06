<?php

/**
 * SubSubCustomerController handles all Subcustomer CRUD operations.
 */

namespace App\Http\Controllers\SubCustomer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Contracts\SubCustomerServiceInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AgencyServiceInterface;
use App\Http\Requests\SubCustomer\SubCustomerRequest;
use Illuminate\Support\Facades\Log;

class SubCustomerController extends Controller
{
    protected $service;
    protected $agencyService;
    protected $userRepository;

    public function __construct(SubCustomerServiceInterface $service, AgencyServiceInterface $agencyService, UserRepositoryInterface $userRepository)
    {
        $this->service = $service;
        $this->agencyService = $agencyService;
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        return view('SubCustomer.index');
    }

    public function datatable(Request $request)
    {
        return $this->service->getAllForDataTable($request);
    }

    public function create()
    {
        $users = $this->userRepository->where(['roleType' => 3])->get();
        return view('SubCustomer.create', compact('users'));
    }

    public function store(SubCustomerRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->service->createSubCustomer($validated);

            if ($result) {
                return redirect()
                    ->route('subcustomer.index')
                    ->with('success', 'SubCustomer created successfully.');
            } else {
                return back()
                    ->withErrors(['error' => 'Failed to create SubCustomer.'])
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('SubSubCustomerController@store error: ' . $e->getMessage(), ['exception' => $e]);

            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $customer = $this->service->getSubCustomerById($id);
            $users = $this->userRepository->where(['roleType' => 3])->get();
            return view('SubCustomer.edit', compact('customer', 'users'));
        } catch (\Exception $e) {
            Log::error('SubSubCustomerController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $result = $this->service->updateSubCustomer($id, $request->all());
            if ($result) {
                return redirect()
                    ->route('subcustomer.index')
                    ->with('success', 'Customer updated successfully.');
            } else {
                return back()
                    ->withErrors(['error' => 'Failed to update SubCustomer.'])
                    ->withInput();
            }
        } catch (\Exception $e) {
            Log::error('SubSubCustomerController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->service->deleteSubCustomerProfile($id);
            if ($deleted) {
                return response()->json(['success' => true, 'message' => 'SubCustomer deleted successfully.']);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to delete staff.'], 422);
            }
            return redirect()->route('subcustomer.index')->with('success', 'SubCustomer deleted successfully.');
        } catch (\Exception $e) {
            Log::error('SubSubCustomerController@destroy error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $customer = $this->service->getSubCustomerById($id);
            return view('subcustomer.show', compact('customer'));
        } catch (\Exception $e) {
            Log::error('SubSubCustomerController@show error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
        public function export()
    {
        return $this->service->export();

    }

    // public function import(Request $request)
    // {
    //     $this->service->import($request);
    //     return redirect()->back()->with('success', 'SubCustomers imported successfully!');
    // }

public function import(Request $request)
{
    try {
        $this->service->import($request);
        return redirect()->back();
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to import SubCustomers.');
    }
}

}
