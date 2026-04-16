<?php

namespace App\Http\Controllers\Roles;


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
        return view('dashboard.users.list');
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
            return view('dashboard.agencies.show', compact('agency', 'rent_properties', 'sell_properties'));
        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->with('error', 'Agency not found.');
        }
    }

public function create()
{
    $roles =Role::whereNotIn('id', [2, 3])->get(); // Fetch all roles for dropdown
    return view('dashboard.users.create', compact('roles'));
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
        $role = Role::findOrFail($validated['role']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $role->id,
        ]);

        $user->assignRole($role->name);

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
        return redirect()->route('dashboard.user-roles.index')->with('success', 'New user created successfully!');
    } catch (\Exception $e) {
        \Log::error('User Creation Error: ' . $e->getMessage());
        return back()->withErrors('Something went wrong. Please check logs.');
    }
}

    public function destroy(Request $request)
    {
        $ids = $request->ids;
        Agency::whereIn('id', $ids)->delete();
        return response()->json(['success' => "Selected agency requests deleted successfully."]);
    }

    public function singleDelete($id)
    {

        try {

            $user= User::findOrFail($id);

            if($user->role->name == "admin") {

                return redirect()->back()->with("error","You Can not delete admin role users.");
            }
            $user->delete();


            return redirect()->back()->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'User not found.');
        }
    }


}
