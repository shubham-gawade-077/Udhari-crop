<?php

namespace App\Services;

use App\DTOs\CustomerDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\SubCustomerServiceInterface;
use App\Repositories\Contracts\SubCustomerRepositoryInterface;

class SubCustomerService implements SubCustomerServiceInterface
{
    protected $repo;
    protected $userRepo;

    public function __construct(SubCustomerRepositoryInterface $repo, UserRepositoryInterface $userRepo)
    {
        $this->repo = $repo;
        $this->userRepo = $userRepo;
    }

    public function createSubCustomer(array $data)
    {
        try {
            $this->repo->create($data);
            return true;
        } catch (\Exception $e) {
            Log::error('SubCustomerService@createCustomer error: ' . $e->getMessage(), ['exception' => $e]);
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
            'id', 'name', 'email', 'mobile',
        'category',
        'agency_id',
        'contact_numbers',
        'contact_persons',
        'house_no',
        'street',
        'area',
        'city',
        'pincode',
        'state',
        'country',
        'gst_number',
        'pan_number',
        'client_id',
        ];
        if(auth()->user()->roleType === null || auth()->user()->roleType === 2)
        {
            $where=[];
        }else
        {
            $where=['client_id'=>auth()->user()->id];
        }
        
        $result = $this->repo->getDataTableResponse($request, $columns, $where);
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];
        $data = $data->values()->map(function ($item, $key) use ($start) {
            $item['DT_RowIndex'] = $start + $key + 1;

            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

            // Address info from userable relation
            $item['name'] = "<a href='" . route('subcustomer.show', $id) . "' ><b>{$item->name}</b></a>" ?? '-';
            $item['house_no'] = $item->house_no ?? '-';
            $item['street'] = $item->street ?? '-';
            $item['area'] = $item->area ?? '-';
            $item['city'] = $item->city ?? '-';
            $item['pincode'] = $item->pincode ?? '-';
            $item['state'] = $item->state ?? '-';
            $item['country'] = $item->country ?? '-';

            $viewBtn = $id ? '<a href="' . route('subcustomer.edit', $id) . '" class="btn btn-sm btn-primary me-1" title="View">
                                <i class="fas fa-pencil-alt"></i>
                            </a>' : '';

            $deleteBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-danger btn-delete me-1" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>' : '';
          $invoiceBtn= $id ? '<a href="' . route('Invoice.index') . '" class="btn btn-sm btn-warning" title="View">
                               <i class="fa-solid fa-dollar-sign"></i>
                            </a>' : '';
            $item['action'] = $viewBtn . $deleteBtn . $invoiceBtn;

            return $item;
        });
        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function getSubCustomerById($id)
    {
        try {
            return $this->repo->findById((int)$id);
        } catch (\Exception $e) {
            Log::error('SubCustomerService@getCustomerById error: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    public function updateSubCustomer($id, array $data)
    {
        try {
            $this->repo->update($id,$data);
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SubCustomerService@updateCustomer error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }


    public function deleteSubCustomerProfile($id): bool
    {
        try {
            $this->repo->delete($id);
            return true;
        } catch (\Exception $e) {
            Log::error('SubCustomerService@deleteCustomerProfile error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    public function export(): StreamedResponse
    {
        $fileName = 'subcustomers_' . date('Y_m_d_H_i_s') . '.csv';

        // ✅ Get data from service
        $subcustomers = $this->repo->all();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ];

        // ✅ Stream the CSV download
        $callback = function () use ($subcustomers) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header row
            fputcsv($file, [
                'ID', 'Name', 'Mobile', 'Email', 'Category', 'Agency ID',
                'Contact Numbers', 'Contact Persons', 'House No', 'Street',
                'Area', 'City', 'Pincode', 'State', 'Country',
                'GST Number', 'PAN Number', 'Client ID'
            ]);

            // Data rows
            foreach ($subcustomers as $sc) {
                fputcsv($file, [
                    $sc->id,
                    $sc->name,
                    $sc->mobile,
                    $sc->email,
                    $sc->category,
                    $sc->agency_id,
                    $sc->contact_numbers,
                    $sc->contact_persons,
                    $sc->house_no,
                    $sc->street,
                    $sc->area,
                    $sc->city,
                    $sc->pincode,
                    $sc->state,
                    $sc->country,
                    $sc->gst_number,
                    $sc->pan_number,
                    $sc->client_id
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    
    // ✅ IMPORT SubCustomers
//     public function import(Request $request): bool
//     {
//         $request->validate([
//             'file' => 'required|mimes:csv,txt,xlsx,xls,json,xml|max:2048',

//         ]);

//         try {
//             $path = $request->file('file')->getRealPath();
//             $data = array_map('str_getcsv', file($path));

//             $header = array_shift($data); 

//            foreach ($data as $row) {
//     // skip empty rows
//     if (empty(array_filter($row))) continue;

//     // handle short rows
//     if (count($row) < 17) {
//         Log::warning('Skipping invalid row: less columns than expected', ['row' => $row]);
//         continue;
//     }

//     $this->repo->updateOrCreate(
//         ['mobile' => $row[1] ?? null], 
//         [
//             'name'            => $row[0] ?? null,
//             'mobile'          => $row[1] ?? null,
//             'email'           => $row[2] ?? null,
//             'category'        => $row[3] ?? null,
//             'agency_id'       => $row[4] ?? null,
//             'contact_numbers' => $row[5] ?? null,
//             'contact_persons' => $row[6] ?? null,
//             'house_no'        => $row[7] ?? null,
//             'street'          => $row[8] ?? null,
//             'area'            => $row[9] ?? null,
//             'city'            => $row[10] ?? null,
//             'pincode'         => $row[11] ?? null,
//             'state'           => $row[12] ?? null,
//             'country'         => $row[13] ?? null,
//             'gst_number'      => $row[14] ?? null,
//             'pan_number'      => $row[15] ?? null,
//             'client_id'       => $row[16] ?? null,
//         ]
//     );
// }


//             return true;
//         }
//         catch (\Exception $e) {
//     Log::error('Error importing SubCustomers: ' . $e->getMessage());
//     throw new \Exception('Failed to import SubCustomers.');
// }

//     }


// ✅ IMPORT SubCustomers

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
            $mobile = trim($row['mobile'] ?? '');

            if (!$mobile) continue;

            // ✅ Check duplicate by mobile number
            $exists = $this->repo->findByMobile( $mobile);
            if ($exists) {
                $duplicates[] = $mobile;
                continue;
            }

            // ✅ Insert new SubCustomer
            $row = array_map('trim', $row);
            $this->repo->create([
                'name'            => $row['name'] ?? null,
                'mobile'          => $row['mobile'] ?? null,
                'email'           => $row['email'] ?? null,
                'category'        => $row['category'] ?? null,
                'agency_id'       => $row['agency_id'] ?? null,
                // 'contact_numbers' => $row['contact_numbers'] ?? null,
                // 'contact_persons' => $row['contact_persons'] ?? null,
                'contact_numbers' => json_encode(explode(',', $row['contact_numbers'] ?? null)),
                'contact_persons' => json_encode(explode(',', $row['contact_persons'] ?? null)),
                'house_no'        => $row['house_no'] ?? null,
                'street'          => $row['street'] ?? null,
                'area'            => $row['area'] ?? null,
                'city'            => $row['city'] ?? null,
                'pincode'         => $row['pincode'] ?? null,
                'state'           => $row['state'] ?? null,
                'country'         => $row['country'] ?? null,
                'gst_number'      => $row['gst_number'] ?? null,
                'pan_number'      => $row['pan_number'] ?? null,
                'client_id'       => $row['client_id'] ?? null,
            ]);

            $inserted++;
        }

        // ✅ Flash messages
        if ($inserted > 0) {
            session()->flash('success', "{$inserted} SubCustomers imported successfully!");
        }

        if (!empty($duplicates)) {
            $mobiles = implode(', ', array_unique($duplicates));
            session()->flash('warning', "Skipped duplicates for mobile numbers: {$mobiles}");
        }

        if ($inserted === 0 && empty($duplicates)) {
            session()->flash('warning', 'No valid records found in the CSV file.');
        }
        
//         if (count($header) !== count($row)) {
//     Log::warning('CSV row skipped due to header mismatch', ['row' => $row]);
//     continue;
// }

        Log::info("SubCustomer import completed. Inserted: {$inserted}, Duplicates: " . count($duplicates));
        return true;

    } catch (\Exception $e) {
        Log::error('Error importing SubCustomers: ' . $e->getMessage());
        throw new \Exception('Failed to import SubCustomers.');
    }
}




}
