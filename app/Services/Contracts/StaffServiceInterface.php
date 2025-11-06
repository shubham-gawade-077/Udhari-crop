<?php

namespace App\Services\Contracts;

use Illuminate\Http\Request;

interface StaffServiceInterface
{
    public function createStaffProfile(array $data, Request $request): bool;
    public function getAllForDataTable($request);
    public function getStaffProfileById($id);
    public function updateStaffProfile($id, Request $request): bool;
    public function deleteStaffProfile($id): bool;
}
