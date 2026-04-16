<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use App\Models\Website;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function updateImage(Request $request, $id)
    {
        $websiteImage = Website::find($id);

        if (!$websiteImage) {
            return response()->json(['status' => false, 'message' => 'Image not found'], 404);
        }

        if ($websiteImage->type != "image") {
            return response()->json(['status' => false, 'message' => 'This input field is not for images'], 400);
        }


        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = public_path("uploads/contents/images/");

           
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

         
            if ($websiteImage->value && file_exists(public_path($websiteImage->value))) {
                unlink(public_path($websiteImage->value));
            }

            $name = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($path, $name);
            $rename = "uploads/contents/images/" . $name; 

            $websiteImage->value = $rename;
            $websiteImage->save();

            return response()->json([
                'status' => true,
                'message' => 'Image uploaded successfully',
                'image_url' => asset($rename)
            ]);
        }

        return response()->json(['status' => false, 'message' => 'No file uploaded'], 400);
    }
   public function updateImages(Request $request, $id)
    {
        $website = Website::findOrFail($id);

        $data = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . $image->getClientOriginalName(); // unique name
                $destinationPath = public_path('uploads/contents/images');
                $image->move($destinationPath, $imageName); // Move image directly to public/uploads/contents/images

                $data[] = [
                    'image' => 'uploads/contents/images/' . $imageName,
                    'text' => $request->texts[$index] ?? ''
                ];
            }
        }



        $website->value = json_encode($data);
        $website->save();

        return redirect()->back()->with('success', 'Images and texts updated successfully!');
    }



    public function deleteImage(Request $request, $id)
    {
        $websiteImage = Website::find($id);

        if (!$websiteImage) {
            return response()->json(['status' => false, 'message' => 'Image not found'], 404);
        }

        if ($websiteImage->type != "image") {
            return response()->json(['status' => false, 'message' => 'This input field is not for images'], 400);
        }

      
        if ($websiteImage->value && file_exists(public_path($websiteImage->value))) {
            unlink(public_path($websiteImage->value));
        }

       
        $websiteImage->value = "";
        $websiteImage->save();

        return response()->json([
            'status' => true,
            'message' => 'Image deleted successfully'
        ]);
    }
    public function deleteImages(Request $request, $group)
    {
        $websiteImages = Website::where('group', $group)->where('type', 'image')->get();
        return $request->all();
        if ($websiteImages->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No images found to delete'
            ]);
        }

        foreach ($websiteImages as $websiteImage) {
            if ($websiteImage->value && $request->file('image')) {
                unlink(public_path($websiteImage->value));
            }

            
            $websiteImage->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Images deleted successfully'
        ]);
    }

}
