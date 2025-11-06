<?php
namespace App\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Services\Contracts\ActivityLogServiceInterface;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;

class ActivityLogService implements ActivityLogServiceInterface
{
    protected $repo;

    public function __construct(ActivityLogRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function log($model, string $action,string $info = null)
    {
       
        try {
             $data = [
            'model_name' => get_class($model),
            'model_id'   => $model->id,
            'action'     => $action,
            'information' => $info,
             'user_name' => Auth::check() ? Auth::user()->name : 'Guest',
                'ip_address' => request()->ip(),  
        ];
        // Log::info($data);
            $this->repo->create($data);
            return true;
        } catch (\Exception $e) {
            Log::error('ActivityLogService@log error: ' . $e->getMessage(), ['exception' => $e]);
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
                'model_name',
                'model_id',
                'action',
                'information',
                'user_name',
                'ip_address',
        ];
       

        $result = $this->repo->getDataTableResponse($request, $columns );
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];
        $data = $data->values()->map(function ($item, $key) use ($start) {
            $item['DT_RowIndex'] = $start + $key + 1;

            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

            // Address info from userable relation
           $item['model_name'] =$item->model_name ?? '-';
            $item['model_id'] = $item->model_id ?? '-';
            $item['action'] = $item->action ?? '-';
            $item['information'] = $item->information ?? '-';
            $item['user_name'] = $item->user_name ?? '-';
            $item['ip_address'] = $item->ip_address ?? '-';
            return $item;
        });
        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }
}