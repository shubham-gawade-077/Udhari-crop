<?php
namespace App\Services\Contracts;
use Illuminate\Http\Request;

interface ActivityLogServiceInterface
{
    public function log($model, string $action,string $info = null);
    public function getAllForDataTable($request);

}
