<?php
namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Http\Request;
interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function create(array $data): User;
}
