<?php
namespace App\Repositories\Eloquent;

use App\Models\StaffProfile;
use App\Models\User;
use App\Repositories\Contracts\StaffProfileRepositoryInterface;
use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Support\Facades\DB;

class StaffProfileRepository extends BaseRepository implements StaffProfileRepositoryInterface
{
    public function __construct(StaffProfile $model)
    {
        parent::__construct($model);
    }

    public function createWithUser(array $data)
    {
        return DB::transaction(function () use ($data) {
            $profile = $this->create($data['profile']);
            $userData = $data['user'];
            $userData['userable_id'] = $profile->id;
            $userData['userable_type'] = StaffProfile::class;
            $user = User::create($userData);
            if (!empty($data['experiences'])) {
                foreach ($data['experiences'] as $exp) {
                    $profile->experiences()->create($exp);
                }
            }
            if (!empty($data['educations'])) {
                foreach ($data['educations'] as $edu) {
                    $profile->educations()->create($edu);
                }
            }
            if (!empty($data['documents'])) {
                foreach ($data['documents'] as $doc) {
                    $profile->documents()->create($doc);
                }
            }
            return $profile->load(['user', 'experiences', 'educations', 'documents']);
        });
    }

    public function findById(int $id, $relations = [])
    {
        $relations = !empty($relations) ? $relations : ['user', 'experiences', 'educations', 'documents'];
        return $this->model::with($relations)->findOrFail($id);
    }

    public function updateProfile(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $profile = $this->findById($id);
            $profile->update($data['profile']);
            if (isset($data['user'])) {
                $profile->user->update($data['user']);
            }
            if (isset($data['experiences'])) {
                $profile->experiences()->delete();
                foreach ($data['experiences'] as $exp) {
                    $profile->experiences()->create($exp);
                }
            }
            if (isset($data['educations'])) {
                $profile->educations()->delete();
                foreach ($data['educations'] as $edu) {
                    $profile->educations()->create($edu);
                }
            }
            if (isset($data['documents'])) {
                $profile->documents()->delete();
                foreach ($data['documents'] as $doc) {
                    $profile->documents()->create($doc);
                }
            }
            return $profile->load(['user', 'experiences', 'educations', 'documents']);
        });
    }
}
