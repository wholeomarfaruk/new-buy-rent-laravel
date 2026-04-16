<?php

namespace App\Http\Controllers\Agency;

use App\Enums\PropertyStatus;
use DataTables;
use App\Models\User;
use App\Models\Agent;
use App\Models\Agency;
use Illuminate\Http\Request;
use App\Models\AgencyDocument;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ManagementController extends Controller
{
    public function show () {
        $agency = Auth::user()->agency;
        $agents = $agency->agents;

        $documents = $agency->documents;

        return view('agency.management.show', compact('agency', 'agents', 'documents'));
    }

    public function update (Request $request) {
        if (Auth::user()->agency->plan_expired_at < now()) {
            return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
        }

        $agency = Auth::user()->agency;
        // Check if a logo is already uploaded
        $logoRequired = $agency->image ? 'nullable' : 'required|image|mimes:jpeg,png,jpg,gif,svg';
        $request->validate([
            'agency_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            // 'status' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            // 'document' => ['required', 'array'],
            'logo' => $logoRequired,
            'phone' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:255'],
        ]);

        try {
            // Logo Uploading
            if ($request->hasFile('logo')) {
                if($agency->image) {
                    unlink(public_path('uploads/agencies/logos/' . $agency->image));
                }
                $path = public_path('uploads/agencies/logos');
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $file = $request->file('logo');
                $name = uniqid() . '_' . trim($file->getClientOriginalName());
                $file->move($path, $name);
            }
            
            foreach ($request->input('document', []) as $file) {
                AgencyDocument::create([
                    'file_name' => $file,
                    'file_path' => 'uploads/agencies/documents/' . $file,
                    'agency_id' => $agency->id
                ]);
            }

            $agency->update([
                'agency_name' => $request->agency_name,
                'description' => $request->description,
                //'status' => $request->status,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'address' => $request->address,
                'image' => $name ?? $agency->image,
                'phone_number' => $request->phone,
                'whatsapp_number' => $request->whatsapp
            ]);

            return redirect()->back()->with('success', 'Agency updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating agency. '. $e->getMessage());
        }
    }
    public function updateAgentStatus(Request $request, $id) {
        try {
            $AgentRequest = Agent::findOrFail($id);

            if($request->status == 0) {

                $AgentRequest->update(['status' => 0]);
                $AgentRequest->properties()->update(['status' => PropertyStatus::DISABLED->value, 'agent_id' => null]);
                return redirect()->route('agency.management.agents')->with('success', 'Agent disabled successfully.');

            } elseif ($request->status == 1) {
                $AgentRequest->update(['status' => 1]);
                return redirect()->route('agency.management.agents')->with('success', 'Agent Active successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to update the status.');
            }


        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function storeDocument(Request $request) {
        $path = public_path('uploads/agencies/documents');

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $file = $request->file('file');

        $name = uniqid() . '_' . trim($file->getClientOriginalName());

        $file->move($path, $name);

        return response()->json([
            'name'          => $name,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    public function agents () {
        return view('agency.management.agents.list');
    }

    public function fetchAgents(Request $request) {
        if ($request->ajax()) {
            $agents = Agent::where('agency_id', Auth::user()->agency->id)->get();
            $counter = 1;

            foreach ($agents as $agent) {
                $agent->counter = $counter++;
            }
            return DataTables::of($agents)
                ->addColumn('check', function ($agent) {
                    return '<input type="checkbox" name="ids[]" value="' . $agent->id . '" class="checkbox row-checkbox">';
                })
                ->addColumn('counter', function ($agent) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $agent->counter ?? '-' . '</span>';
                })
                ->addColumn('image', function ($agent) {
                    return '<img src="' . asset('uploads/agents/photos/' . $agent->photo) . '" alt="Agent Image" class="w-16 h-10 object-cover rounded-lg">';
                })
                ->addColumn('agent_name', function ($agent) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agent->name ?? '-' . '</span>';
                })
                ->addColumn('phone_number', function ($agent) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agent->phone_number ?? '-' . '</span>';
                })
                ->addColumn('email', function ($agent) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $agent->email ?? '-' . '</span>';
                })
                ->addColumn('location', function ($agent) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $agent->city . ', ' . $agent->country ?? '-' . '</span>';
                })
                ->addColumn('status', function ($agent) {
                    if($agent->status == 1) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Active</span>';
                    } else if ($agent->status == 0) {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disabled</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('action', function ($agent) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('agency.agency.agent.show', ['agency' => $agent->agency_id, 'agent' => $agent->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-show "></i>
                            </a>
                            <a href="' . route('agency.management.agent.edit', ['id' => $agent->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-pencil "></i>
                            </a>
                            <form action="' . route('agency.management.agent.destroy', ['id' => $agent->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this agent?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
                                </button>
                            </form>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'image', 'agent_name', 'phone_number', 'email', 'location', 'status', 'action'])
                ->make(true);
        }
    }

    public function addAgent () {
        if (Auth::user()->agency->plan_expired_at < now()) {
            return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
        }
        $allowed_agents = Auth::user()->agency->plan->allowed_agents;
        $agents_used = Auth::user()->agency->agents->count();

        if ($agents_used >= $allowed_agents) {
            return redirect()->route('agency.revise.plan')->with('error', 'You have reached the maximum number of agents allowed by your plan');
        }

        return view('agency.management.agents.create');
    }

    public function storeAgent (Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            // 'state' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg'],
            'status' => ['required', 'boolean'],
            // 'top_agent' => ['required', 'boolean']
        ]);

        try {
            DB::beginTransaction();

            // Create user with agent role
            $agentRole = Role::where('name', 'agent')->first();
            $password = uniqid();
            // $password = 'password';

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($password),
                'role_id' => $agentRole->id,
            ]);
            // $user->assignRole($agentRole->name);

            // Photo Uploading
            $path = public_path('uploads/agents/photos');
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $file = $request->file('photo');
            $photo = uniqid() . '_' . trim($file->getClientOriginalName());
            $file->move($path, $photo);

            // Create agent
            Agent::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'ar_name' => $request->ar_name,
                'so_name' => $request->so_name,
                'ar_city' => $request->ar_city,
                'so_city' => $request->so_city,
                'ar_state' => $request->ar_state,
                'so_state' => $request->so_state,
                'ar_country' => $request->ar_country,
                'so_country' => $request->so_country,
                
                'phone_number' => $request->phone,
                'email' => $request->email,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'address' => $request->address,
                'photo' => $photo,
                'status' => $request->status,
                'top_agent' => 0,
                'agency_id' => Auth::user()->agency->id
            ]);

            $mail_data = [
                'name' => $request->name,
                'email' => $request->email,
                'agency_name' => Auth::user()->agency->agency_name,
                'password' => $password
            ];

            Mail::send('mails.agent_created', $mail_data, function ($message) use ($request) {
                $message->from(config('mail.from.address'));
                $message->to($request->email);
                $message->subject('Agent Account Created');
            });

            DB::commit();

            return redirect()->route('agency.management.agents')->with('success', 'Agent added successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while adding agent');
        }
    }

    public function editAgent ($id) {
        try {
            if (Auth::user()->agency->plan_expired_at < now()) {
                return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
            }
            $agent = Agent::findOrFail($id);
            return view('agency.management.agents.edit', compact('agent'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Agent not found');
        }
    }

    public function updateAgent (Request $request, $id) {
        try {
            DB::beginTransaction();

            $agent = Agent::findOrFail($id);
            $user = User::findOrFail($agent->user_id);

            $photoRequired = $agent->photo ? 'nullable' : 'required|image|mimes:jpeg,png,jpg,gif,svg';
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$agent->user_id],
                'phone' => ['required', 'string', 'max:255'],
                'country' => ['required', 'string', 'max:255'],
                // 'state' => ['required', 'string', 'max:255'],
                'city' => ['required', 'string', 'max:255'],
                'photo' => $photoRequired,
                'status' => ['required', 'boolean'],
                // 'top_agent' => ['required', 'boolean']
            ]);

            // Photo Uploading
            if ($request->hasFile('photo')) {
                $path = public_path('uploads/agents/photos');
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $file = $request->file('photo');
                $photo = uniqid() . '_' . trim($file->getClientOriginalName());
                $file->move($path, $photo);

                unlink(public_path('uploads/agents/photos/' . $agent->photo));
            }

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            $agent->update([
                'name' => $request->name,
                'phone_number' => $request->phone,
                'email' => $request->email,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'address' => $request->address,
                'photo' => $photo ?? $agent->photo,
                'status' => $request->status,
                'ar_name' => $request->ar_name,
                'so_name' => $request->so_name,
                'ar_city' => $request->ar_city,
                'so_city' => $request->so_city,
                'ar_state' => $request->ar_state,
                'so_state' => $request->so_state,
                'ar_country' => $request->ar_country,
                'so_country' => $request->so_country,
                // 'top_agent' => $request->top_agent
            ]);

            DB::commit();

            return redirect()->route('agency.management.agents')->with('success', 'Agent updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while updating agent. '. $e->getMessage());
        }
    }

    public function destroy (Request $request) {
        $ids = $request->ids;
        try {
            if (Auth::user()->agency->plan_expired_at < now()) {
                return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
            }
            DB::beginTransaction();
            foreach ($ids as $id) {
                $agent = Agent::findOrFail($id);
                $agent->properties()->update(['status' => PropertyStatus::DISABLED->value, 'agent_id' => null]);
                $user = User::findOrFail($agent->user_id);
                $user->delete();
                $agent->delete();
            }
            DB::commit();
            return response()->json(['success' => 'Agents deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred while deleting agents']);
        }
    }

    public function singleDelete ($id) {
        try {
            if (Auth::user()->agency->plan_expired_at < now()) {
                return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
            }
            DB::beginTransaction();
            $agent = Agent::findOrFail($id);
            $agent->properties()->update(['status' => PropertyStatus::DISABLED->value, 'agent_id' => null]);
            $user = User::findOrFail($agent->user_id);
            $user->delete();
            $agent->delete();
            DB::commit();
            return redirect()->back()->with('success', 'Agent deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while deleting agent');
        }
    }
    public function showAgent($agencyId, $agentId)
    {

        try {
            $agency = Agency::findOrFail($agencyId);
            $agent = Agent::where('id', $agentId)->where('agency_id', $agencyId)->firstOrFail();

            $properties = $agency->properties()->where('properties.status', 'approved')->where('agent_id', $agentId)->get();
            return view('agency.management.agents.show', compact('agency', 'agent', 'properties'));
        } catch (\Exception $e) {
            return redirect()->route('agency.management.agencies')->with('error', 'Agent not found.');
        }
    }
}
