<?php

namespace App\Services\Contracts;

use Illuminate\Http\Request;

interface AgencyServiceInterface
{
    public function create(array $data);
    public function getAllForDataTable($request);
    public function getAll();
    public function findById($id);
    public function update($id, array $data);
    public function delete($id);
    public function getAgenciesByCustomer($customerId);
}
