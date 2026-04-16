@extends('admin.layouts.app')
@section('title', 'Add New Media Blog')
@section('admin.content')
<section>

    <div class="flex justify-between items-center">
        <div class="flex gap-2 items-center">
            <a href="{{ route('admin.media-blog.index') }}">
                <i class="bx bx-arrow-back text-3xl text-[#575757]"></i>
            </a>
            <h1 class="text-[#575757] text-4xl font-semibold">Add Media  </h1>
        </div>
        <div>
            <!-- <a href="{{ route('admin.media-blog.index') }}" class="btn btn-secondary">← Back to Media List</a> -->
        </div>
    </div>

    <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
        <form action="{{ route('admin.media-blog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf


             <section class="flex justify-between items-center">
        <div class="flex gap-2 items-center">
            
            <h1 class="text-3xl font-semibold text-[#575757]">Add Media</h1>
        </div>
        <button id="submit-form"
            class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Save</button>
        </section>
        <section class="mt-10">
             <div class="grid grid-cols-12 gap-8">
                <div class="col-span-8">
                    <div id="topbanerimgpreview"
            style=" ">
            <img src=""
                alt="">

            <div class="status"></div>
        </div>
    <div class="rounded-lg p-10 bg-white w-[100%]">
        <div class="p-4 bg-[#F2F2F2]  h-[280px]">

            <div class="border-2 border-dashed border-[#d3d3d3] py-10 justify-center w-full flex flex-col items-center rounded-xl mt-6 bg-white">
                <label for="image" class="cursor-pointer flex justify-center items-center w-[174px] h-[49px] bg-primary text-white rounded-lg">
                    Upload Image
                </label>
                <input type="file" id="image" name="image" style="display: none;" accept="image/png, image/jpeg, image/jpg">
                <p class="mt-3">Click here to change the banner image on home</p>
                <p class="mt-2">Sizes: 1440px x 336px & supports png, jpg, mp4</p>
            </div>
        </div>
        </div>
    </div>
</div>
<script>
    $('#image').change(function(e) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#topbanerimgpreview img').attr('src', e.target.result);
            $('#topbanerimgpreview').show();
        };
        reader.readAsDataURL(this.files[0]);
    });
</script>

</section>
        <section class="mt-20">
            <div class="grid grid-cols-12 gap-8">
                <div class="col-span-8">

                    


                    {{-- title and description starts --}}

                    <div class="rounded-lg p-10  bg-white">
                        


                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px]">
                            <label for="short_title" class="text-base font-semibold text-[#575757]">Title <span
                                    class="text-red-500">*</span></label>
                            <input id="short_title" name="short_title" type="text" placeholder="Add title here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('short_title') }}" required>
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
                                value="{{ old('arabic_short_title') }}" required>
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
                                value="{{ old('somali_short_title') }}" required>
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
                                value="{{ old('slug') }}" required>
                        </div>
                        @error('slug')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="short description" class="text-base font-semibold text-[#575757]">Short Description <span
                                    class="text-red-500">*</span></label>
                            <input id="short_description" name="short_description" type="text" placeholder="Add listing short description here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('short_description') }}" required>
                        </div>
                        @error('short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="arabic_title" class="text-base font-semibold text-[#575757]">Arabic Short Description <span
                                    class="text-red-500">*</span></label>
                            <input id="arabic_short_description" name="arabic_short_description" type="text"
                                placeholder="Add media arabic short description here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('arabic_short_description') }}" required>
                        </div>
                        @error('arabic_short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="somali_short_description" class="text-base font-semibold text-[#575757]">Somali Short Description <span
                                    class="text-red-500">*</span></label>
                            <input id="somali_short_description" name="somali_short_description" type="text"
                                placeholder="Add media somali short description here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('somali_short_description') }}" required>
                        </div>
                        @error('somali_short_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        
                        
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="content" class="text-base font-semibold text-[#575757]">Content <span class="text-red-500">*</span></label>
                            <x-quill-editor id="content" name="content"
                                placeholder="Please type the media content ..." value="{!! old('content') !!}"
                                required />
                        </div>
                        @error('content')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                        <div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="arabic_description" class="text-base font-semibold text-[#575757]">Arabic Content <span class="text-red-500">*</span></label>
                            <x-quill-editor id="arabic_content" name="arabic_content"
                                placeholder="Please type the media arabic content ..."
                                value="{!! old('arabic_content') !!}" required />
                        </div>
                        @error('arabic_content')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <div class="w-full p-4 bg-[#F2F2F2]  h-[280px] mt-4">
                            <label for="somali_content" class="text-base font-semibold text-[#575757]">Somali content <span class="text-red-500">*</span></label>
                            <x-quill-editor id="somali_content" name="somali_content"
                                placeholder="Please type the media somali content ..."
                                value="{!! old('somali_content') !!}" required />
                        </div>
                        @error('somali_content')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <div class="w-full p-4 bg-[#F2F2F2]  h-[99px] mt-4">
                            <label for="seo_title" class="text-base font-semibold text-[#575757]">SEO Title</label>
                            <input id="seo_title" name="seo_title" type="text" placeholder="Add SEO title here"
                                class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                                value="{{ old('seo_title') }}">
                        </div>
                        @error('seo_title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror

                        <div class="w-full p-4 bg-[#F2F2F2]  h-[161px] mt-4">
                            <label for="meta_description" class="text-base font-semibold text-[#575757]">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" cols="30" rows="4" placeholder="Add meta description here" class="w-full mt-2 text-[#575757] font-normal -none  focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]">{{ old('meta_description') }}</textarea>
                        </div>
                        @error('meta_description')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </section>
        </form>
    </div>

</section>
@endsection
