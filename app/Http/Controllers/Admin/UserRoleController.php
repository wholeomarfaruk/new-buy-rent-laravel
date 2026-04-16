<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DataTables;
use Illuminate\Support\Facades\Hash;
use DB;

class UserRoleController extends Controller
{
   
   public function index()
{
    $users = User::where('id', '!=', auth()->id())    // exclude logged-in user
        ->whereNotIn('role_id', [2, 3])      
        ->where('id', "!=", 1)               // exclude users with role_id 2,3
        ->with('permissions')   
        ->orderBy('id', 'desc')                             // eager load role relationship
        ->get();

    $roles = Role::whereNotIn('id', [1, 2, 3])        // exclude roles id 1,2,3
        ->get();

    return view('admin.users.index', compact('users', 'roles'));
}




 public function roles () {
        return view('admin.roles.list');
    }

    // Userslist edit
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::whereNotIn('id', [1,2,3])->get();
        return view('admin.users.edit', compact('user','roles'));
    }




    public function assignRole(Request $request)
    {
        $request->validate([
        'user_id' => 'required|exists:users,id',
        'permission_id'    => 'required',
    ]);

    $user = User::findOrFail($request->user_id);

   
        $user->permissions_id = $request->permission_id;
        $user->save();

        return redirect()->back()->with('success', 'Role assigned successfully!');
    }

    public function showRolePermissions()
    {
        $roles = Role::whereNotIn('name', ['agent', 'agency', 'admin'])
            ->get();

   foreach ($roles as $role) {
        $role->permissions = DB::table('role_permissions')
            ->where('role_id', $role->id)
            ->pluck('permission')
            ->toArray();
    }


        return view('admin.roles.permissions', compact('roles'));
    }




  
  public function updateRolePermissions(Request $request)
{
    $rolesData = $request->input('roles', []);

    foreach ($rolesData as $roleId => $roleData) {
        $permissions = $roleData['permissions'] ?? [];

        // Delete old permissions
        DB::table('role_permissions')->where('role_id', $roleId)->delete();

        // Insert new permissions
        foreach ($permissions as $perm) {
            DB::table('role_permissions')->insert([
                'role_id'    => $roleId,
                'permission' => $perm,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    return redirect()->back()->with('success', 'Permissions updated successfully!');
}



    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        Role::create(['name' => $request->name]);

        return redirect()->route('admin.roles')->with('success', 'New role created successfully!');
    }

    public function fetchRoles(Request $request)
    {
        if ($request->ajax()) {
            $roles = Role::select(['id', 'name', 'guard_name'])->whereNotIn('name', ['admin','agent','agency'])->get();

            return DataTables::of($roles)
                ->addColumn('check', function ($role) {
                    return '<input type="checkbox" name="ids[]" value="' . $role->id . '" class="checkbox">';
                })
                ->addColumn('name', function ($role) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . e($role->name) . '</span>';
                })
                ->addColumn('guard_name', function ($role) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . e($role->guard_name) . '</span>';
                })
                ->addColumn('action', function ($role) {
                    $editUrl = route('admin.roles.edit', ['id' => $role->id]);
                    $deleteUrl = route('admin.roles.destroy', ['id' => $role->id]);
                    $csrf = csrf_token();
                    return '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . $editUrl . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-pencil "></i>
                            </a>
                            <form action="' . $deleteUrl . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this role?\')">
                                <input type="hidden" name="_token" value="' . $csrf . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
                                </button>
                            </form>
                        </div>';
                })
                ->addIndexColumn()
                ->rawColumns(['check','name','guard_name','action'])
                ->make(true);
        }
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        if (in_array($role->name, ['admin','agent','agency'])) {
            return redirect()->route('admin.roles')->with('error', 'This role cannot be edited.');
        }
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        if (in_array($role->name, ['admin','agent','agency'])) {
            return redirect()->route('admin.roles')->with('error', 'This role cannot be updated.');
        }

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
        ]);

        $role->name = $request->name;
        $role->save();

        return redirect()->route('admin.roles')->with('success', 'Role updated successfully!');
    }


public function bulkDelete(Request $request)
{
    $ids = $request->ids;

    if (empty($ids) || !is_array($ids)) {
        return response()->json(['message' => 'No roles selected.'], 400);
    }

    // Ensure IDs are integers
    $ids = array_map('intval', $ids);

    // Check if any users are assigned to these roles
     $checkUsers = User::whereIn('permissions_id', $ids)->count();

    if ($checkUsers > 0) {
        return response()->json([
            'message' => 'Cannot delete selected roles because they are assigned to users.'
        ], 409);
    }

    // Delete roles
    $deletedCount = Role::whereIn('id', $ids)->delete();

    if ($deletedCount > 0) {
        return response()->json([
            'success' => "$deletedCount role(s) deleted successfully."
        ]);
    }

    return response()->json([
        'message' => 'Something went wrong! No roles were deleted.'
    ]);
}




    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        if (in_array($role->name, ['admin','agent','agency'])) {
            return redirect()->back()->with('error', 'This role cannot be deleted.');
        }
        try {
            $role->delete();
            return redirect()->back()->with('success', 'Role deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000' || ($e->errorInfo[1] ?? null) == 1451) {
                return redirect()->back()->with('error', 'Cannot delete this role because it is assigned to users.');
            }
            return redirect()->back()->with('error', 'Failed to delete the role.');
        }
    }


}
