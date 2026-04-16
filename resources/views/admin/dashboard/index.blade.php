@extends('admin.layouts.app')
@section('title', 'Admin - Dashboard')
@section('admin.content')

      


   @if(!in_array('dashboard', hasPermission()) && Auth::user()?->id != 1)


    <section class="grid xl:grid-cols-12 grid-cols-1 gap-4 mb-10">

         <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-3xl font-semibold text-secondary mt-5">Welcome to Sombuyandrent!</h1>
                <img class="mt-5" src="https://localhost/sombarUpdated/public/svgs/main-logo.svg">
            </div>
      
    </section>

    @endif
    
    @if(Auth::user()?->id == 1 || in_array('dashboard', hasPermission()) ) 


    <section class="grid xl:grid-cols-4 grid-cols-3 gap-4">
        <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">{{ $pendingPropertiesCount }}</h1>
                <i class='bx bxs-message-rounded text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">Listings Requests</p>
        </div>
        <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">{{ $approvedPropertiesCount }}</h1>
                <i class='bx bxs-check-circle text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">Approved Listings</p>
        </div>
        <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">{{ $disapprovedPropertiesCount }}</h1>
                <i class='bx bxs-message-rounded-x text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">Disapproved Listings</p>
        </div>
        <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">{{ $disabledPropertiesCount }}</h1>
                <i class='bx bxs-message-rounded-x text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">Disabled Listings</p>
        </div>

        <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">{{ $approvedAgenciesCount }}</h1>
                <i class='bx bxs-user text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">Agencies</p>
        </div>
        <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">{{ $requestedAgenciesCount }}</h1>
                <i class='bx bxs-calculator text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">New Requested Agencies</p>
        </div>
        <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">{{ $requestedplancount }}</h1>
                <i class='bx bxs-calculator text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">Revise Plan requests </p>
        </div>
        {{-- <div class="bg-white h-28 p-5 rounded-lg">
            <div class="flex justify-between items-start">
                <h1 class="text-5xl font-semibold text-secondary">0</h1>
                <i class='bx bxs-calculator text-2xl'></i>
            </div>
            <p class="text-black text-sm mt-3 font-normal">Plan Requests</p>
        </div> --}}
    </section>
    <section class="grid grid-cols-12">
        <div class="mt-10 p-5 bg-white rounded-[10px] col-span-12">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-black font-semibold text-base">Recent Properties</h1>
                </div>
                <div>
                    <div class="flex gap-5">
                        <div class="flex flex-wrap justify-start gap-[10px] w-full tab-buttons">
                            <button
                                class="tab-button hover:bg-[#EAEAFF] active w-[56px] h-[36px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg" data-tab="All">All</button>
                            <button
                                class="tab-button hover:bg-[#EAEAFF] w-[90px] h-[36px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg" data-tab="Rent">For Rent</button>
                            <button
                                class="tab-button hover:bg-[#EAEAFF] w-[88px] h-[36px] text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg" data-tab="Sell">For Sale</button>
                        </div>
                        <div>
                            <a href="/admin/listing-requests">
                                <button class="w-[88px] h-[36px] bg-[#1C1281] hover:bg-primaryHover  rounded-lg text-white">View All</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full mt-12">
                    <div class="overflow-x-auto scroll-bar">
                        <table class="w-full min-w-[990px] bg-white">
                            <thead>
                                <tr>
                                    <th class="text-left text-xs font-medium text-black opacity-50">ID</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">IMAGE</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">NAME</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">AGENCY</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">TYPE</th>
                                    <th class="text-left text-xs font-medium text-black opacity-50">CATEGORY</th>
                                    <th class="text-right text-xs font-medium text-black opacity-50">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody id="properties-container">
                                <!-- Repeat this block for each row -->
                                @foreach($properties as $property)
                                    <tr>
                                        <td class="pt-10 text-xs font-bold text-secondary">{{ $property->id }}</td>
                                        <td class="pt-10 ">
                                            <img src="{{ $property->images->count() > 0 ? asset($property->images[0]->path) : ''}}" alt="Property Image" class="w-16 h-10 object-cover">
                                        </td>
                                        <td class="pt-10 text-xs font-bold text-primary">{{ ucwords($property->title) }}</td>
                                        <td class="pt-10 text-xs font-bold text-primary">{{ $property->agency->agency_name }}</td>
                                        <td class="pt-10  text-sm">
                                            <span class="inline-block px-2 py-1 text-[10px] text-primary font-normal bg-[#EAEAFF] rounded-2xl">{{ $property->type == 'Rent' ? 'For Rent' : 'For Sale' }}</span>
                                        </td>
                                        <td class="pt-10 text-xs font-bold text-black">{{ $property->category->name }}</td>
                                        <td class="pt-10  text-sm justify-end flex">
                                            <a href="{{ route('property.detail', $property->id) }}">
                                                <button class="text-xs font-semibold text-white w-[57px] h-[30px] rounded-[6px] bg-primary hover:bg-primaryHover ">View</button>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>
    </section>
    <section class="mt-10 bg-white p-6 rounded-[10px] mb-9">
        <h1 class="text-black font-semibold text-base">Top Agencies</h1>
        <div class="grid grid-cols-4 mt-7 gap-4">
            @foreach($agencies->take(5) as $agency)
                <div>
                    <img src="{{ asset('uploads/agencies/logos/' . $agency->image) }}" alt="Agency Image"  class="w-full rounded-t-lg">
                    <div class="border-r border-l border-b rounded-b-lg p-3">
                        <h1 class=" text-primary text-[18px] font-semibold">{{$agency->agency_name}}</h1>
                        <p class="text-xs font-normal mt-3">{{$agency->city}}, {{$agency->country}}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>



    @endif




<script>


    console.log('JS running');
    $(document).ready(function() {
            $('.tab-button').click(function(e) {
                e.preventDefault();
                console.log('Button Clicked');

                var type = $(this).data('tab');
                console.log("Type:", type);

                $.ajax({
                    url: '/admin/get-properties-by-type',
                    data: {
                        type: type
                    },
                    type: 'GET',
                    success: function(data) {
                        console.log(data)

                        $('#properties-container').empty();
                        console.log('Properties:', data.properties);

                        const baseUrl = "{{ asset('') }}";

                        data.properties.forEach(function(property) {
                            var propertyHtml = `
                                <tr>
                                    <td class="pt-10 text-xs font-bold text-secondary">${property.id}</td>
                                    <td class="pt-10 ">
                                        <img src="${baseUrl}${property.images[0].path}" alt="Property Image" class="w-16 h-10 object-cover">
                                    </td>
                                    <td class="pt-10 text-xs font-bold text-primary">${property.title}</td>
                                    <td class="pt-10 text-xs font-bold text-primary">${property.agent.agency.agency_name}</td>
                                    <td class="pt-10  text-sm">
                                        <span class="inline-block px-2 py-1 text-[10px] text-primary font-normal bg-[#EAEAFF] rounded-2xl">${property.type == 'Rent' ? 'For Rent' : 'For Sale'}</span>
                                    </td>
                                    <td class="pt-10 text-xs font-bold text-black">${ property.category.name }</td>
                                    <td class="pt-10  text-sm justify-end flex">
                                        <a href="">
                                            <button class="text-xs font-semibold text-white w-[57px] h-[30px] rounded-[6px] bg-primary hover:bg-primaryHover ">View</button>
                                        </a>
                                    </td>
                                </tr>
                            `;
                            console.log(propertyHtml);
                            $('#properties-container').append(propertyHtml);
                        });
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("Error:", textStatus, errorThrown);
                    }
                });
            });
        });
</script>
@endsection
