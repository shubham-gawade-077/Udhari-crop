<?php

namespace App\Services\Contracts;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

interface CustomerServiceInterface
{
    public function createCustomer(array $data);
    public function getAllForDataTable($request);
    public function getCustomerById($id);
    public function updateCustomer($id,array $data);
    public function deleteCustomerProfile($id): bool;
     
}
