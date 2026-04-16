<?php

namespace App\Http\Controllers\Roles;
use App\Http\Controllers\Controller; 
use App\Models\Slider;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerSliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        $middleBanner = Banner::where('type', 'middle_banner')->first();
        $joinUsBanner = Banner::where('type', 'join_us_banner')->first();

        return view('dashboard.banner_slider.index', compact('sliders', 'middleBanner', 'joinUsBanner'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sliders.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'sliders.*.title' => 'nullable|string',
            'sliders.*.description' => 'nullable|string',
            'middle_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'join_us_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // 🔄 Save sliders
        if ($request->has('sliders')) {
            foreach ($request->sliders as $sliderInput) {
                if (isset($sliderInput['image'])) {
                    $image = $sliderInput['image'];
                    $imageName = time().'_'.$image->getClientOriginalName();
                    $image->move(public_path('images/sliders'), $imageName);
                    Slider::create([
                        'image_path' => 'images/sliders/'.$imageName,
                        'title' => $sliderInput['title'] ?? '',
                        'description' => $sliderInput['description'] ?? '',
                    ]);
                }
            }
        }

        if ($request->hasFile('middle_banner')) {
    $image = $request->file('middle_banner');
    $imageName = time().'_'.$image->getClientOriginalName();
    $image->move(public_path('images/banners'), $imageName);

    Banner::updateOrCreate(
        ['type' => 'middle_banner'],
        ['image_path' => 'images/banners/'.$imageName]
    );
}

if ($request->hasFile('join_us_banner')) {
    $image = $request->file('join_us_banner');
    $imageName = time().'_'.$image->getClientOriginalName();
    $image->move(public_path('images/banners'), $imageName);

    Banner::updateOrCreate(
        ['type' => 'join_us_banner'],
        ['image_path' => 'images/banners/'.$imageName]
    );
}
        return redirect()->back()->with('success', 'All data saved successfully.');
    }

    public function destroy($id)
{
    $slider = Slider::findOrFail($id);

    // Delete the image from public folder
    if ($slider->image_path && file_exists(public_path($slider->image_path))) {
        unlink(public_path($slider->image_path));
    }

    $slider->delete();

    return redirect()->back()->with('success', 'Slider deleted successfully.');
}

}

