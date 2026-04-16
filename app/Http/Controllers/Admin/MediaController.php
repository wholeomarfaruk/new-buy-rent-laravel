<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use App\Models\SeoPage;
// use Auth;

class MediaController extends Controller
{
   

    public function store(Request $request)
    {
        $validated = $request->validate([

             'short_title' => 'required|string|max:255',
              'arabic_short_title' => 'required|string|max:255',
               'somali_short_title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:media,slug',

            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'short_description' => 'required|string|max:255',
            'content' => 'required|string',
            'arabic_short_description' => 'nullable|string|max:255',
            'arabic_content' => 'nullable|string',
            'somali_short_description' => 'nullable|string|max:255',
            'somali_content' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);


        // Image Upload
        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/media'), $filename);
            $validated['image'] = $filename;
        }

        $validated['date'] = now();

        $validated['publisher_name'] = auth()->user()->name;

        Media::create($validated);

        return redirect()->route('admin.media-blog.index')->with('success', 'Media Blog created successfully!');
    }

     public function index()
    { 
        $mediaBlogs = Media::all();
        return view('admin.media.index', compact('mediaBlogs'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function edit($id)
    {
        $media = Media::findOrFail($id);
        return view('admin.media.edit', compact('media'));
    }

   public function update(Request $request, $id)
{
    $media = Media::findOrFail($id);

     $request->validate([
                     'short_title' => 'required|string|max:255',
              'arabic_short_title' => 'required|string|max:255',
               'somali_short_title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:media,slug,' . $id,

            'short_description' => 'required|string|max:255',
            'content' => 'required|string',
            'arabic_short_description' => 'nullable|string|max:255',
            'arabic_content' => 'nullable|string',
            'somali_short_description' => 'nullable|string|max:255',
            'somali_content' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);

    $data = [
        'short_title' => $request->short_title,
        'arabic_short_title' => $request->arabic_short_title,
        'somali_short_title' => $request->somali_short_title,
        'slug' => $request->slug,

        'short_description' => $request->short_description,
        'content' => $request->content,
        'arabic_short_description' => $request->arabic_short_description,
        'arabic_content' => $request->arabic_content,
        'somali_short_description' => $request->somali_short_description,
        'somali_content' => $request->somali_content,
        'somali_short_title' => $request->somali_short_title,
        'publisher_name' => auth()->user()->name,
        'date' => now(),
        'seo_title' => $request->seo_title,
        'meta_description' => $request->meta_description,
       
    ];
    if ($request->hasFile('image')) {
        $filename = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/media'), $filename);
        $data['image'] = $filename;
    }

    $media->update($data);

    return redirect()->route('admin.media-blog.index')->with('success', 'Media updated successfully.');
}


    public function destroy($id)
    {
        $media = Media::findOrFail($id);
        $media->delete();
        return redirect()->route('admin.media-blog.index')->with('success', 'Media deleted successfully.');
    }

    public function show($slug)
    {
        // Try to find by slug first, then by ID for backward compatibility
        $media = Media::where('slug', $slug)->first();
        if (!$media && is_numeric($slug)) {
            $media = Media::findOrFail($slug);
        }
        if (!$media) {
            abort(404);
        }
        $mediaBlogs = Media::all();
        return view('pages.media-center.show', compact('media','mediaBlogs'));
    }

public function frontendIndex(Request $request)
{
    $media = Media::latest()->paginate(10); // adjust per page

    if ($request->ajax()) {
        $view = view('components.media-card', compact('media'))->render();
        return response()->json([
            'html' => $view,
            'hasMorePages' => $media->hasMorePages()
        ]);
    }

    $website = \App\Models\Website::all();
    $seo = SeoPage::where('page_key', 'media')->first();
    return view('pages.media-center.index', compact('media', 'website', 'seo'));
}


         public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        Media::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Media deleted successfully']);
    }


}
