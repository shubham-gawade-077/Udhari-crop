<?php

namespace App\Services;

use App\Repositories\Contracts\DashboardRepositoryInterface;

class DashboardService
{
    protected DashboardRepositoryInterface $dashboardRepo;

    public function __construct(DashboardRepositoryInterface $dashboardRepo)
    {
        $this->dashboardRepo = $dashboardRepo;
    }

    /**
     * Get dashboard data with optional filter.
     * 
     * @param string $filter  (today | all)
     * @return array
     */
   

    public function getDashboardData(string $filter = 'all')
    {
        return $this->dashboardRepo->getDashboardCounts($filter);
    }
}
