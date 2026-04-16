@extends('admin.layouts.app')
@section('title', 'SEO Management')
@section('admin.content')

<section class="flex justify-between items-center">
    <h1 class="text-3xl font-semibold text-[#575757]">SEO Management</h1>
    <a href="{{ route('admin.seo.create') }}" class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover text-white rounded-lg">Add New Page</a>
</section>

<section class="mt-8">
    <div class="bg-white rounded-lg p-6">
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-2 text-left">Page Name</th>
                        <th class="px-4 py-2 text-left">SEO Title</th>
                        <th class="px-4 py-2 text-left">Meta Description</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($seoPages as $page)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $page->page_name }}</td>
                        <td class="px-4 py-2">{{ $page->seo_title ?: 'Not set' }}</td>
                        <td class="px-4 py-2">{{ Str::limit($page->meta_description, 50) ?: 'Not set' }}</td>
                        <td class="px-4 py-2">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.seo.edit', $page->id) }}" class="bg-primary text-white px-4 py-2 rounded">Edit</a>
                                <form action="{{ route('admin.seo.destroy', $page->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this SEO page?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection