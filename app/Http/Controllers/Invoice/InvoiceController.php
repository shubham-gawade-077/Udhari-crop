<?php

namespace App\Http\Controllers\Invoice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\Contracts\InvoiceServiceInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\SubCustomerRepositoryInterface;
use App\Services\Contracts\AgencyServiceInterface;
use App\Http\Requests\Invoice\InvoiceRequest;
class InvoiceController extends Controller
{
     protected $service;
    protected $agencyService;
    protected $userRepository;
    protected $SubCustomerRepository;

    public function __construct(InvoiceServiceInterface $service, AgencyServiceInterface $agencyService, UserRepositoryInterface $userRepository,SubCustomerRepositoryInterface $SubCustomerRepository)
    {
        $this->service = $service;
        $this->agencyService = $agencyService;
        $this->userRepository = $userRepository;
        $this->SubCustomerRepository = $SubCustomerRepository;
    }
  public function index()
    {
        return view('invoice.index');
    }

    public function datatable(Request $request)
    {
        return $this->service->getAllForDataTable($request);
    }
    public function create()
    {
    //    dd("hello");
        $users = $this->userRepository->where(['roleType' => 2])->get();
        $customers = $this->SubCustomerRepository->all();
        return view('invoice.createInvoice', compact('users','customers'));
    }

    public function store(InvoiceRequest $request)
    {
        try {
            $validated = $request->validated();
            // dd($validated);
            $result = $this->service->createInvoice($validated);
            // dd($result);
            if ($result) {
                return redirect()
                    ->route('Invoice.index')
                    ->with('success', 'invoice created successfully.');
            } else {
                return back()
                    ->withErrors(['error' => 'Failed to create invoice.'])
                    ->withInput();
            }

        } catch (\Exception $e) {
            dd($e);
            Log::error('InvoiceController@storeInvoice error: ' . $e->getMessage(), ['exception' => $e]);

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
            $invoice = $this->service->getInvoiceById($id);
             $customers = $this->SubCustomerRepository->all();
            $users = $this->userRepository->where(['roleType' => 3])->get();
            return view('invoice.edit', compact('invoice', 'users','customers'));
        } catch (\Exception $e) {
            Log::error('InvoiceController@edit error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $result = $this->service->updateInvoice($id, $request->all());
            if ($result) {
                return redirect()
                    ->route('Invoice.index')
                    ->with('success', 'invoice updated successfully.');
            } else {
                return back()
                    ->withErrors(['error' => 'Failed to update invoice.'])
                    ->withInput();
            }
        } catch (\Exception $e) {
            Log::error('InvoiceController@update error: ' . $e->getMessage(), ['exception' => $e]);
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->service->deleteInvoiceProfile($id);
            if ($deleted) {
                return response()->json(['success' => true, 'message' => 'invoice deleted successfully.']);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to delete invoice.'], 422);
            }
            return redirect()->route('Invoice.index')->with('success', 'invoice deleted successfully.');
        } catch (\Exception $e) {
            Log::error('InvoiceController@destroy error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // dd("hello");
        try {
            $invoice = $this->service->getInvoiceById($id);
            return view('invoice.show', compact('invoice'));
        } catch (\Exception $e) {
            Log::error('InvoiceController@show error: ' . $e->getMessage(), ['exception' => $e]);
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
    //     return redirect()->back()->with('success', 'invoice imported successfully!');
    // }
    public function import(Request $request)
{
    try {
        $this->service->import($request);
        return redirect()->back();
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to import invoice.');
    }
}
}
