@extends('admin.layouts.app')
@section('title', 'Admin - New Plan')
@section('admin.content')

<form action="{{ route('admin.payment.plan.store') }}" method="POST">
    @csrf
    <section class="flex justify-between items-center">
        <div class="flex gap-2 items-center">
            <a href="{{ route('admin.payment-plans') }}">
            <i class="bx bx-arrow-back text-4xl text-[#575757]"></i>
            </a>
            <h1 class="text-4xl font-semibold text-[#575757]">Add New Plan</h1>
        </div>
        <button class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Save</a>
    </section>
    <section class="mt-12 mb-20">
        <div class="grid grid-cols-12 gap-5">
            <div class="xl:col-span-8 col-span-12 p-10 bg-white">
                <div class="grid grid-cols-2 gap-7">
                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="name" class="text-sm font-semibold text-black">Name</label>
                        <input id="name" name="name" type="text" placeholder="plan name" class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        @error('name')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="w-full p-5 bg-[#F2F2F2]  border h-[99px]">
                        <label for="type" class="text-sm font-semibold text-black">Type</label>
                        <select name="type" id="type" class="w-full mt-2 text-black font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                            <option value="" hidden>Select Type</option>
                            <option value="Short">Short</option>
                            <option value="Medium">Medium</option>
                            <option value="Large">Large</option>
                        </select>
                        @error('type')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="price" class="text-sm font-semibold text-black">Price</label>
                        <input id="price" name="price" type="number" placeholder="price" class="w-full mt-2 text-black font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" step="0.01" required>
                        @error('price')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="duration" class="text-sm font-semibold text-black">Duration</label>
                        <input id="duration" name="duration" type="number" placeholder="duration of the plan (month)" class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                    </div>
                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="listings" class="text-sm font-semibold text-black">Allowed Listings</label>
                        <input id="listings" name="allowed_listings" type="number" placeholder="Listings" class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        @error('allowed_listings')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="featured-listings" class="text-sm font-semibold text-black">Allowed Featured Listings </label>
                        <input id="featured-listings" name="allowed_featured_listings" type="number" placeholder="featured listings" class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        @error('allowed_featured_listings')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="agents" class="text-sm font-semibold text-black">Allowed Agents </label>
                        <input id="agents" name="allowed_agents" type="number" placeholder="agents" class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        @error('allowed_agents')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="xl:col-span-4 col-span-12 p-10 bg-white h-[188px]">
                <div class="w-full p-5 bg-[#F2F2F2]  border h-[99px]">
                    <label for="status" class="text-sm font-semibold text-black">Status</label>
                    <select name="status" id="status" class="w-full mt-2 text-black font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        <option value="" hidden>Active/Inactive</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                    @error('status')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </section>
</form>

@endsection
