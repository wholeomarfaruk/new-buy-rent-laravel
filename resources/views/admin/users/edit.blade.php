@extends('admin.layouts.app')
@section('title', 'Admin - Edit User')
@section('admin.content')

<div class="flex items-center">
    <a href="{{ route('admin.userslist') }}">
        <i class='bx bx-arrow-back text-[30px]'></i>
    </a>
    <h1 style="padding-left:10px;" class="text-[24px] font-bold text-black">Edit User</h1>
</div>

<section class="mt-12">
    <form action="{{ route('admin.users.update', ['id' => $user->id]) }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm max-w-4xl mx-auto">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Enter user name" required>
                @error('name')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Enter email address" required>
                @error('email')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="role">User Role</label>
                <select name="role" id="role"
                        class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary" required>
                    <option disabled>Select role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ (old('role', $user->permissions_id) == $role->id) ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="password">Password</label>
                <input type="password" name="password" id="password"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Leave blank to keep current">
                @error('password')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Confirm password">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit"
                    class="px-8 py-4 text-white bg-primary hover:bg-primaryHover rounded-lg font-semibold text-[18px]">
                Update User
            </button>
        </div>
    </form>
    </section>

@endsection


