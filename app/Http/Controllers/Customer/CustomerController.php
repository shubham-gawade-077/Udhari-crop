<?php

/**
 * CustomerController handles all customer CRUD operations.
 */

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Contracts\CustomerServiceInterface;
use App\Http\Requests\CustomerRequest;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    protected $service;

    public function __construct(CustomerServiceInterface $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        // $customers = $this->service->getAll();
        return view('Customer.index');
    }

    public function datatable(Request $request)
    {
        return $this->service->getAllForDataTable($request);
    }

    public function create()
    {
        return view('Customer.create');
    }

    public function store(CustomerRequest $request)
    {
        try {
            $validated = $request->validated();
            $result = $this->service->createCustomer($validated);

            if ($result) {
                return redirect()
                    ->route('customer.index')
                    ->with('success', 'Customer created successfully.');
            } else {
                return back()
                    ->withErrors(['error' => 'Failed to create Customer.'])
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('CustomerController@store error: ' . $e->getMessage(), ['exception' => $e]);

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
            $customer = $this->service->getCustomerById($id);
            return view('Customer.edit', compact('customer'));
        } catch (\Exception $e) {
            Log::error('CustomerController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $result = $this->service->updateCustomer($id, $request->all());
            if ($result) {
                return redirect()
                    ->route('customer.index')
                    ->with('success', 'Customer updated successfully.');
            } else {
                return back()
                    ->withErrors(['error' => 'Failed to update Customer.'])
                    ->withInput();
            }
        } catch (\Exception $e) {
            Log::error('CustomerController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->service->deleteCustomerProfile($id);
            if ($deleted) {
                return response()->json(['success' => true, 'message' => 'Customer deleted successfully.']);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to delete staff.'], 422);
            }
            return redirect()->route('customer.index')->with('success', 'Customer deleted successfully.');
        } catch (\Exception $e) {
            Log::error('CustomerController@destroy error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $customer = $this->service->getCustomerById($id);
            return view('Customer.show', compact('customer'));
        } catch (\Exception $e) {
            Log::error('CustomerController@show error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
