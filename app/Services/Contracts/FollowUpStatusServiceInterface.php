<?php

namespace App\Services\Contracts;

interface FollowUpStatusServiceInterface
{
    public function getAllForDataTable($request);
    public function createFollowUpStatus(array $data);
    public function getFollowUpStatusById($id);
    public function updateFollowUpStatus($id,  $data);
    public function deleteFollowUpStatus($id): bool;
}
