@extends('admin.layouts.app')
@section('title', 'Admin - Enquiry Detail')
@section('admin.content')

<section>
<div class="flex gap-2 items-center">
      <a href="{{ url('/admin/enquiries') }}">
        <i class="bx bx-arrow-back text-4xl text-[#575757]"></i>
    </a>
    <h1 class="text-[#575757] text-4xl font-semibold">Enquiry</h1>
</div>

    <div class="relative bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 shadow-md mt-4">
        

    <div class="xl:col-span-6 col-span-12">
        {{-- <img src="{{asset('uploads/enquiries/images/' . $enquiry->image)}}" alt="" class="w-[152px] h-[152px] object-cover rounded-2xl"> --}}
        <div class="mt-10">
            <h1 class="text-[#575757] text-[40px] font-bold">{{$enquiry->name}}</h1>
            <p class="mt-2 text-[#575757] text-[20px] font-normal">Email: {{$enquiry->email}}</p>
            <p class="mt-2 text-[#575757] text-[20px] font-normal">Phone: {{$enquiry->phone}}</p>
            <p class="mt-2 text-[#575757] text-[20px] font-normal">Received: {{\Carbon\Carbon::parse($enquiry->created_at)->format('d-m-Y')}}</p>
        </div>
        <div class="mt-20">
            <h1 class="text-2xl font-semibold text-[#575757]">Enquiry Message</h1>

            <p class="mt-8 border border-[#575757] p-2">{{$enquiry->message}}</p>
        </div>
    </div>
    <div class="xl:col-span-6 col-span-12">

        @if ($enquiry->property)
        <div class="bg-white  px-12 py-9 rounded-[10px] ">
            <h1 class="text-[#575757] font-semibold text-2xl mb-4">Property Information</h1>
            <div class="grid grid-cols-12 gap-5">
                <div class="xl:col-span-6 col-span-12">
                @if ($enquiry->property->images->count() > 0)
                    <img src="{{asset($enquiry?->property?->images[0]->path)}}" alt="" class="w-full h-[226px] object-cover rounded-2xl border border-[#575757]" style="min-height: 126px">
                @endif
                </div>
                <div class="xl:col-span-6 col-span-12">
                    <h4 class="text-2xl font-semibold text-[#575757]">{{$enquiry->property->title}}</h4>
                    <p class="text-[12px] text-[#575757] font-normal"> {{$enquiry->property->city->name}}, {{$enquiry->property->country->name}}</p>
                </div>
            </div>
        </div>
        @endif
        @if($enquiry->agency)
        <div class="bg-white  px-12 py-9 rounded-[10px] mt-5">
            <h1 class="text-[#575757] font-semibold text-2xl mb-4">Agency Information</h1>
            <div class="grid grid-cols-12 gap-5 ">
                <div class="xl:col-span-6 col-span-12">
                    <img src="{{asset('uploads/agencies/logos/' . $enquiry->agency->image)}}" alt="" class="w-full h-[226px]  object-cover rounded-2xl border border-[#575757]" style="min-height: 126px">
                </div>
                <div class="xl:col-span-6 col-span-12">

                    <h4 class="text-2xl font-semibold text-[#575757]">{{$enquiry->agency->agency_name}}</h4>
                    <p class="text-[12px] text-[#575757] font-normal"> {{$enquiry->agency->contact_person_first_name}} {{$enquiry->agency->contact_person_last_name}}</p>
                    <p class="text-[12px] text-[#575757] font-normal"> {{$enquiry->agency->email}}</p>
                    <p class="text-[12px] text-[#575757] font-normal">{{$enquiry->agency->phone_number}}</p>

                </div>
            </div>
        </div>
        @endif
        @if ($enquiry->agent)
        <div class="bg-white  px-12 py-9 rounded-[10px] mt-5">
            <h1 class="text-[#575757] font-semibold text-2xl mb-4">Agent Information</h1>
            <div class="grid grid-cols-12 gap-5">
                <div class="xl:col-span-6 col-span-12">
                    <img src="{{asset('uploads/agents/photos/' . $enquiry->agent->photo)}}" alt="" class="w-full h-[226px] object-cover rounded-2xl border border-[#575757]" style="min-height: 126px">
                </div>
                <div class="xl:col-span-6 col-span-12">
                    <h4 class="text-2xl font-semibold text-[#575757]">{{$enquiry->agent->name}}</h4>
                    <p class="text-[12px] text-[#575757] font-normal"> {{$enquiry->agent->email}}</p>
                    <p class="text-[12px] text-[#575757] font-normal">{{$enquiry->agent->phone_number}}</p>
                </div>
            </div>
        </div>

    @endif
    </div>


    </div>

</section>

@endsection
