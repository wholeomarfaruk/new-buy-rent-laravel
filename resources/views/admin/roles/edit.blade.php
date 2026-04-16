@extends('admin.layouts.app')
@section('title', 'Admin - Edit Role')
@section('admin.content')

<section>
    <div class="flex gap-2 items-center">
        <a href="{{ route('admin.roles') }}">
            <i class="bx bx-arrow-back text-4xl text-[#575757]"></i>
        </a>
        <h1 class="text-[#575757] text-4xl font-semibold">Edit Role</h1>
    </div>
</section>

<section class="mt-12">
    <form action="{{ route('admin.roles.update', ['id' => $role->id]) }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm max-w-4xl mx-auto">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Enter Role Name" required>
                @error('name')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit"
                    class="px-8 py-4 text-white bg-primary hover:bg-primaryHover rounded-lg font-semibold text-[18px]">
                Update Role
            </button>
        </div>
    </form>
</section>

@endsection


