<?php

namespace App\Services;

use App\DTOs\CustomerDTO;
use App\Services\Contracts\CustomerServiceInterface;
use App\Repositories\Eloquent\CustomerRepository;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomerService implements CustomerServiceInterface
{
    protected $repo;
    protected $userRepo;

    public function __construct(CustomerRepository $repo, UserRepositoryInterface $userRepo)
    {
        $this->repo = $repo;
        $this->userRepo = $userRepo;
    }

    public function createCustomer(array $data)
    {
        $userData = $this->prepareUserData($data);
        DB::beginTransaction();
        try {
            $dto = CustomerDTO::fromArray($data);
            $profile = $this->repo->create($dto->toArray());
            $userData['userable_id'] = $profile->id;
            $userData['userable_type'] = \App\Models\Customer::class;
            $userData['roleType'] = 3;
            $this->userRepo->create($userData);
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('CustomerService@createCustomer error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

     /**
     * Prepare user data for repository.
     */
    private function prepareUserData(array $data): array
    {
        return [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ];
    }



    /**
     * Prepare user data for repository.
     */
    private function prepareUserUpdateData(array $data): array
    {
        return [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'username' => $data['username'],
            'email' => $data['email'],
        ];
    }

    /**
     * Get all users for DataTables server-side processing.
     *
     * @param Request $request
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation|\Illuminate\Support\Collection
     */
    public function getAllForDataTable($request)
    {
        $columns = [
            'id', 'name', 'username', 'phone', 'email',
            // Address info
            'house_no', 'street', 'area', 'city', 'pincode', 'state', 'country',
            // Other info if needed
        ];
        $where = ['roleType' => 3];
        $result = $this->userRepo->getDataTableResponse($request, $columns, $where, ['userable']);
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];
        $data = $data->values()->map(function ($item, $key) use ($start) {
            $item['DT_RowIndex'] = $start + $key + 1;

            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

            // Address info from userable relation
            $item['name'] = "<a href='" . route('customer.show', $id) . "' ><b>{$item->name}</b></a>" ?? '-';
            $item['house_no'] = $item->userable->house_no ?? '-';
            $item['street'] = $item->userable->street ?? '-';
            $item['area'] = $item->userable->area ?? '-';
            $item['city'] = $item->userable->city ?? '-';
            $item['pincode'] = $item->userable->pincode ?? '-';
            $item['state'] = $item->userable->state ?? '-';
            $item['country'] = $item->userable->country ?? '-';

            $viewBtn = $id ? '<a href="' . route('customer.edit', $id) . '" class="btn btn-sm btn-primary me-1" title="View">
                                <i class="fas fa-pencil-alt"></i>
                            </a>' : '';

            $deleteBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-danger btn-delete" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>' : '';
            $item['action'] = $viewBtn . $deleteBtn;

            return $item;
        });
        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function getCustomerById($id)
    {
        try {
            return $this->userRepo->findById($id, ['userable']);
        } catch (\Exception $e) {
            Log::error('CustomerService@getCustomerById error: ' . $e->getMessage(), ['exception' => $e]);
            return null;
        }
    }

    public function updateCustomer($id, array $data)
    {
        $userData = $this->prepareUserUpdateData($data);
        DB::beginTransaction();
        try {
            $userData = $this->userRepo->update($id, $userData);
            // Update customer profile using DTO
            $dto = CustomerDTO::fromArray($data);
            $this->repo->update($userData->userable_id, $dto->toArray());
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('CustomerService@updateCustomer error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }


    public function deleteCustomerProfile($id): bool
    {
        DB::beginTransaction();
        try {
            $user = $this->userRepo->findById($id, ['userable']);
            if (!$user) {
                DB::rollBack();
                return false;
            }
            $profileId = $user->userable_id;

            // Delete related experiences, educations, documents
            $this->repo->deleteWithWhere(['id' => $profileId]);
            // Delete user
            $this->userRepo->delete($id);

            

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('CustomerService@deleteCustomerProfile error: ' . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }
    
}
