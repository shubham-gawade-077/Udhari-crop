<?php

namespace App\Services\Contracts;

interface LeadSourceServiceInterface
{
    public function getAllForDataTable($request);
    public function createLeadSource(array $data);
    public function getLeadSourceById($id);
    public function updateLeadSource($id,  $data);
    public function deleteLeadSource($id): bool;
}
