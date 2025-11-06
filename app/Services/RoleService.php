<?php

namespace App\Services;

use App\Services\Contracts\RoleServiceInterface;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleService implements RoleServiceInterface
{
    public function getAllRoles()
    {
        return Role::with('permissions')->get();
    }

    public function getRoleById($id)
    {
        return Role::with('permissions')->findOrFail($id);
    }

    public function createRole(array $data)
    {
        
         // Create a new role with the provided data
        $role = Role::create([
            'name' => $data['role_name'],
            'description' => $data['role_description'] ?? null,
        ]);
        if (!empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }
        return $role;
    }

    public function updateRole($id, array $data)
    {
        $role = Role::findOrFail($id);
        $role->name = $data['role_name'];
        $role->description = $data['role_description'] ?? null;
        $role->save();
        if (isset($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }
        return $role;
    }

    public function deleteRole($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
    }

    public function getAllPermissions()
    {
        return Permission::all();
    }
}
