<?php

namespace App\Services;

use App\DTOs\CustomerDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Exceptions\Exception;
use App\Services\Contracts\InvoiceServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\InvoiceRepositoryInterface;

class InvoiceService implements InvoiceServiceInterface
{
    protected $repo;
    protected $userRepo;

    public function __construct(InvoiceRepositoryInterface $repo, UserRepositoryInterface $userRepo)
    {
        $this->repo = $repo;
        $this->userRepo = $userRepo;
    }

    public function createInvoice(array $data)
    {
        try {
            $this->repo->create($data);
            return true;
        } catch (\Exception $e) {
            Log::error('InvoiceService@createInvoice error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    /**
     * Get all users for DataTables server-side processing.
     *
     * @param Request $request
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation|\Illuminate\Support\Collection
     */
    public function getAllForDataTable($request)
    {
        $columns = [
            'id',
            'invoice_number',
            'customer_id',
            'client_id',
            'invoice_date',
            'total_amount',
            'received_amount',
            'balance_due',
            'payment_status',
            'remarks'
        ];
        if (auth()->user()->roleType === null || auth()->user()->roleType === 2) {
            $where = [];
        } else {
            $where = ['client_id' => auth()->user()->id];
        }

        $result = $this->repo->getDataTableResponse($request, $columns,$where );
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];
        $data = $data->values()->map(function ($item, $key) use ($start) {
            $item['DT_RowIndex'] = $start + $key + 1;

            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

            // Address info from userable relation
           $item['invoice_number'] = "<a href='" . route('Invoice.show', $id) . "' ><b>{$item->invoice_number}</b></a>" ?? '-';
            $item['customer_id'] = $item->customer_id ?? '-';
            $item['client_id'] = $item->client_id ?? '-';
            $item['invoice_date'] = $item->invoice_date ?? '-';
            $item['total_amount'] = $item->total_amount ?? '-';
            $item['received_amount'] = $item->received_amount ?? '-';
            $item['balance_due'] = $item->balance_due ?? '-';
            $item['payment_status'] = $item->payment_status ?? '-';
            $item['remarks'] = $item->remarks ?? '-';


            $viewBtn = $id ? '<a href="' . route('Invoice.edit', $id) . '" class="btn btn-sm btn-primary me-1" title="View">
                                <i class="fas fa-pencil-alt"></i>
                            </a>' : '';

            // $deleteBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-danger btn-delete me-1" title="Delete">
            //                         <i class="fa fa-trash"></i>
            //                     </button>' : '';
            $deleteBtn = $id ? '<button type="button" data-id="' . $id . '" class="btn btn-sm btn-danger btn-delete me-1" title="Delete">
                        <i class="fa fa-trash"></i>
                    </button>' : '';

            $item['action'] = $viewBtn . $deleteBtn;

            return $item;
        });
        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function getInvoiceById($id)
    {
        // dd($id);

        try {
            return $this->repo->findById($id);
        } catch (\Exception $e) {
            Log::error('InvoiceService@getInvoiceById error: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    public function updateInvoice($id, array $data)
    {
        try {
            $this->repo->update($id, $data);
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('InvoiceService@updateInvoice error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }


    public function deleteInvoiceProfile($id): bool
    {
        try {
            $this->repo->delete($id);
            return true;
        } catch (\Exception $e) {
            Log::error('InvoiceService@deleteInvoiceProfile error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }
// ✅ EXPORT Invoices
    public function export(): StreamedResponse
    {
        $fileName = 'invoices_' . date('Y_m_d_H_i_s') . '.csv';
        $invoices = $this->repo->all(); 

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header row
            fputcsv($file, [
                'ID', 'Invoice Number', 'Customer ID', 'Client ID',
                'Invoice Date', 'Total Amount', 'Received Amount',
                'Balance Due', 'Payment Status', 'Remarks'
            ]);

            // Data rows
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->id,
                    $invoice->invoice_number,
                    $invoice->customer_id,
                    $invoice->client_id,
                    $invoice->invoice_date,
                    $invoice->total_amount,
                    $invoice->received_amount,
                    $invoice->balance_due,
                    $invoice->payment_status,
                    $invoice->remarks,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ✅ IMPORT Invoices
//    public function import(Request $request): bool
// {
//     $request->validate([
//         'file' => 'required|mimes:csv,txt,xlsx,xls|max:2048',
//     ]);

//     try {
//         $path = $request->file('file')->getRealPath();
//         $data = array_map('str_getcsv', file($path));
//         $header = array_shift($data); // remove header row

//         foreach ($data as $row) {
//             // skip empty rows
//             if (empty(array_filter($row))) continue;

//             // handle short rows
//             if (count($row) < 9) {
//                 Log::warning('Skipping invalid row: less columns than expected', ['row' => $row]);
//                 continue;
//             }

//             // ✅ Map CSV columns
//             $invoiceNumber  = $row[0] ?? null;
//             $customerId     = $row[1] ?? null;
//             $clientId       = $row[2] ?? null;
//             $invoiceDate    = $row[3] ?? null;
//             $totalAmount    = $row[4] ?? 0;
//             $receivedAmount = $row[5] ?? 0;
//             $balanceDue     = $row[6] ?? 0;
//             $paymentStatus  = strtoupper(trim($row[7] ?? ''));
//             $remarks        = $row[8] ?? null;

//             // ✅ Normalize payment_status
//             switch ($paymentStatus) {
//                 case 'PAID':
//                 case 'DONE':
//                     $paymentStatus = 'DONE';
//                     break;

//                 case 'PENDING':
//                     $paymentStatus = 'PENDING';
//                     break;

//                 case 'PARTIAL':
//                     $paymentStatus = 'PARTIAL';
//                     break;

//                 case 'STATEMENT SENT':
//                     $paymentStatus = 'STATEMENT SENT';
//                     break;

//                 case 'NOT ANSWERED':
//                     $paymentStatus = 'NOT ANSWERED';
//                     break;

//                 default:
//                     $paymentStatus = 'PENDING';
//                     break;
//             }

//             // ✅ Save or Update Invoice
//             $this->repo->updateOrCreate(
//                 ['invoice_number' => $invoiceNumber],
//                 [
//                     'customer_id'     => $customerId,
//                     'client_id'       => $clientId,
//                     'invoice_date'    => $invoiceDate,
//                     'total_amount'    => $totalAmount,
//                     'received_amount' => $receivedAmount,
//                     'balance_due'     => $balanceDue,
//                     'payment_status'  => $paymentStatus,
//                     'remarks'         => $remarks,
//                 ]
//             );
//         }

//         return true;
//     } catch (\Exception $e) {
//         Log::error('Error importing Invoices: ' . $e->getMessage());
//         throw new \Exception('Failed to import Invoices.');
//     }
// }

// ✅ IMPORT invoice

 public function import(Request $request): bool
    {
    $request->validate([
        'file' => 'required|mimes:csv,txt|max:2048',
    ]);

    try {
        $path = $request->file('file')->getRealPath();
        $data = array_map('str_getcsv', file($path));

        if (empty($data) || count($data) < 2) {
            session()->flash('warning', 'No valid records found in CSV file.');
            return false;
        }

        // ✅ Extract headers
        // $header = array_map('trim', array_shift($data));
        
        // ✅ Extract and normalize headers
        $header = array_map(function ($h) {
            $h = strtolower(trim($h));
            $h = str_replace([' ', '-'], '_', $h);
            return $h;
        }, array_shift($data));

        $duplicates = [];
        $inserted = 0;

        foreach ($data as $row) {
            if (empty(array_filter($row))) continue; // skip blank lines
             // ✅ Header count validation
            if (count($header) !== count($row)) {
                Log::warning('CSV row skipped due to header mismatch', ['row' => $row]);
                continue;
            }
            $row = array_combine($header, $row);
            $row = array_map('trim', $row);
            $invoiceNumber = trim($row['invoice_number'] ?? '');

            if (!$invoiceNumber) continue;

            // ✅ Check duplicate by invoice number
            $exists = $this->repo->findByInvoiceNumber( $invoiceNumber);
            if ($exists) {
                $duplicates[] = $invoiceNumber;
                continue;
            }
        // ✅ Map CSV columns
            $paymentStatus  = strtoupper(trim($row['payment_status'] ?? ''));

            // ✅ Normalize payment_status
            switch ($paymentStatus) {
                case 'PAID':
                case 'DONE':
                    $paymentStatus = 'DONE';
                    break;

                case 'PENDING':
                    $paymentStatus = 'PENDING';
                    break;

                case 'PARTIAL':
                    $paymentStatus = 'PARTIAL';
                    break;

                case 'STATEMENT SENT':
                    $paymentStatus = 'STATEMENT SENT';
                    break;

                case 'NOT ANSWERED':
                    $paymentStatus = 'NOT ANSWERED';
                    break;

                default:
                    $paymentStatus = 'PENDING';
                    break;
            }

            // ✅ Insert new invoice
            $row = array_map('trim', $row);
            $this->repo->create([
                 'invoice_number' => $invoiceNumber,
                'customer_id'     => $row['customer_id'] ?? null,
                'client_id'       => $row['client_id'] ?? null,
                'invoice_date'    => $row['invoice_date'] ?? null,
                'total_amount'    => $row['total_amount'] ?? 0,
                'received_amount' => $row['received_amount'] ?? 0,
                'balance_due'     => $row['balance_due'] ?? 0,
                'payment_status'  => $paymentStatus,
                'remarks'         => $row['remarks'] ?? null,
                 
            ]);

            $inserted++;
        }

        // ✅ Flash messages
        if ($inserted > 0) {
            session()->flash('success', "{$inserted} invoice imported successfully!");
        }

        if (!empty($duplicates)) {
            $invoiceNumber = implode(', ', array_unique($duplicates));
            session()->flash('warning', "Skipped duplicates for invoice numbers: {$invoiceNumber}");
        }

        if ($inserted === 0 && empty($duplicates)) {
            session()->flash('warning', 'No valid records found in the CSV file.');
        }
        
//         if (count($header) !== count($row)) {
//     Log::warning('CSV row skipped due to header mismatch', ['row' => $row]);
//     continue;
// }

        Log::info("invoice import completed. Inserted: {$inserted}, Duplicates: " . count($duplicates));
        return true;

    } catch (\Exception $e) {
        Log::error('Error importing SubCustomers: ' . $e->getMessage());
        throw new \Exception('Failed to import invoice.');
    }
}


}
