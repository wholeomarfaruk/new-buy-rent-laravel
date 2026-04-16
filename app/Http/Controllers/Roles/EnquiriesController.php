<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiries;
use Yajra\DataTables\DataTables;
class EnquiriesController extends Controller
{
      public function index() {
         $enquiries = Enquiries::whereNull('agency_id')
                    ->orWhere('agency_id', '')
                    ->orWhere('agency_id', 0)
                    ->orderBy('id', 'desc')
                    ->paginate(10);

    return view('dashboard.enquiries.enquiries', compact('enquiries'));
    }
      public function show($id)
      {
          $enquiry = Enquiries::findOrFail($id);
          return view('dashboard.enquiries.show', compact('enquiry'));
      }
    public function destroy($id)
    {
        $enquiries = Enquiries::findOrFail($id);
        $enquiries->delete();
        return redirect()->back()->with('success', 'Enquiry deleted successfully');
    }
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        Enquiries::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Enquiries deleted successfully']);
    }
    // public function fetch(Request $request)
    // {

    //     if ($request->ajax()) {
    //         $enquiries = Enquiries::with(['agency', 'agent', 'property'])->orderBy('id', 'desc')->get();
    //         $counter = 1;

    //         foreach ($enquiries as $enquiry) {
    //         $enquiry->counter = $counter++;
    //         }
    //         return DataTables::of($enquiries)
    //         ->addColumn('check', function ($enquiry) {
    //             return '<input type="checkbox" name="ids[]" value="' . $enquiry->id . '" class="checkbox row-checkbox">';
    //         })

    //         ->addColumn('name', function ($enquiry) {
    //             return '<span class="pt-10 text-xs font-bold text-secondary">' . $enquiry->name ?? '-' . '</span>';
    //         })
    //         ->addColumn('agency', function ($enquiry) {
    //             if ($enquiry->agency) {
    //             return '<a href="' . route('dashboard.agency.show', $enquiry->agency->id) . '" class="text-primary hover:underline">' . $enquiry->agency->agency_name . '</a>';
    //             } else {
    //             return '-';
    //             }
    //         })
    //         ->addColumn('agent', function ($enquiry) {
    //             if ($enquiry->agent) {
    //             return '<a href="' . route('dashboard.agency.agent.show', ['agency' => $enquiry->agent->agency_id, 'agent' => $enquiry->agent->id]) . '" class="text-primary hover:underline">' . $enquiry->agent->name . '</a>';
    //             } else {
    //             return '-';
    //             }
    //         })
    //         ->addColumn('property', function ($enquiry) {
    //             if ($enquiry->property) {
    //             return '<a href="' . route('dashboard.listing.show', $enquiry->property->id) . '" class="text-primary hover:underline">' . $enquiry->property->title . '</a>';
    //             } else {
    //             return '-';
    //             }
    //         })
    //         ->addColumn('phone', function ($enquiry) {
    //             return '<span class="pt-10 text-sm text-black font-bold">' . $enquiry->phone . '</span>';
    //         })
    //         ->addColumn('email', function ($enquiry) {
    //             return '<span class="pt-10 text-xs font-bold text-black">' . $enquiry->email . '</span>';
    //         })
    //         ->addColumn('subject', function ($enquiry) {
    //             return '<span class="pt-10 text-xs font-bold text-primary">' . $enquiry->subject . '</span>';
    //         })
    //         ->addColumn('except', function ($enquiry) {
    //             return '<span class="pt-10 text-sm text-black font-bold w-[30%]">' . $enquiry->except . '</span>';
    //         })
    //         ->addColumn('created_at', function ($enquiry) {
    //             return '<span class="pt-10 text-xs font-bold text-primary">' . $enquiry->created_at . '</span>';
    //         })
    //         ->addColumn('action', function ($enquiry) {
    //             return '
    //             <div class="flex justify-end gap-2">
    //                 <a href="' . route('dashboard.enquiry.show', $enquiry->id) . '" class="text-white">
    //                 <i class="bx bx-show-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
    //                 </a>
    //                 <a href="' . route('dashboard.enquiry.delete', $enquiry->id) . '" class="text-white">
    //                 <i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
    //                 </a>
    //             </div>';
    //         })
    //         ->addIndexColumn()
    //         ->rawColumns(['check', 'name', 'agency', 'agent', 'property', 'phone', 'email', 'subject', 'except', 'created_at', 'action'])
    //         ->make(true);
    //     }
    // }

    public function fetch(Request $request)
{
    if ($request->ajax()) {
        $enquiries = Enquiries::with(['agency', 'agent', 'property'])
                        ->whereNull('agency_id') // 👈 Filter only enquiries from Contact Page
                        ->orderBy('id', 'desc')
                        ->get();

        $counter = 1;
        foreach ($enquiries as $enquiry) {
            $enquiry->counter = $counter++;
        }

        return DataTables::of($enquiries)
            ->addColumn('check', function ($enquiry) {
                return '<input type="checkbox" name="ids[]" value="' . $enquiry->id . '" class="checkbox row-checkbox">';
            })
            ->addColumn('name', function ($enquiry) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . ($enquiry->name ?? '-') . '</span>';
            })
            ->addColumn('agency', function ($enquiry) {
                if ($enquiry->agency) {
                    return '<a href="' . route('dashboard.agency.show', $enquiry->agency->id) . '" class="text-primary hover:underline">' . $enquiry->agency->agency_name . '</a>';
                } else {
                    return '-';
                }
            })
            ->addColumn('agent', function ($enquiry) {
                if ($enquiry->agent) {
                    return '<a href="' . route('dashboard.agency.agent.show', ['agency' => $enquiry->agent->agency_id, 'agent' => $enquiry->agent->id]) . '" class="text-primary hover:underline">' . $enquiry->agent->name . '</a>';
                } else {
                    return '-';
                }
            })
            ->addColumn('property', function ($enquiry) {
                if ($enquiry->property) {
                    return '<a href="' . route('dashboard.listing.show', $enquiry->property->id) . '" class="text-primary hover:underline">' . $enquiry->property->title . '</a>';
                } else {
                    return '-';
                }
            })
            ->addColumn('phone', function ($enquiry) {
                return '<span class="pt-10 text-sm text-black font-bold">' . $enquiry->phone . '</span>';
            })
            ->addColumn('email', function ($enquiry) {
                return '<span class="pt-10 text-xs font-bold text-black">' . $enquiry->email . '</span>';
            })
            ->addColumn('subject', function ($enquiry) {
                return '<span class="pt-10 text-xs font-bold text-primary">' . $enquiry->subject . '</span>';
            })
            ->addColumn('except', function ($enquiry) {
                return '<span class="pt-10 text-sm text-black font-bold w-[30%]">' . $enquiry->except . '</span>';
            })
            ->addColumn('created_at', function ($enquiry) {
                return '<span class="pt-10 text-xs font-bold text-primary">' . $enquiry->created_at->format('d-m-Y') . '</span>'; // 👈 Date format thoda readable
            })
            ->addColumn('action', function ($enquiry) {
                return '
                <div class="flex justify-end gap-2">
                    <a href="' . route('dashboard.enquiry.show', $enquiry->id) . '" class="text-white">
                        <i class="bx bx-show-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                    <a href="' . route('dashboard.enquiry.delete', $enquiry->id) . '" class="text-white">
                        <i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                </div>';
            })
            ->addIndexColumn()
            ->rawColumns(['check', 'name', 'agency', 'agent', 'property', 'phone', 'email', 'subject', 'except', 'created_at', 'action'])
            ->make(true);
    }
}

}
