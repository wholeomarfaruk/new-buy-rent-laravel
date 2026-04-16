@extends('dashboard.layouts.app')
@section('title', 'Admin - Media Blog')
@section('dashboard.content')
<section>

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-[#575757] text-4xl font-semibold">Media Blog</h1>
        </div>
        <!-- <div>
            <a href="{{ route('rolesPerm.media-blog.create') }}" class="btn btn-primary">+ Add New Media</a>
        </div> -->
    </div>

    <div class="p-6 bg-white rounded-[6px] mt-12 mb-10">
        <div id="tab-all" class="tab-content-agency">
            <div class="flex justify-between">
              
                    <div class="flex gap-5 items-center">
                        <!-- <h1 class="text-[#575757] text-[20px] font-semibold">Media Blog</h1> -->
                        
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('rolesPerm.media-blog.create') }}" style="border: 2px solid;color: #3F51B5 !important;border-radius: 5px;display: flex;font-size: 16px;font-weight: 700;" >
                            <button class="w-[110px] h-9" style="font-size:14px">
                                + Add Media
                            </button>
                        </a>
                    <button
                    class="w-[118px] h-[44px] text-sm font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg"
                    id="bulk-delete">Bulk Delete</button>
                        
                    </div>
                
            </div>

            <div class="xl:col-span-8 col-span-12 mt-7">
                <div class="overflow-x-auto scroll-bar mt-14">
                    <table class="w-full min-w-[1150px]" id="mediaBlogTable">
                        <thead>
                            <tr>
                                <th class="text-left text-xs font-medium text-black opacity-50">
                            <input type="checkbox" class="w-3 h-3">
                        </th>
                                <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                                <th class="text-left text-xs font-medium text-black opacity-50">IMAGE</th>
                                <th class="text-left text-xs font-medium text-black opacity-50">TITLE</th>
                                <th class="text-left text-xs font-medium text-black opacity-50">DATE</th>
                                <th class="text-right text-xs font-medium text-black opacity-50 px-3 py-4 text-gray-900 bg-gray-100/75 font-semibold text-left dark:text-gray-50 dark:bg-gray-700/25 dt-orderable-none">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mediaBlogs as $media)
                            <tr>
                                <td class="pt-10 text-xs font-bold text-secondary">
                                <input type="checkbox" class="w-3 h-4 row-checkbox" id="chk-{{ $media->id }}"
                                    name="selected[]" value="{{ $media->id }}">
                            </td>
                            <td class="dt-type-numeric p-3 sorting_1"><span class="pt-10 text-xs font-bold text-secondary">{{ $media->id }}</span></td>
                            
                                <td>
                                    <img src="{{ asset('uploads/media/' . $media->image) }}" alt="Media Image" style="width:80px;" class=" object-cover rounded">
                                </td>
                                <td class="p-3"><span class="pt-10 text-xs font-bold text-primary">{{ $media->short_description }}</span></td>
                                <td class="p-3"><span class="pt-10  text-sm text-black font-bold">{{ $media->created_at->format('d-m-Y') }}</span></td>
                                
                                <td class="p-3">
                                    <div class="flex  text-white  justify-end gap-2">
                                        <a href="{{ route('rolesPerm.media-blog.edit', $media->id) }}" class=" text-white">
                                             <i class='bx bx bxs-pencil  text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg'></i>
                                        </a>
                                        <form action="{{ route('rolesPerm.media-blog.destroy', $media->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure?')" class="text-white"> <i class='bx bx-trash-alt text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg'></i></button>
                                        </form>
                                        <!-- <button onclick="deleteItem(10)" class="">
                                            Delete
                                        </button> -->
                                    </div>
                                </td>

                                
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($mediaBlogs->isEmpty())
                        <p class="text-center text-gray-500 mt-5">No Media Blog entries found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
