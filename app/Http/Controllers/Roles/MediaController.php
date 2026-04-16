<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
// use Auth;

class MediaController extends Controller
{
   

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'short_description' => 'required|string|max:255',
            'content' => 'required|string',
            'arabic_short_description' => 'nullable|string|max:255',
            'arabic_content' => 'nullable|string',
            'somali_short_description' => 'nullable|string|max:255',
            'somali_content' => 'nullable|string',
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

        return redirect()->route('dashboard.media-blog.index')->with('success', 'Media Blog created successfully!');
    }

     public function index()
    { 
        $mediaBlogs = Media::all();
        return view('dashboard.media.index', compact('mediaBlogs'));
    }

    public function create()
    {
        return view('dashboard.media.create');
    }

    public function edit($id)
    {
        $media = Media::findOrFail($id);
        return view('dashboard.media.edit', compact('media'));
    }

   public function update(Request $request, $id)
{
    $media = Media::findOrFail($id);

     $request->validate([
            'short_description' => 'required|string|max:255',
            'content' => 'required|string',
            'arabic_short_description' => 'nullable|string|max:255',
            'arabic_content' => 'nullable|string',
            'somali_short_description' => 'nullable|string|max:255',
            'somali_content' => 'nullable|string',
        ]);

    $data = [
        'short_description' => $request->short_description,
        'content' => $request->content,
        'arabic_short_description' => $request->arabic_short_description,
        'arabic_content' => $request->arabic_content,
        'somali_short_description' => $request->somali_short_description,
        'somali_content' => $request->somali_content,
        'somali_short_title' => $request->somali_short_title,
        'publisher_name' => auth()->user()->name,
        'date' => now(),
       
    ];
    if ($request->hasFile('image')) {
        $filename = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/media'), $filename);
        $data['image'] = $filename;
    }

    $media->update($data);

    return redirect()->route('dashboard.media-blog.index')->with('success', 'Media updated successfully.');
}


    public function destroy($id)
    {
        $media = Media::findOrFail($id);
        $media->delete();
        return redirect()->route('dashboard.media-blog.index')->with('success', 'Media deleted successfully.');
    }

    public function show($id)
    {
        $media = Media::findOrFail($id);
        $mediaBlogs = Media::all();
        return view('pages.media-center.show', compact('media','mediaBlogs'));
    }

    public function frontendIndex()
    {
        $media = Media::latest()->get();
       
        return view('pages.media-center.index', compact('media'));
    }
}
