<?php

namespace App\Services;

use App\Services\Contracts\StaffServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Contracts\StaffProfileRepositoryInterface;
use App\Repositories\Contracts\ExperienceRepositoryInterface;
use App\Repositories\Contracts\EducationRepositoryInterface;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;
class StaffService implements StaffServiceInterface
{
    use \App\Traits\FileUploadTrait;
    protected $staffProfileRepo;
    protected $experienceRepo;
    protected $educationRepo;
    protected $documentRepo;
    protected $userRepo;

    public function __construct(
        StaffProfileRepositoryInterface $staffProfileRepo,
        ExperienceRepositoryInterface $experienceRepo,
        EducationRepositoryInterface $educationRepo,
        DocumentRepositoryInterface $documentRepo,
        UserRepositoryInterface $userRepo
    ) {
        $this->staffProfileRepo = $staffProfileRepo;
        $this->experienceRepo = $experienceRepo;
        $this->educationRepo = $educationRepo;
        $this->documentRepo = $documentRepo;
        $this->userRepo = $userRepo;
    }

    /**
     * Create a staff profile with related user, experiences, educations, and documents.
     *
     * @param array $data
     * @param Request $request
     * @return bool
     */
    public function createStaffProfile(array $data, Request $request): bool
    {
        // Handle profile picture upload using trait
        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $this->uploadFile($request->file('profile_picture'), 'profile_pictures', 'public');
        }

        $profileData = $this->prepareProfileData($data);
        $userData = $this->prepareUserData($data);
        $experiences = $this->prepareExperiences($data);
        $educations = $this->prepareEducations($data);
        $documents = $this->prepareDocuments($data, $request);

        DB::beginTransaction();
        try {
            $profile = $this->staffProfileRepo->create($profileData);
            $userData['userable_id'] = $profile->id;
            $userData['userable_type'] = \App\Models\StaffProfile::class;
            $userData['roleType'] =2;
            $this->userRepo->create($userData);
            $this->saveExperiences($experiences, $profile->id);
            $this->saveEducations($educations, $profile->id);
            $this->saveDocuments($documents, $profile->id);
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log the error or handle as needed
            return false;
        }
    }

    /**
     * Prepare staff profile data for repository.
     */
    private function prepareProfileData(array $data): array
    {
        return [
            'designation' => $data['designation'],
            'profile_picture' => $data['profile_picture'] ?? null,
        ];
    }

    /**
     * Prepare user data for repository.
     */
    private function prepareUserData(array $data): array
    {
        return [
            'name' => $data['full_name'],
            'phone' => $data['phone'] ?? null,
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ];
    }

    /**
     * Prepare experiences data for repository.
     */
    private function prepareExperiences(array $data): array
    {
        $experiences = [];
        if (!empty($data['company'])) {
            foreach ($data['company'] as $i => $company) {
                if ($company || $data['position'][$i] || $data['city'][$i] || $data['exp_description'][$i]) {
                    $experiences[] = [
                        'company' => $company,
                        'position' => $data['position'][$i] ?? null,
                        'city' => $data['city'][$i] ?? null,
                        'description' => $data['exp_description'][$i] ?? null,
                        'from' => $data['experience_from'][$i] ?? null,
                        'to' => $data['experience_to'][$i] ?? null,
                        'current' => isset($data['experience_current'][$i]) ? (bool)$data['experience_current'][$i] : false,
                    ];
                }
            }
        }
        return $experiences;
    }

    /**
     * Prepare educations data for repository.
     */
    private function prepareEducations(array $data): array
    {
        $educations = [];
        if (!empty($data['school'])) {
            foreach ($data['school'] as $i => $school) {
                if ($school || $data['degree'][$i] || $data['field'][$i]) {
                    $educations[] = [
                        'school' => $school,
                        'degree' => $data['degree'][$i] ?? null,
                        'field' => $data['field'][$i] ?? null,
                        'from' => $data['edu_from'][$i] ?? null,
                        'to' => $data['edu_to'][$i] ?? null,
                    ];
                }
            }
        }
        return $educations;
    }

    /**
     * Prepare documents data for repository.
     */
    private function prepareDocuments(array $data, Request $request): array
    {
        $documents = [];
        if ($request->hasFile('documents_path')) {
            foreach ($request->file('documents_path') as $i => $file) {
                if ($file) {
                    $path = $this->uploadFile($file, 'documents', 'public');
                    $documents[] = [
                        'document_name' => $data['document_names'][$i] ?? null,
                        'document_path' => $path,
                    ];
                }
            }
        }
        return $documents;
    }

    /**
     * Save experiences to the repository.
     */
    private function saveExperiences(array $experiences, int $profileId): void
    {
        foreach ($experiences as $exp) {
            $exp['staff_profile_id'] = $profileId;
            $this->experienceRepo->create($exp);
        }
    }

    /**
     * Save educations to the repository.
     */
    private function saveEducations(array $educations, int $profileId): void
    {
        foreach ($educations as $edu) {
            $edu['staff_profile_id'] = $profileId;
            $this->educationRepo->create($edu);
        }
    }

    /**
     * Save documents to the repository.
     */
    private function saveDocuments(array $documents, int $profileId): void
    {
        foreach ($documents as $doc) {
            $doc['staff_profile_id'] = $profileId;
            $this->documentRepo->create($doc);
        }
    }

     /**
     * Get all users for DataTables server-side processing.
     *
     * @param Request $request
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation|\Illuminate\Support\Collection
     */
    public function getAllForDataTable($request)
    {
        $columns = ['id', 'name', 'email']; 
        $where=['roleType'=>2];
        $result=$this->userRepo->getDataTableResponse($request, $columns,$where,['userable']);
        $data = $result['data'];
        $start = $result['start'];
        $recordsTotal = $result['recordsTotal'];
        $recordsFiltered = $result['recordsFiltered'];
        $data = $data->values()->map(function ($item, $key) use ($start) {
            $item['DT_RowIndex'] = $start + $key + 1;

            $id = isset($item['id']) ? $item['id'] : (isset($item->id) ? $item->id : null);

            $viewBtn = $id ? '<a href="' . route('staff.show', $id) . '" class="btn btn-sm btn-primary me-1" title="View">
                                <i class="fa fa-eye"></i>
                            </a>' : '';

            $deleteBtn = $id ? '<button data-id="' . $id . '" class="btn btn-sm btn-danger btn-delete" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>' : '';
            $item['profile_picture'] = $item->userable && $item->userable->profile_picture
                ? asset('storage/' . $item->userable->profile_picture)
                : asset('assets/images/generic/profile-picture.jpeg');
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

    public function getStaffProfileById($id)
    {
        return $this->userRepo->findById($id,['userable']);
    }

    /**
     * Update a staff profile with related user, experiences, educations, and documents.
     *
     * @param int $id
     * @param \Illuminate\Http\Request $request
     * @return bool
     */
    public function updateStaffProfile($id, Request $request): bool
    {
        $data = $request->all();
        // Handle profile picture upload if present
        
        // Prepare grouped data
        $profileData = [
            'designation' => $data['designation'] ?? null,
        ];
        if ($request->hasFile('profile_picture')) {
            $profileData['profile_picture'] = $this->uploadFile($request->file('profile_picture'), 'profile_pictures', 'public');
        }
        $userData = [
            'name' => $data['full_name'] ?? null,
            'phone' => $data['phone'] ?? null,
            'username' => $data['username'] ?? null,
            'email' => $data['email'] ?? null,
        ];
        DB::beginTransaction();
        // Update profile
        $userDataResult = $this->userRepo->update($id, $userData);
        $id = $userDataResult->userable_id;
        $profile = $this->staffProfileRepo->update($id, $profileData);

        $experiences = [];
        if (is_array($data['company']) && $data['company'][0] !== null) {
            foreach ($data['company'] as $i => $company) {
                $experiences[] = [
                    'company' => $company ?? null,
                    'position' => $data['position'][$i] ?? null,
                    'city' => $data['city'][$i] ?? null,
                    'description' => $data['exp_description'][$i] ?? null,
                    'from' => $data['experience_from'][$i] ?? null,
                    'to' => $data['experience_to'][$i] ?? null,
                    'current' => $data['experience_current'][$i] ?? 0,
                ];
            }
        }
        
        $educations = [];
        if (is_array($data['school']) && $data['school'][0] !== null) {
            foreach ($data['school'] as $j => $school) {
                $educations[] = [
                    'school' => $school ?? null,
                    'degree' => $data['degree'][$j] ?? null,
                    'field' => $data['field'][$j] ?? null,
                    'from' => $data['edu_from'][$j] ?? null,
                    'to' => $data['edu_to'][$j] ?? null,
                ];
            }
        }
        
        $documents = [];
        if (isset($data['document_names']) && is_array($data['document_names']) && $data['document_names'][0] !== null) {
            foreach ($data['document_names'] as $i => $_document) {
                if ($request->hasFile('documents_path') && isset($data['documents_path'][$i])) {
                    $file = $request->file('documents_path')[$i];
                    $path = $this->uploadFile($file, 'documents', 'public');  
                    $company = $data['document_names'][$i] ?? null;
                    $documents[] = [
                        'document_name' => $company ?? null,
                        'document_path' => $path,
                    ];
                } else {
                    $company = $data['document_names'][$i] ?? null;
                    $documents[] = [
                        'document_name' => $company ?? null,
                        'document_path' => $data['documents_path_old'][$i],
                    ];
                }
            }
        }else{
            $oldDocuments = $this->documentRepo->where(['staff_profile_id' => $profile->id])->get();
            foreach ($oldDocuments as $_oldDocuments) {
                $this->deleteFile($_oldDocuments->document_path, 'public');
            }        
        }

        
        try {
            
            // Remove old experiences/educations
            $this->experienceRepo->deleteWithWhere(['staff_profile_id' => $profile->id]);
            $this->educationRepo->deleteWithWhere(['staff_profile_id' => $profile->id]);

            // Remove all old documents (files are only deleted if replaced above)
            $this->documentRepo->deleteWithWhere(['staff_profile_id' => $profile->id]);

            $this->saveExperiences($experiences, $profile->id);
            $this->saveEducations($educations, $profile->id);
            $this->saveDocuments($documents, $profile->id);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return false;
        }
    }

    /**
     * Delete a staff profile and all related data.
     *
     * @param int $id
     * @return bool
     */
    public function deleteStaffProfile($id): bool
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
            $this->experienceRepo->deleteWithWhere(['staff_profile_id' => $profileId]);
            $this->educationRepo->deleteWithWhere(['staff_profile_id' => $profileId]);

            // Delete documents and files
            $documents = $this->documentRepo->where(['staff_profile_id' => $profileId])->get();
            foreach ($documents as $doc) {
                $this->deleteFile($doc->document_path, 'public');
            }
            $this->documentRepo->deleteWithWhere(['staff_profile_id' => $profileId]);

            // Delete staff profile
            $this->staffProfileRepo->delete($profileId);

            // Delete user
            $this->userRepo->delete($id);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log error if needed
            return false;
        }
    }
}
