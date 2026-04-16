<?php
namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserRoleController extends Controller
{
   public function index()
    {
        $users = User::with('roles')
            ->where('id', '!=', auth()->id())    // exclude logged-in user
            ->whereNotIn('role_id', [2, 3])      // exclude users with role_id 2,3
            ->get();

        $roles = Role::whereNotIn('id', [1, 2, 3])  // exclude roles id 2,3
            ->get();

        return view('dashboard.users.index', compact('users', 'roles'));
    }


    public function assignRole(Request $request)
    {
        $request->validate([
        'user_id' => 'required|exists:users,id',
        'role'    => 'required|exists:roles,name',
    ]);

    $user = User::findOrFail($request->user_id);

    // 🔄 Sync the role using Spatie
    $user->syncRoles([$request->role]);

    // 🔎 Find the role to get its ID
    $role = \Spatie\Permission\Models\Role::where('name', $request->role)->first();

    if ($role) {
        // 🔄 Update role_id in users table
        $user->role_id = $role->id;
        $user->save();
    }

        return redirect()->back()->with('success', 'Role assigned successfully!');
    }

    public function showRolePermissions()
    {
        $roles = Role::with('permissions')
            ->whereNotIn('name', ['agent', 'agency', 'admin'])
            ->get();

        $permissions = Permission::all();

        return view('dashboard.roles.permissions', compact('roles', 'permissions'));
    }

    public function updateRolePermissions(Request $request)
    {
        $data = $request->input('roles');

    foreach ($data as $roleId => $roleData) {
        $role = Role::findOrFail($roleId);
        $permissions = $roleData['permissions'] ?? [];
        $role->syncPermissions($permissions);
    }

    return redirect()->route('dashboard.permissions.index')->with('success', 'Permission Updated Successfully!');
    }


    public function create()
    {
        return view('dashboard.users.create_roles'); // We'll make this view next
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        Role::create(['name' => $request->name]);

        return redirect()->route('dashboard.user-roles.index')->with('success', 'New role created successfully!');
    }
}
