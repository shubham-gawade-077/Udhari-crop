<?php

namespace App\Services\Contracts;

interface FollowUpServiceInterface
{
    public function getAllForDataTable($request);
    public function updateFollowUp($id,  $data);
    public function getHistoryFollowUp($id);
    public function storeHistoryFollowUp($data);
    public function updateCreateFollowUp($data);
    public function getAllFilterData();
}
