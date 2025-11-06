<?php

namespace App\Services\Contracts;

interface LeadServiceInterface
{
    public function getAllForDataTable($request);
    public function createLead(array $data);
    public function getLeadById($id);
    public function updateLead($id,  $data);
    public function deleteLead($id): bool;
    public function globalSearch($query);
}
