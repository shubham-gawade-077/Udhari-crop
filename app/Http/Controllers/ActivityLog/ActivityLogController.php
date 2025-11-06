<?php

namespace App\Http\Controllers\ActivityLog;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Contracts\ActivityLogServiceInterface;

class ActivityLogController extends Controller
{
   protected $service;

    public function __construct(ActivityLogServiceInterface $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('Activity.index');
    }
    public function datatable(Request $request)
    {
        return $this->service->getAllForDataTable($request);
    }
   
}
