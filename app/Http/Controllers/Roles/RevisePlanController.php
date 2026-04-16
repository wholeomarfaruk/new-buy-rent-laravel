<?php

namespace App\Http\Controllers\Roles;

use App\Enums\AgencyStatus;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Plan;
use App\Models\RequestPlan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Enums\PropertyStatus;

use Yajra\DataTables\DataTables;
class RevisePlanController extends Controller
{
    public function index()
    {
        $plans = Plan::all();
        $requests = RequestPlan::all();
        return view("dashboard.request-plan.list", compact("requests"));
    }
    public function show($id)
    {
        $plans = Plan::all();
        $requestplan = RequestPlan::findOrFail($id);
        $total_listings = $requestplan->agency->properties->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
        $total_featured_listings = $requestplan?->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();

        $total_allowed_listings = $requestplan->agency->plan->allowed_listings;
        $total_allowed_featured_listings = $requestplan->agency->plan->allowed_featured_listings;

        $time_spent = $requestplan->agency->plan_spent;

        $allowed_agents = $requestplan->agency->plan->allowed_agents;
        $agents_used = $requestplan->agency->agents->count();


        return view('dashboard.request-plan.show', compact('requestplan', 'total_listings', 'total_featured_listings', 'total_allowed_listings', 'total_allowed_featured_listings', 'time_spent', 'allowed_agents', 'agents_used', 'plans'));
    }
    public function fetch(Request $request, $filter)
    {
        if ($request->ajax() && isset($filter)) {
            if ($filter == 'all') {
                $plans = RequestPlan::latest()->get();
            } elseif ($filter == 'approved') {
                $plans = RequestPlan::where('status', 'approved')->get();
            } elseif ($filter == 'disapproved') {
                $plans = RequestPlan::where('status', 'disapproved')->get();
            } elseif ($filter == 'pending') {
                $plans = RequestPlan::where('status', 'pending')->get();
            } else {
                $plans = RequestPlan::latest()->get();
            }

            $counter = 1;

            foreach ($plans as $plan) {
                $plan->counter = $counter++;
            }

            return DataTables::of($plans)
                ->addColumn('check', function ($plan) {
                    return '<input type="checkbox" name="ids[]" value="' . $plan->id . '" class="checkbox row-checkbox">';
                })
                ->addColumn('counter', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $plan->id ?? '-' . '</span>';
                })
                ->addColumn('agency', function ($plan) {
                    return '<span class="pt-10 text-sm text-black font-bold">' . $plan->agency->agency_name ?? '-' . '</span>';
                })
                ->addColumn('type', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $plan->type ?? '-' . '</span>';
                })
                ->addColumn('value', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $plan->value ?? '-' . '</span>';
                })
                ->addColumn('message', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $plan->message ?? '-' . '</span>';
                })

                ->addColumn('status', function ($plan) {
                    if ($plan->status == 'approved') {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                    } elseif ($plan->status == 'disapproved') {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disapproved</span>';
                    } elseif ($plan->status == 'pending') {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">' . ($plan->status ?? '') . '</span>';
                    }
                })
                ->addColumn('date', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $plan->created_at->format('d-m-Y') . '</span>';
                })

                ->addColumn('action', function ($plan) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('dashboard.request.plan.show', ['id' => $plan->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                <i class="bx bxs-show"></i>
                            </a>
                            <form action="' . route('dashboard.request.plan.destroy', ['id' => $plan->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this plan request?\')">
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
                ->rawColumns(['check', 'counter', 'type', 'value', 'message', 'agency', 'status', 'date', 'action'])
                ->make(true);
        }
    }

    public function destroy(Request $request, $id)
    {
        $plan = RequestPlan::findOrFail($id);
        $plan->delete();
        return redirect()->route('dashboard.request.plans')->with('success', 'Plan request deleted successfully');
    }
    public function updateRequestStatus(Request $request, $id)
    {
        try {
            $requestplan = RequestPlan::findOrFail($id);

            if ($request->status == 'disapprove') {
                $requestplan->update(['status' => 'disapproved']);
                return redirect()->route('dashboard.request.plans')->with('success', 'Revise Plan request disapproved successfully.');
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Revise plan request not found.');
        }
    }

    public function approveRequest(Request $request, $id)
    {
        try {
            $request->validate([
                'plan' => ['required', 'exists:plans,id'],
            ], [
                'plan.required' => 'The plan field is required.',
                'plan.exists' => 'The selected plan does not exist.',
            ]);
            $requestPlan = RequestPlan::findOrFail($id);
            $agencyData = Agency::findOrFail( $requestPlan->agency_id);
            $plan = Plan::findOrFail($request->plan);
            
            $monthsToAdd = (int) $plan->duration;

            // Ensure RequestPlan is correctly retrieved


            // Update agency plan
            $agencyData->update([
                'plan_id' => $plan->id,
                'plan_started_at' => Carbon::now(),
                'plan_expired_at' => Carbon::now()->addMonthsNoOverflow($monthsToAdd),
                'number_of_listing'=>$plan->allowed_listings,
            ]);

            // Update request status
            $requestPlan->update(['status' => 'approved']);

            // Uncomment to send email (Ensure proper mail setup in .env)
            // Mail::send('mails.agency_created', $maildata, function ($message) use ($agencyData) {
            //     $message->from(config('mail.from.address'));
            //     $message->to($agencyData->email);
            //     $message->subject('Account Approved');
            // });

            return redirect()->route('dashboard.request.plans')->with('success', 'Revise plan request approved successfully.');

        } catch (\Exception $e) {
            \Log::error('Error approving plan request: ' . $e->getMessage());

            return redirect()->route('dashboard.request.plans')->with('error', 'Revise plan request not found. Error: ' . $e->getMessage());
        }
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        RequestPlan::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Properties deleted successfully']);
    }
}
