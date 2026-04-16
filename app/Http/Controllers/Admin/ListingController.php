<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\StaticDisapprovalNotification;

class ListingController extends Controller
{
    public function index () {
        return view('admin.listings.list');
    }

    public function fetch (Request $request, $filter1, $filter2) {


        if($request->ajax() && isset($filter1) && isset($filter2)) {
            if($filter1 == 'all' && $filter2 == 'all') {
                $properties = Property::latest()->get();
            } else if($filter1 == 'all' && $filter2 == 'for_sale') {
                $properties = Property::where('type', 'Sell')->latest()->get();
            } else if($filter1 == 'all' && $filter2 == 'for_rent') {
                $properties = Property::where('type', 'Rent')->latest()->get();
            } else if($filter1 == 'all' && $filter2 == 'featured') {
                $properties = Property::where('is_featured', '1')->latest()->get();
            }
            //Apporved Status
             else if($filter1 == 'approved' && $filter2 == 'all') {
                $properties = Property::where('status', PropertyStatus::APPROVED->value)->latest()->get();
            }  else if($filter1 == 'approved' && $filter2 == 'for_sale') {
                $properties = Property::where('status', PropertyStatus::APPROVED->value)->where('type', 'Sell')->latest()->get();
            } else if($filter1 == 'approved' && $filter2 == 'for_rent') {
                $properties = Property::where('status', PropertyStatus::APPROVED->value)->where('type', 'Rent')->latest()->get();
            } else if($filter1 == 'approved' && $filter2 == 'featured') {
                $properties = Property::where('status', PropertyStatus::APPROVED->value)->where('is_featured', '1')->latest()->get();
            }
             // disapproved Status
            else if($filter1 == 'disapproved' && $filter2 == 'all') {
                $properties = Property::where('status', PropertyStatus::DISAPPROVED->value)->latest()->get();
            }  else if($filter1 == 'disapproved' && $filter2 == 'for_sale') {
                $properties = Property::where('status', PropertyStatus::DISAPPROVED->value)->where('type', 'Sell')->latest()->get();
            } else if($filter1 == 'disapproved' && $filter2 == 'for_rent') {
                $properties = Property::where('status', PropertyStatus::DISAPPROVED->value)->where('type', 'Rent')->latest()->get();
            } else if($filter1 == 'disapproved' && $filter2 == 'featured') {
                $properties = Property::where('status', PropertyStatus::DISAPPROVED->value)->where('is_featured', '1')->latest()->get();
            }
             //Pending Status
            else if($filter1 == 'pending' && $filter2 == 'all') {
                $properties = Property::where('status', PropertyStatus::PENDING->value)->latest()->get();
            }else if($filter1 == 'pending' && $filter2 == 'for_sale') {
                $properties = Property::where('status', PropertyStatus::PENDING->value)->where('type', 'Sell')->latest()->get();
            } else if($filter1 == 'pending'&& $filter2 == 'for_rent') {
                $properties = Property::where('status', PropertyStatus::PENDING->value)->where('type','Rent')->latest()->get();
            }else if($filter1 == 'pending' && $filter2 == 'featured') {
                $properties = Property::where('status', PropertyStatus::PENDING->value)->where('is_featured','1')->latest()->get();
            }
             //disabled Status
            else if($filter1 == 'disabled' && $filter2 == 'all') {
                $properties = Property::where('status', PropertyStatus::DISABLED->value)->latest()->get();
            }else if($filter1 == 'disabled' && $filter2 == 'for_sale') {
                $properties = Property::where('status', PropertyStatus::DISABLED->value)->where('type', 'Sell')->latest()->get();
            } else if($filter1 == 'disabled' && $filter2 == 'for_rent') {
                $properties = Property::where('status', PropertyStatus::DISABLED->value)->where('type','Rent')->latest()->get();
            } else if($filter1 == 'disabled' && $filter2 == 'featured') {
                $properties = Property::where('status', PropertyStatus::DISABLED->value)->where('is_featured','1')->latest()->get();
            }
             //completed Status
            else if($filter1 == 'completed' && $filter2 == 'all') {
                $properties = Property::where('status', PropertyStatus::COMPLETED->value)->latest()->get();
            } else if($filter1 == 'completed' && $filter2 == 'for_sale') {
                $properties = Property::where('status', PropertyStatus::COMPLETED->value)->where('type', 'Sell')->latest()->get();
            } else if($filter1 == 'completed' && $filter2 == 'for_rent') {
                $properties = Property::where('status', PropertyStatus::COMPLETED->value)->where('type', 'Rent')->latest()->get();
            } else if($filter1 == 'completed' && $filter2 == 'featured') {
                $properties = Property::where('status', PropertyStatus::COMPLETED->value)->where('is_featured', '1')->latest()->get();
            }
            else {
                $properties = Property::latest()->get();
            }

            $counter = 1;
            foreach ($properties as $agency) {
                $agency->counter = $counter++;
            }
            // Sort collection by created_at descending
            $properties = $properties->sortByDesc('created_at');
            
            return DataTables::of($properties)
                ->addColumn('check', function ($property) {
                    return '<input type="checkbox" name="ids[]" value="' . $property->id . '" class="checkbox row-checkbox">';
                })
                ->addColumn('counter', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $property->counter ?? '-' . '</span>';
                })
                ->addColumn('image', function ($property) {
                    return '<img src="' . asset($property->images->first()?->path) . '" alt="Property Image" class="w-16 h-10 object-cover rounded-lg">';
                })
                ->addColumn('name', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $property->title ?? '-' . '</span>';
                })
                ->addColumn('agency', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->agency->agency_name ?? '-' . '</span>';
                })
                ->addColumn('promotion', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->is_featured ? 'Featured' : 'Normal' . '</span>';
                })
                ->addColumn('date', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($property->created_at, 'd-m-Y H:i') ?? '-' . '</span>';
                })
                ->addColumn('type', function ($property) {
                    if($property->type == 'Rent') {
                        return '<span class="inline-block px-7 py-1 text-xs text-purple-700 font-normal bg-purple-400 rounded-2xl">For Rent</span>';
                    } else if ($property->type == 'Sell') {
                        return '<span class="inline-block px-7 py-1 text-xs text-blue-700 font-normal bg-blue-400 rounded-2xl">For Sale</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-orange-700 font-normal bg-orange-400 rounded-2xl"></span>';
                    }
                })
                ->addColumn('category', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->category->name ?? '-' . '</span>';
                })
                ->addColumn('status', function ($property) {

                    if($property->status == PropertyStatus::APPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                    } else if ($property->status == PropertyStatus::DISAPPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 text-center font-normal bg-red-100 rounded-2xl"><i class="fa fa-info-circle text-blue-500 cursor-pointer" onclick="disapproved_resion(`'.$property->reason_of_disapproval.'`)"></i>
Disapproved</span>';
                    } else if ($property->status == PropertyStatus::DISABLED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs  text-red-500 font-normal bg-red-100 rounded-2xl">Disabled</span>';
                    }else if ($property->status == PropertyStatus::PENDING->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    } else if($property->status == PropertyStatus::COMPLETED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Completed</span>';
                    }else {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    }

                })
                ->addColumn('action', function ($property) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">

                             <a href="' . route('admin.listing.show', $property->id) . '" class="text-white">
                                <i class="bx bx-show-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                            </a>
                            <a href="#" onclick="deleteItem('.$property->id.')" class="text-white">
                                <i class="bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                            </a>

                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'image', 'name', 'agency', 'date', 'type', 'category', 'status', 'action'])
                ->make(true);
        }
    }

    public function show ($id) {
        try {
            $property = Property::findOrFail($id);
            return view('admin.listings.show', compact('property'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Property not found');
        }
    }

    public function update(Request $request, $id) {
    try {
        $property = Property::findOrFail($id);

        if ($request->status == 'disapprove') {
            $property->update([
                'status' => PropertyStatus::DISAPPROVED,
                'reason_of_disapproval' => $request->reason
            ]);

            if ($property->agent && $property->agent->email) {
                try {
                    Mail::to($property->agent->email)->send(new StaticDisapprovalNotification());
                } catch (\Exception $e) {
                    // Agar email fail ho jaye, log karo
                    Log::error('Failed to send disapproval email: ' . $e->getMessage());
                }


            }

            return redirect()->route('admin.listings')->with('success', 'Listing request disapproved successfully.');
        } elseif ($request->status == 'approve') {
            // if ($property?->agent->status == 0) {
            //     return redirect()->back()->with('error', 'Agent is disabled.');
            // } elseif (!$property->agent) {
            //     return redirect()->back()->with('error', 'Agent not found.');
            // }
            $property->update(['status' => PropertyStatus::APPROVED]);
            return redirect()->route('admin.listings')->with('success', 'Listing request approved successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update the status.');
        }
    } catch (\Exception $e) {
        Log::error('Error updating property listing: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Listing request not found.');
    }
}


    public function singleDelete($id) {
        try {
            $property = Property::findOrFail($id);
            $property->delete();
            return response()->json(['success' => 'Property deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Property not found.']);
        }
    }
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        Property::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Properties deleted successfully']);
    }

}
