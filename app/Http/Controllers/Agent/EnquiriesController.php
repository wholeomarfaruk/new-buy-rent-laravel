<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiries;
use Yajra\DataTables\DataTables;
class EnquiriesController extends Controller
{
      public function index() {
        $agent = auth()->user()->agent;
        $agent_id = $agent->id;
        $enquiries = Enquiries::where('agent_id', $agent_id)->orderBy('id','desc')->paginate(10);
        return view('agent.enquiries',compact('enquiries'));
    }
      public function show($id)
      {
          $enquiry = Enquiries::findOrFail($id);
          return view('agent.enquiries.show', compact('enquiry'));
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
    public function fetch(Request $request)
    {
        $agent = auth()->user()->agent;
        $agent_id = $agent->id;
        if ($request->ajax()) {
            $agent = auth()->user()->agent;
            $agent_id = $agent->id;
            $enquiries = Enquiries::with(['agency', 'agent', 'property'])->where('agent_id', $agent_id)->orderBy('id', 'desc')->get();
            $counter = 1;

            foreach ($enquiries as $enquiry) {
            $enquiry->counter = $counter++;
            }
            return DataTables::of($enquiries)
            ->addColumn('check', function ($enquiry) {
                return '<input type="checkbox" name="ids[]" value="' . $enquiry->id . '" class="checkbox row-checkbox">';
            })

            ->addColumn('name', function ($enquiry) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . $enquiry->name ?? '-' . '</span>';
            })
            
            ->addColumn('property', function ($enquiry) {
                if ($enquiry->property) {
                return '<a href="' . route('property.detail', $enquiry->property->id) . '" class="text-primary hover:underline">' . $enquiry->property->title . '</a>';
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
                return '<span class="pt-10 text-xs font-bold text-primary">' . $enquiry->created_at . '</span>';
            })
            ->addColumn('action', function ($enquiry) {
                return '
                <div class="flex justify-end gap-2">
                    <a href="' . route('agent.enquiry.show', $enquiry->id) . '" class="text-white">
                    <i class="bx bx-show-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                    <a href="' . route('agent.enquiry.delete', $enquiry->id) . '" class="text-white">
                    <i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                </div>';
            })
            ->addIndexColumn()
            ->rawColumns(['check', 'name', 'property', 'phone', 'email', 'subject', 'except', 'created_at', 'action'])
            ->make(true);
        }
    }
}
