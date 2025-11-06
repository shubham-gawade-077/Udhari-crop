<?php

namespace App\Services\Contracts;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
interface InvoiceServiceInterface
{
    public function createInvoice(array $data);
    public function getAllForDataTable($request);
    public function getInvoiceById($id);
    public function updateInvoice($id,array $data);
    public function deleteInvoiceProfile($id): bool;
       public function export(): StreamedResponse;
    public function import(Request $request): bool;
}
