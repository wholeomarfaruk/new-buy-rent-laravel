<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use DataTables;

class PaymentPlanController extends Controller
{
    public function index () {
        return view('dashboard.payment-plans.list');
    }

    public function fetchPlans(Request $request) {
        if ($request->ajax()) {
            $plans = Plan::all();

            return DataTables::of($plans)
                ->addColumn('check', function ($plan) {
                    return '<input type="checkbox" name="ids[]" value="' . $plan->id . '" class="checkbox">';
                })
                ->addColumn('name', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $plan->name ?? '-' . '</span>';
                })
                ->addColumn('price', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . '$ ' .$plan->price ?? '-' . '</span>';
                })
                ->addColumn('type', function ($plan) {
                    return '<span class="pt-10 text-sm text-black font-bold">' . $plan->type ?? '-' . '</span>';
                })
                ->addColumn('duration', function ($plan) {
                    return '<span class="pt-10 text-xs text-black font-bold">' . number_format($plan->duration, 0) . ' month' ?? '-' . '</span>';
                })
                ->addColumn('allowed_listings', function ($plan) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $plan->allowed_listings ?? '-' . '</span>';
                })
                ->addColumn('allowed_featured_listings', function ($plan) {
                    return '<span class="pt-10 text-sm text-black font-bold">' . $plan->allowed_featured_listings ?? '-' . '</span>';
                })
                ->addColumn('status', function ($plan) {
                    if($plan->status) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Active</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Inactive</span>';
                    }
                })
                ->addColumn('action', function ($plan) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('dashboard.payment.plan.edit', ['id' => $plan->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-pencil "></i>
                            </a>
                            <form action="' . route('dashboard.payment.plan.destroy', ['id' => $plan->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this request?\')">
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
                ->rawColumns(['check', 'name', 'price', 'type', 'duration', 'allowed_listings', 'allowed_featured_listings', 'status', 'action'])
                ->make(true);
        }
    }

    public function create () {

        return view('dashboard.payment-plans.create');
    }

    public function store (Request $request) {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'type' => ['required', 'string', 'max:255'],
                'price' => ['required', 'numeric'],
                'duration' => ['required', 'numeric'],
                'allowed_listings' => ['required', 'numeric'],
                'allowed_featured_listings' => ['required', 'numeric'],
                'status' => ['required', 'boolean'],
                'allowed_agents' => ['required', 'numeric'],
            ]);

            $plan = Plan::create([
                'name' => $request['name'],
                'type' => $request['type'],
                'price' => $request['price'],
                'duration' => $request['duration'],
                'allowed_listings' => $request['allowed_listings'],
                'allowed_featured_listings' => $request['allowed_featured_listings'],
                'status' => $request['status'],
                'allowed_agents' => $request['allowed_agents'],
            ]);

            return redirect()->route('dashboard.payment-plans')->with('success', 'Plan created successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong, please try again later.' . $e->getMessage());
        }
    }

    public function edit ($id) {
        try {
            $plan = Plan::findOrFail($id);
            return view('dashboard.payment-plans.edit', compact('plan'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Agency request not found.');
        }
    }

    public function update (Request $request, $id) {
        $validatedDate = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric'],
            'duration' => ['required', 'numeric'],
            'allowed_listings' => ['required', 'numeric'],
            'allowed_featured_listings' => ['required', 'numeric'],
            'status' => ['required', 'boolean'],
            'allowed_agents' => ['required', 'numeric'],
        ]);

        try {
            Plan::where('id', $id)->update($validatedDate);

            return redirect()->route('dashboard.payment-plans')->with('success', 'Plan updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong, please try again later.' . $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        $ids = $request->ids;
        Plan::whereIn('id', $ids)->delete();
        return response()->json(['success' => "Selected payment plans deleted successfully."]);
    }

    public function singleDelete($id)
    {
        try {
            $plan = Plan::findOrFail($id);
            $plan->delete();
        
            return redirect()->back()->with('success', 'Payment plan deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Payment plan not found.');
        }
    }
}
