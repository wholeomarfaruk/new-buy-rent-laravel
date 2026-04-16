<?php

namespace App\Http\Controllers\Admin;


use Carbon\Carbon;
use App\Models\Plan;
use App\Models\User;
use App\Models\Agency;
use App\Models\Property;
use App\Enums\AgencyStatus;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;
use App\Models\AgencyDocument;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Agent;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function index () {
        return view('admin.users.list');
    }




    public function fetch(Request $request) {
     
        if ($request->ajax()) {
         
            $users = User::whereIn('role_id', [2, 3])
             ->orderBy('id', 'desc')
             ->get();
            $counter = 1;

            foreach ($users as $user) {
                $user->counter = $counter++;
            }
            return DataTables::of($users)
                ->addColumn('check', function ($user) {
                    return '<input type="checkbox" name="ids[]" value="' . $user->id . '" class="checkbox">';
                })
                ->addColumn('id', function ($user) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $user->id ?? '-' . '</span>';
                })

                ->addColumn('user_email', function ($user) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $user->email ?? '-' . '</span>';
                })
                ->addColumn('user_role', function ($user) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $user->role->name ?? '-' . '</span>';
                })

                ->addColumn('date', function ($user) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($user->created_at, 'd-m-Y') ?? '-' . '</span>';
                })

                ->addColumn('action', function ($user) {
                    $actionDropdown = '
                        <div class="flex gap-1 justify-end text-white ">


                            <button type="button" onclick="deleteItem('.$user->id.')"  class=" text-white "><i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i></button>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'id','user_email', 'user_role', 'date', 'action'])
                ->make(true);
        }
    }

    public function show(Request $request, $agency) {
        try {
            $agency = Agency::findOrFail($agency);

            if ($request->ajax()) {
                $type = $request->query->get('type');
                $properties = $agency->properties()->where('properties.status', 'approved')->where('properties.type', $type)->with('images')->with('category')->get();

                return response()->json(['properties' => $properties]);
            }

            $rent_properties = $agency->properties()->where('properties.status', 'approved')->where('properties.type', 'rent')->get();
            $sell_properties = $agency->properties()->where('properties.status', 'approved')->where('properties.type', 'sell')->get();
            return view('admin.agencies.show', compact('agency', 'rent_properties', 'sell_properties'));
        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->with('error', 'Agency not found.');
        }
    }

public function create()
{
    $roles =Role::whereNotIn('id', [2, 3])->get(); // Fetch all roles for dropdown
    return view('admin.users.create', compact('roles'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'role' => 'required|exists:roles,id',
    ]);


    try {

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => 1,
            'permissions_id' => $validated['role']
        ]);


        try {
            Mail::send('emails.user_registered', [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $request->password
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Your Somebuyandrent Account Details');
            });
        } catch (\Exception $e) {
            logger("Failed to send user registration email: " . $e->getMessage());
        }

        // return redirect()->back()->with('success', 'User created successfully.');
        return redirect()->route('admin.userslist')->with('success', 'New user created successfully!');
    } catch (\Exception $e) {
        \Log::error('User Creation Error: ' . $e->getMessage());
        return back()->withErrors('Something went wrong. Please check logs.');
    }
}



    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,id',
            'password' => 'nullable|confirmed|min:8',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }


        $user->permissions_id = $validated['role'];
        $user->save();


        return redirect()->route('admin.userslist')->with('success', 'User updated successfully!');
    }

    public function destroy(Request $request)
    {
        $ids = $request->ids;
        Agency::whereIn('id', $ids)->delete();
        return response()->json(['success' => "Selected agency requests deleted successfully."]);
    }





public function bulkDelete(Request $request)
{
    $ids = $request->ids;

    if (empty($ids) || !is_array($ids)) {
        return response()->json(['message' => 'No users selected.'], 400);
    }

    // Make sure IDs are integers
    $ids = array_map('intval', $ids);

    // Delete users
    $deletedCount = User::whereIn('id', $ids)->delete();

    if ($deletedCount > 0) {
        return response()->json([
            'success' => "$deletedCount users deleted successfully",
            'deleted' => $ids
        ]);
    }

    return response()->json([
        'message' => 'Something went wrong! No users could be deleted.'
    ], 409);
}




public function singleDelete($id)
{
    try {
        $user = User::findOrFail($id);

        // Run cascade delete if role is Agency or Agent
        if ($user->role_id == 2 || $user->role_id == 3) {
            $this->cascadeDeleteUser($user);
        }

        // Try force delete in case of SoftDeletes
        $user->forceDelete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
}

public function bulkDeleteSubs(Request $request)
{
    $ids = $request->ids;

    if (empty($ids) || !is_array($ids)) {
        return response()->json(['message' => 'No users selected.'], 400);
    }

    // Ensure IDs are integers
    $ids = array_map('intval', $ids);

    // Fetch all users
    $users = User::whereIn('id', $ids)->get();

    foreach ($users as $user) {
        $this->cascadeDeleteUser($user);
    }

    return response()->json([
        'success' => count($ids) . " user(s) deleted successfully",
        'deleted' => $ids
    ]);
}

/**
 * Handle cascade delete for Agencies and Agents
 */
/**
 * Handle cascade delete for Agencies and Agents
 */
private function cascadeDeleteUser(User $user)
{
    if ($user->role_id == 2) { // Agency
        $agency = Agency::where('user_id', $user->id)->first();

        if ($agency) {
            // Fetch related agents
            $agents = Agent::where('agency_id', $agency->id)->get();

            foreach ($agents as $agent) {
                // Delete properties belonging to this agent
                Property::where('agent_id', $agent->id)->delete();

                // Delete agent user account
                if ($agent->user_id) {
                    $agentUser = User::find($agent->user_id);
                    if ($agentUser) {
                        $this->cascadeDeleteUser($agentUser); // Recursive delete in case this agent has relations
                    }
                }

                // Delete the agent record itself
                $agent->delete();
            }

            // Delete related agency documents
            AgencyDocument::where('agency_id', $agency->id)->delete();

            // Delete related properties owned by agency
            Property::where('agency_id', $agency->id)->delete();

            // Delete agency itself
            $agency->delete();
        }
    }

    if ($user->role_id == 3) { // Agent
        $agent = Agent::where('user_id', $user->id)->first();

        if ($agent) {
            // Delete properties belonging to this agent
            Property::where('agent_id', $agent->id)->delete();

            // Delete agent record
            $agent->delete();
        }
    }

    // Finally, delete the user
    $user->delete();
}








}
