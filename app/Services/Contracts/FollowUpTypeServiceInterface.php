<?php

namespace App\Services\Contracts;

interface FollowUpTypeServiceInterface
{
    public function getAllForDataTable($request);
    public function createFollowUpType(array $data);
    public function getFollowUpTypeById($id);
    public function updateFollowUpType($id,  $data);
    public function deleteFollowUpType($id): bool;
}
