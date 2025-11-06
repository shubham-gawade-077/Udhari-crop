<?php

namespace App\Http\Controllers\Role;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Services\Contracts\StaffServiceInterface;
use App\Services\Contracts\RoleServiceInterface;
use App\Http\Requests\Staff\StoreStaffProfileRequest;
use Exception;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    protected $dashboardService;
    protected $staffService;
    protected $roleService;

    public function __construct(DashboardService $dashboardService, StaffServiceInterface $staffService, RoleServiceInterface $roleService)
    {
        $this->dashboardService = $dashboardService;
        $this->staffService = $staffService;
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $roles = $this->roleService->getAllRoles();
            return view('Role.index', compact('roles'));
        } catch (Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(),['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create()
    {
        try {
            $permissions = $this->roleService->getAllPermissions();
            return view('Role.create', compact('permissions'));
        } catch (Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(),['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $this->roleService->createRole($request->all());
            return redirect()->route('role.index')->with('success', 'Role created successfully.');
        } catch (Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(),['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    } 

    /**
     * Show the form for editing the specified role.
     */
    public function edit($id)
    {
        try {
            $role = $this->roleService->getRoleById($id);
            $permissions = $this->roleService->getAllPermissions();
            return view('Role.edit', compact('role', 'permissions'));
        } catch (Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $this->roleService->updateRole($id, $request->all());
            return redirect()->route('role.index')->with('success', 'Role updated successfully.');
        } catch (Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy($id)
    {
        try {
            $this->roleService->deleteRole($id);
            return redirect()->route('role.index')->with('success', 'Role deleted successfully.');
        } catch (Exception $e) {
            Log::error(class_basename(__CLASS__) . '@' . __FUNCTION__ . ' error: ' . $e->getMessage(), ['exception' => $e]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}