<?php

namespace App\Services\Contracts;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

interface SubCustomerServiceInterface
{
    public function createSubCustomer(array $data);
    public function getAllForDataTable($request);
    public function getSubCustomerById($id);
    public function updateSubCustomer($id,array $data);
    public function deleteSubCustomerProfile($id): bool;
       public function export(): StreamedResponse;
    public function import(Request $request): bool;
}
