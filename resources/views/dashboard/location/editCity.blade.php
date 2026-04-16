@extends('dashboard.layouts.app')
@section('title', 'Admin - New Plan')
@section('dashboard.content')

<form action="{{ route('rolesPerm.city.update',$city->id) }}" method="POST">
    @csrf
    @method('PUT')
    <section class="flex justify-between items-center">
        <div class="flex gap-2 items-center">
            <a href="{{ route('rolesPerm.cities') }}">
            <i class="bx bx-arrow-back text-4xl text-[#575757]"></i>
            </a>
            <h1 class="text-4xl font-semibold text-[#575757]">Edit City</h1>
        </div>
        <button class="px-8 py-2 text-base font-semibold bg-primary hover:bg-primaryHover  text-white rounded-lg">Save</a>
    </section>
    <section class="mt-12 mb-20">
        <div class="grid grid-cols-12 gap-5">
            <div class="xl:col-span-8 col-span-12 p-10 bg-white">
                <div class="grid grid-cols-2 gap-7">
                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="name" class="text-sm font-semibold text-black">City Name</label>
                        <input id="name" name="name" value="{{ $city->name }}" type="text" placeholder="Country Name" class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        @error('name')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="w-full p-4 bg-[#F2F2F2] border h-[99px]">
                        <label for="country_id" class="text-sm font-semibold text-black">Country</label>
                        <select name="country_id" id="country_id" class="w-full mt-2 text-black font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                            <option value="" hidden {{ $city->country->id == '' ? 'selected' : '' }}>Select Country</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" {{ $city->country->id == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                        @error('country_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>




                </div>
            </div>
            <div class="xl:col-span-4 col-span-12 p-10 bg-white h-[188px]">
                <div class="w-full p-5 bg-[#F2F2F2]  border h-[99px]">
                    <label for="status" class="text-sm font-semibold text-black">Status</label>
                    <select name="status" id="status" class="w-full mt-2 text-black font-normal focus:outline-none focus:border-transparent placeholder-gray-400 bg-[#F2F2F2]" required>
                        <option value="" hidden {{ $city->status == '' ? 'selected' : '' }}>Active/Disabled</option>
                        <option value="active" {{ $city->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="disabled" {{ $city->status == 'disabled' ? 'selected' : '' }}>Disabled</option>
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
