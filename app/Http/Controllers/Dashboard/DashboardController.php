<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\DashboardService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Show the dashboard view with initial data.
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $data = $this->dashboardService->getDashboardData($filter);

        return view('Dashboard.index', compact('data', 'filter'));
    }

    /**
     * Return dashboard data dynamically (for AJAX).
     */
    public function getDashboardData(Request $request)
{
    $filter = $request->query('filter', 'all');
    $data = $this->dashboardService->getDashboardData($filter);
    return response()->json($data);
}

}
