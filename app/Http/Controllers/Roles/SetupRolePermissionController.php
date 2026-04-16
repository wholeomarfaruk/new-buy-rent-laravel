<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SetupRolePermissionController extends Controller
{

    public function create()
    {
       return view('dashboard.users.create_permission');
    }

public function indexPermissions()
{
    $permissions = Permission::all();
    return view('dashboard.users.permsission', compact('permissions'));
}

public function storePermission(Request $request)
{
    $request->validate([
        'name' => 'required|unique:permissions,name',
    ]);

    Permission::create([
        'name' => $request->name,
        'guard_name' => 'web', // default guard
    ]);

    return redirect()->back()->with('success', 'Permission created successfully!');
}


public function deletePermission($id)
{
    $permission = Permission::findOrFail($id);
    // $permission->delete();

    return redirect()->back()->with('error', 'Error in deleting the permission.');
}

    public function setup()
    {
        // New permissions list
        $permissions = [
            'admin users',
            'media blog',
            'plans revise requests',
            'listings requests',
            'agencies',
            'website management',
            'location',
            'enquiries',
            'subscriber users',
            'payment plans',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles list
        $roles = [
            'admin',
            'agent',
            'accounts',
            'marketing',
            'agency',
        ];

        foreach ($roles as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            if ($roleName == 'admin') {
                $role->syncPermissions([
                    'admin users',
                    'media blog',
                    'plans revise requests',
                    'listings requests',
                    'agencies',
                    'website management',
                    'location',
                    'enquiries',
                    'subscriber users',
                    'payment plans',
                ]);
            } elseif ($roleName == 'agent') {
                $role->syncPermissions([
                    'enquiries',
                    'listings requests',
                ]);
            } elseif ($roleName == 'accounts') {
                $role->syncPermissions([
                    'payment plans',
                    'plans revise requests',
                ]);
            }
            // marketing & agency -> no permissions assigned
        }

        return redirect()->back()->with('success', 'Roles and Permissions setup successfully!');
    }
}
