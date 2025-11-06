<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Lead;
use App\Models\User;
use App\Models\Customer;
use App\Models\Industry;
use App\Models\Subcustomer;
use App\Models\StaffProfile;
use App\Repositories\Contracts\DashboardRepositoryInterface;

class DashboardRepository implements DashboardRepositoryInterface
{
   public function getDashboardCounts(string $filter = 'all')
{
    $date = Carbon::today();

    $applyFilter = function ($model) use ($filter, $date) {
        if ($filter === 'today') {
            return $model->whereDate('created_at', $date);
        }
        return $model;
    };

    return [
        'customers' => $applyFilter(Subcustomer::query())->count(),
        'clients' => $applyFilter(Customer::query())->count(),
        'leads' => $applyFilter(Lead::query())->count(),
        'industries' => $applyFilter(Industry::query())->count(),
        'staff' => $applyFilter(StaffProfile::query())->count(),
    ];
}

}
