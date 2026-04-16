@extends('admin.layouts.app')
@section('title', 'Edit Media Blog')
@section('admin.content')
<section>

    <div class="flex justify-between items-center">

    
        <div class="flex gap-2 items-center">
        <a href="{{ route('admin.media-blog.index') }}">
            <i class="bx bx-arrow-back text-[30px]"></i>
        </a>
        <h1 class="text-[#575757] text-4xl font-semibold">Edit Media  </h1>
        </div>
        <div>
            <!-- <a href="{{ route('admin.media-blog.index') }}" class="btn btn-secondary">← Back to Media List</a> -->
        </div>
    </div>

    <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
        <form action="{{ route('admin.media-blog.update', $media->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

           

            {{-- New Image --}}

            <section class="flex justify-between items-center">
        <div class="flex gap-2 items-center">
            
            <h1 class="text-3xl font-semibold text-[#575757]">Edit Media</h1>
        </div>
        <button id="submit-form"
            class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Update</button>
        </section>

            <div class="rounded-lg p-10 bg-white mt-4 w-[80%]">
    <div class="p-4 bg-[#F2F2F2] h-[480px]">
        <h1 class="text-base text-[#575757] font-semibold">Media Picture</h1>

        <div class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
            
            <div id="middleimgpreview">
                <img id="previewImage" src="{{ asset('uploads/media/' . $media->image) }}" style="width: 100px;" class="object-cover rounded mb-4" alt="Current Image">
                <div class="status"></div>
            </div>

            <input type="file" id="imageUpload-middle" name="image" style="display: none;" accept="image/png, image/jpeg, image/jpg">

            <label for="imageUpload-middle" class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                Upload Image
            </label>

            <p class="mt-3">Click here to change the Media page</p>
            <p class="mt-2">supports png, jpg</p>

            <!-- 🟡 Filename display area -->
            <p id="selectedFileName" class="mt-2 text-sm text-green-700 font-semibold"></p>

            @error('image')
                <span class="text-red-600 text-sm">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

    <script>
        document.getElementById('imageUpload-middle').addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    // Set image preview
                    document.getElementById('previewImage').src = e.target.result;

                    // Show filename
                    document.getElementById('selectedFileName').textContent = 'Selected file: ' + file.name;
                };

                reader.readAsDataURL(file);
            }
        });
    </script>


      <div class="w-full p-4 bg-[#F2F2F2]  h-[99px]">
                            <label for="short_title" class="text-base font-semibold text-[#575757]">Title <span
                                    class="text-red-500">*</span></label>
                            <input id="short_title" name="short_title" type="text" placeholder="Add title here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('short_title', $media->short_title) }}" required>
                        </div>
                        @error('short_title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="arabic_short_title" class="text-base font-semibold text-[#575757]">Arabic Title <span
                                    class="text-red-500">*</span></label>
                            <input id="arabic_short_title" name="arabic_short_title" type="text"
                                placeholder="Add arabic tite here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('arabic_short_title', $media->arabic_short_title) }}" required>
                        </div>
                        @error('arabic_short_title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="somali_short_title" class="text-base font-semibold text-[#575757]">Somali Title <span
                                    class="text-red-500">*</span></label>
                            <input id="somali_short_title" name="somali_short_title" type="text"
                                placeholder="Add somali title here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('somali_short_title', $media->somali_short_title) }}" required>
                        </div>
                        @error('somali_short_title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="slug" class="text-base font-semibold text-[#575757]">Slug <span
                                    class="text-red-500">*</span></label>
                            <input id="slug" name="slug" type="text"
                                placeholder="blog-slug-url"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('slug', $media->slug) }}" required>
                        </div>
                        @error('slug')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

            {{-- Short Title --}}
            <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="short description" class="text-base font-semibold text-[#575757]">Short Description <span
                                    class="text-red-500">*</span></label>
                            <input id="short_description" name="short_description" type="text" placeholder="Add short description here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('short_description', $media->short_description) }}" required>
                        </div>
                        @error('short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

            <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                <label for="somali_short_description" class="text-base font-semibold text-[#575757]">Arabic Short Description <span
                        class="text-red-500">*</span></label>
                <input id="arabic_short_description" name="arabic_short_description" type="text"
                    placeholder="Add arabic short description here"
                    class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                    value="{{ old('arabic_short_description', $media->arabic_short_description) }}" required>
                     @error('arabic_short_description')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            

            {{-- Description --}}
            <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="somali_short_description" class="text-base font-semibold text-[#575757]">Somali Short Description <span
                                    class="text-red-500">*</span></label>
                            <input id="somali_short_description" name="somali_short_description" type="text"
                                placeholder="Add somali short description here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('somali_short_description', $media->somali_short_description) }}" required>
                        </div>
                        @error('somali_short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
            {{-- Arabic Short Title --}}
<div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="content" class="text-base font-semibold text-[#575757]">Content <span class="text-red-500">*</span></label>
                            <x-quill-editor id="content" name="content"
                                placeholder="Please type the media content ..." value="{!! old('content', $media->content) !!}"
                                required />
                        </div>

<div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="arabic_description" class="text-base font-semibold text-[#575757]">Arabic Content <span class="text-red-500">*</span></label>
                            <x-quill-editor id="arabic_content" name="arabic_content"
                                placeholder="Please type the media arabic content ..."
                                value="{!! old('arabic_content', $media->arabic_content) !!}" required />
                        </div>
                        @error('arabic_content')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="somali_content" class="text-base font-semibold text-[#575757]">Somali content <span class="text-red-500">*</span></label>
                            <x-quill-editor id="somali_content" name="somali_content"
                                placeholder="Please type the media somali content ..."
                                value="{!! old('somali_content', $media->somali_content) !!}" required />
                        </div>
                        @error('somali_content')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

            <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                <label for="seo_title" class="text-base font-semibold text-[#575757]">SEO Title</label>
                <input id="seo_title" name="seo_title" type="text" placeholder="Add SEO title here"
                    class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                    value="{{ old('seo_title', $media->seo_title) }}">
            </div>
            @error('seo_title')
                <span class="text-red-500">{{ $message }}</span>
            @enderror

            <div class="w-full p-4 bg-[#F2F2F2]  h-[161px] mt-4">
                <label for="meta_description" class="text-base font-semibold text-[#575757]">Meta Description</label>
                <textarea name="meta_description" id="meta_description" cols="30" rows="4" placeholder="Add meta description here" class="w-full mt-2 text-[#575757] font-normal -none  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]">{{ old('meta_description', $media->meta_description) }}</textarea>
            </div>
            @error('meta_description')
                <span class="text-red-500">{{ $message }}</span>
            @enderror

            <div class="flex justify-end">
                <!-- <button type="submit" class="btn btn-primary">Update Media Blog</button> -->
            </div>

        </form>
    </div>

</section>
@endsection
