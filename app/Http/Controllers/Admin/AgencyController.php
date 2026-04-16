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
use App\Mail\StaticDisapprovalNotification;

class AgencyController extends Controller
{
    public function index () {
        return view('admin.agencies.list');
    }

    public function fetch(Request $request,$filter) {
        if ($request->ajax()) {
            if($filter =='all'){
                $agencies = Agency::with('plan')->where('status','!=',AgencyStatus::PENDING->value)->latest()->get();
            }elseif( $filter == 'active') {
                $agencies = Agency::with('plan')->where('status', AgencyStatus::ACTIVE->value)->latest()->get();
            }elseif($filter == 'disabled') {
                $agencies = Agency::with('plan')->where('status',AgencyStatus::DISABLED->value)->latest()->get();
            }else {
                $agencies = Agency::with('plan')->where('status','!=',AgencyStatus::PENDING->value)->latest()->get();
            }
            $counter = 1;

            foreach ($agencies as $agency) {
                $agency->counter = $counter++;
            }
            return DataTables::of($agencies)
                ->addColumn('check', function ($agency) {
                    return '<input type="checkbox" name="ids[]" value="' . $agency->id . '" class="checkbox row-checkbox">';
                })
                ->addColumn('counter', function ($agency) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . ($agency->id ?? '-') . '</span>';
                })
                ->addColumn('image', function ($agency) {
                    return '<img src="' . asset('uploads/agencies/logos/' . $agency->image) . '" alt="Property Image" class="w-16 h-10 object-cover">';
                })
                ->addColumn('agency_name', function ($agency) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agency->agency_name ?? '-' . '</span>';
                })
                ->addColumn('plan', function ($agency) {
                    return '<span class="inline-block px-5 py-1 text-xs text-primary font-normal bg-[#EAEAFF] rounded-2xl">' . $agency->plan?->name ?? '-' . '</span>';
                })
                ->addColumn('location', function ($agency) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . ($agency->city ?? '-') . ', ' . ($agency->country ?? '-') . '</span>';
                })
                ->addColumn('date', function ($agency) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . (date_format($agency->created_at, 'd-m-Y') ?? '-') . '</span>';
                })

                
                ->addColumn('status', function ($agency) {
                    if($agency->status == AgencyStatus::ACTIVE->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Active</span>';
                    } elseif ($agency->status == AgencyStatus::DISAPPROVED->value) {
                       return '<span class="inline-block px-7 py-1 text-xs text-red-500 text-center font-normal bg-red-100 rounded-2xl"><i class="fa fa-info-circle text-blue-500 cursor-pointer" onclick="disapproved_resion(`'.$agency->reason_of_disapproval.'`)"></i>
Disapproved</span>';
                    }else if($agency->status == AgencyStatus::PENDING->value){
                        return '<span class="inline-block px-7 py-1 text-xs text-white font-normal bg-secondary rounded-2xl">Pending</span>';
                    }
                    else if($agency->status == AgencyStatus::DISABLED->value){
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 text-center font-normal bg-red-100 rounded-2xl"><i class="fa fa-info-circle text-blue-500 cursor-pointer" onclick="disapproved_resion(`'.$agency->reason_of_disapproval.'`)"></i>
Disapproved</span>';
                    }
                })
                ->addColumn('listings', function ($agency) {
                    return '<span class="pt-10 text-sm text-black font-bold">' . ($agency->number_of_listing ?? '-') . '</span>';
                })
                ->addColumn('action', function ($agency) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">

                            <a href="' . route('admin.agency.show', $agency->id) . '" class=" text-white "><i class="bx bx-show-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i></a>

                             <a href="#"  onclick="deleteItem('.$agency->id.')"  class=" text-white "><i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i></a>   
                           

                            </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'image', 'agency_name', 'plan', 'location', 'date', 'status', 'listings', 'action'])
                ->make(true);
        }
    }

    public function show(Request $request, $agency)
    {

        // dd($agency);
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

    public function fetchRequests(Request $request) {
        if ($request->ajax()) {
            $agencyRequests = Agency::with('documents')->where('status', AgencyStatus::PENDING)->get();
            $counter = 1;

            foreach ($agencyRequests as $agencyRequest) {
                $agencyRequest->counter = $counter++;
            }
            return DataTables::of($agencyRequests)
                ->addColumn('check', function ($agencyRequest) {
                    return '<input type="checkbox" name="ids[]" value="' . $agencyRequest->id . '" class="checkbox row-checkbox">';
                })
                ->addColumn('counter', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $agencyRequest->id ?? '-' . '</span>';
                })
                ->addColumn('agency_name', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agencyRequest->agency_name ?? '-' . '</span>';
                })
                ->addColumn('phone_number', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->phone_number ?? '-' . '</span>';
                })
                ->addColumn('email', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->email ?? '-' . '</span>';
                })
                ->addColumn('location', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agencyRequest->city . ', ' . $agencyRequest->country ?? '-' . '</span>';
                })
                ->addColumn('date', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($agencyRequest->created_at, 'd-m-Y') ?? '-' . '</span>';
                })
                ->addColumn('number_of_listing', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->number_of_listing ?? '-' . '</span>';
                })
                ->addColumn('action', function ($agencyRequest) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">

                            <a href="' . route('admin.agency.request.detail', $agencyRequest->id) . '" class=" text-white "><i class="bx bx-show-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i></a>
                            <a href="#"  onclick="deleteItem('.$agencyRequest->id.')"  class=" text-white "><i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i></a> 

                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'agency_name', 'phone_number', 'email', 'location', 'date', 'number_of_listing', 'action'])
                ->make(true);
        }
    }

    public function requests () {
        return view('admin.agencies.requests');
    }
    public function activeList () {
        return view('admin.agencies.activelist');
    }
    public function fetchActiveList(Request $request) {
        if ($request->ajax()) {
            $agencyRequests = Agency::with('documents')->where('status', AgencyStatus::ACTIVE)->get();
            $counter = 1;

            foreach ($agencyRequests as $agencyRequest) {
                $agencyRequest->counter = $counter++;
            }
            return DataTables::of($agencyRequests)
                ->addColumn('check', function ($agencyRequest) {
                    return '<input type="checkbox" name="ids[]" value="' . $agencyRequest->id . '" class="checkbox">';
                })
                ->addColumn('counter', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $agencyRequest->counter ?? '-' . '</span>';
                })
                ->addColumn('agency_name', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agencyRequest->agency_name ?? '-' . '</span>';
                })
                ->addColumn('phone_number', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->phone_number ?? '-' . '</span>';
                })
                ->addColumn('email', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->email ?? '-' . '</span>';
                })
                ->addColumn('location', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agencyRequest->city . ', ' . $agencyRequest->country ?? '-' . '</span>';
                })
                ->addColumn('date', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($agencyRequest->created_at, 'd-m-Y') ?? '-' . '</span>';
                })
                ->addColumn('number_of_listing', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->number_of_listing ?? '-' . '</span>';
                })
                ->addColumn('action', function ($agencyRequest) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <form action="' . route('admin.agency.request.destroy', ['id' => $agencyRequest->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this request?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
                                </button>
                            </form>
                            <a href="' . route('admin.agency.show', ['agency' => $agencyRequest->id]) . '" class="text-xs font-semibold text-white px-7 py-2 flex items-center justify-center rounded-lg bg-primary hover:bg-primaryHover">View</a>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'agency_name', 'phone_number', 'email', 'location', 'date', 'number_of_listing', 'action'])
                ->make(true);
        }
    }
    public function disabledList () {
        return view('admin.agencies.disabledlist');
    }
    public function fetchDisabledList(Request $request) {
        if ($request->ajax()) {
            $agencyRequests = Agency::with('documents')->where('status', AgencyStatus::DISABLED)->get();
            $counter = 1;

            foreach ($agencyRequests as $agencyRequest) {
                $agencyRequest->counter = $counter++;
            }
            return DataTables::of($agencyRequests)
                ->addColumn('check', function ($agencyRequest) {
                    return '<input type="checkbox" name="ids[]" value="' . $agencyRequest->id . '" class="checkbox">';
                })
                ->addColumn('counter', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $agencyRequest->counter ?? '-' . '</span>';
                })
                ->addColumn('agency_name', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agencyRequest->agency_name ?? '-' . '</span>';
                })
                ->addColumn('phone_number', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->phone_number ?? '-' . '</span>';
                })
                ->addColumn('email', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->email ?? '-' . '</span>';
                })
                ->addColumn('location', function ($agencyRequest) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agencyRequest->city . ', ' . $agencyRequest->country ?? '-' . '</span>';
                })
                ->addColumn('date', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($agencyRequest->created_at, 'd-m-Y') ?? '-' . '</span>';
                })
                ->addColumn('number_of_listing', function ($agencyRequest) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agencyRequest->number_of_listing ?? '-' . '</span>';
                })
                ->addColumn('action', function ($agencyRequest) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <form action="' . route('admin.agency.request.destroy', ['id' => $agencyRequest->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this request?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
                                </button>
                            </form>
                            <a href="' .  route('admin.agency.show', ['agency' => $agencyRequest->id]) . '" class="text-xs font-semibold text-white px-7 py-2 flex items-center justify-center rounded-lg bg-primary hover:bg-primaryHover">View</a>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'agency_name', 'phone_number', 'email', 'location', 'date', 'number_of_listing', 'action'])
                ->make(true);
        }
    }
    public function requestDetail (Request $request, $id) {
        try {
            $agencyRequest = Agency::findOrFail($id);
            $plans = Plan::where('status', 1)->get();
            $documents = AgencyDocument::where('agency_documents.agency_id', $agencyRequest->id)->get();
            return view('admin.agencies.request-detail', compact('agencyRequest', 'plans', 'documents'));
        } catch (\Exception $e) {
            dd($e);
            // return redirect()->back()->with('error', 'Agency request not found.');
        }
    }


    public function updateRequestStatus(Request $request, $id)
{
    try {
        $agencyRequest = Agency::findOrFail($id);

        if ($request->status == 'disapprove') {
            $agencyRequest->update([
                'status' => AgencyStatus::DISAPPROVED,
                'reason_of_disapproval' => $request->reason
            ]);

            // Update properties table
            DB::table('properties')
                ->where('agency_id', $id)
                ->update(['status' => 'disapproved']);

            // Send email if exists
            if ($agencyRequest->email) {
                try {
                    Mail::to($agencyRequest->email)->send(new StaticDisapprovalNotification());
                } catch (\Exception $e) {
                    Log::error('Failed to send disapproval email: ' . $e->getMessage());
                }
            }

            return redirect()->route('admin.agencies')->with('success', 'Agency request disapproved successfully.');

        } elseif ($request->status == 'disable') {
            $agencyRequest->update(['status' => AgencyStatus::DISABLED]);

            DB::table('properties')
                ->where('agency_id', $id)
                ->update(['status' => 'disapproved']);

            return redirect()->route('admin.agencies')->with('success', 'Agency request disabled successfully.');

        } elseif ($request->status == 'active') {
            $agencyRequest->update(['status' => AgencyStatus::ACTIVE]);

            DB::table('properties')
                ->where('agency_id', $id)
                ->update(['status' => 'approved']);

            return redirect()->route('admin.agencies')->with('success', 'Agency request approved successfully.');

        } else {
            return redirect()->route('admin.agencies.requests')->with('error', 'Failed to update the status.');
        }
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Agency request not found.');
    }
}


    public function approveRequest(Request $request, $id) {
        
        $request->validate([
            'plan' => ['required', 'exists:plans,id'],
        ]);
        $agencyData = Agency::findOrFail($id);
        try {
            DB::beginTransaction();

            $agencyRequest = Agency::findOrFail($id);
            $password = uniqid();
            
            // Create user with agency role
            // $agency = Role::where('name', 'agency')->first();

            $user = User::create([
                'name' => $agencyData->contact_person_first_name . ' ' . $agencyRequest->contact_person_last_name,
                'email' => $agencyData->email,
                'password' => Hash::make( $password),
                'role_id' => 2,
            ]);
            // $user->assignRole($agency->name);

            // Assign user and plan to agency
            $plan = Plan::findOrFail($request->plan);
            $agencyRequest->update(['number_of_listing'=>  $plan->allowed_listings]);
            $monthsToAdd = (int)$plan?->duration;
            $agencyRequest->update(['user_id' => $user->id, 'plan_id' => $request->plan, 'plan_started_at' => Carbon::now(), 'plan_expired_at' => Carbon::now()->addMonths($monthsToAdd), 'status' => AgencyStatus::ACTIVE]);

            $maildata = [
                'email' => $agencyData->email,
                'password' =>  $password,
            ];

            Mail::send('mails.agency_created', $maildata, function ($message) use ($agencyData) {
                $message->from(config('mail.from.address'));
                $message->to($agencyData->email);
                $message->subject('Account Approved');
            });

            DB::commit();

            return redirect()->route('admin.agencies')->with('success', 'Agency request approved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.agencies.requests')->with('error', 'Agency request not found.'.$e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        try {
            DB::beginTransaction(); // Start transaction

            $ids = $request->ids;

            // Get all agencies to be deleted
            $agencies = Agency::whereIn('id', $ids)->get();

            foreach ($agencies as $agency) {
                // Delete agents and their associated users
                $agents = Agent::where('agency_id', $agency->id)->get();
                foreach ($agents as $agent) {
                    if ($agent->user_id) {
                        User::where('id', $agent->user_id)->delete(); // Delete agent's user
                    }
                    $agent->delete(); // Delete agent
                }

                // Delete the agency's user (if exists)
                if ($agency->user_id) {
                    User::where('id', $agency->user_id)->delete();
                }

                // Delete the agency itself
                $agency->delete();
            }

            DB::commit(); // Commit transaction

            return response()->json(['success' => "Selected agencies deleted successfully."]);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction if something fails
            return response()->json(['error' => "Failed to delete agencies: " . $e->getMessage()], 500);
        }
    }

    public function singleDelete($id)
    {
        // return Agency::find($id);

        try {
            DB::beginTransaction(); // Start a transaction

            $agency = Agency::findOrFail($id);

            // Delete agents and their associated users
            $agents = Agent::where('agency_id', $agency->id)->get();
            foreach ($agents as $agent) {
                if ($agent->user_id) {
                    User::where('id', $agent->user_id)->delete(); // Delete user safely
                }
                $agent->delete(); // Delete agent
            }

            // Delete the agency owner (if exists)
            if ($agency->user_id) {
                User::where('id', $agency->user_id)->delete();
            }

            // Delete the agency itself
            $agency->delete();

            DB::commit(); // Commit transaction

            return response()->json(['success' => 'Agency deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction if something fails
            return response()->json(['error' => 'Failed to delete agency: ' . $e->getMessage()], 500);
        }
    }
    public function showAgent($agencyId, $agentId)
    {
        try {
            $agency = Agency::findOrFail($agencyId);
            $agent = Agent::where('id', $agentId)->where('agency_id', $agencyId)->firstOrFail();

            $rent_properties = $agency->properties()->where('properties.status', 'approved')->where('properties.type', 'rent')->where('agent_id', $agentId)->get();
            $sell_properties = $agency->properties()->where('properties.status', 'approved')->where('properties.type', 'sell')->where('agent_id', $agentId)->get();
            return view('admin.agencies.showAgent', compact('agency', 'agent', 'rent_properties', 'sell_properties'));
        } catch (\Exception $e) {
            return redirect()->route('admin.agencies')->with('error', 'Agent not found.');
        }
    }
    public function agentSingleDestroy(Request $request)
    {

            $agent = Agent::findOrFail($request->id);
            if (!$agent) {
                return redirect()->back()->with('error', 'Agent not found.');
            }
            $agency_id = $agent->agency_id;
            $user= User::findOrFail($agent->id);
            $user->delete();
            $agent->delete();
            return redirect()->route('admin.agency.show', ['id' => $agency_id])->with('success', 'Agent deleted successfully.');
    }

    public function updateSeo(Request $request, $id)
    {
        $request->validate([
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $agency = Agency::findOrFail($id);
        $agency->update([
            'seo_title' => $request->seo_title,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()->back()->with('success', 'SEO settings updated successfully.');
    }

}
