<?php
namespace App\Repositories\Eloquent;

use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryInterface;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }
      public function findByInvoiceNumber($invoiceNumber)
{
    return $this->model->where('invoice_number', $invoiceNumber)->first();
}
}
