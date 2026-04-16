@extends('admin.layouts.app')
@section('title', 'Edit SEO - ' . $seoPage->page_name)
@section('admin.content')

<section class="flex justify-between items-center">
    <div class="flex gap-2 items-center">
        <a href="{{ route('admin.seo.index') }}">
            <i class="bx bx-arrow-back text-3xl text-[#575757]"></i>
        </a>
        <h1 class="text-3xl font-semibold text-[#575757]">Edit SEO - {{ $seoPage->page_name }}</h1>
    </div>
    <button form="seo-form" class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Update</button>
</section>

<section class="mt-8">
    <div class="bg-white rounded-lg p-10">
        <form id="seo-form" action="{{ route('admin.seo.update', $seoPage->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="w-full p-4 bg-[#F2F2F2] h-[99px]">
                <label for="seo_title" class="text-base font-semibold text-[#575757]">SEO Title</label>
                <input id="seo_title" name="seo_title" type="text" placeholder="Add SEO title here"
                    class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]"
                    value="{{ old('seo_title', $seoPage->seo_title) }}">
            </div>
            @error('seo_title')
                <span class="text-red-500">{{ $message }}</span>
            @enderror

            <div class="w-full p-4 bg-[#F2F2F2] h-[161px] mt-4">
                <label for="meta_description" class="text-base font-semibold text-[#575757]">Meta Description</label>
                <textarea name="meta_description" id="meta_description" cols="30" rows="4" placeholder="Add meta description here" 
                    class="w-full mt-2 text-[#575757] font-normal focus:outline-none focus:-transparent placeholder-gray-400 bg-[#F2F2F2]">{{ old('meta_description', $seoPage->meta_description) }}</textarea>
            </div>
            @error('meta_description')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </form>
    </div>
</section>

@endsection