@extends('admin.layouts.app')
@section('title', 'Admin - Agency Detail')
@section('admin.content')


<section>
    <div class="flex justify-between items-center">
        <a href="{{ route('admin.agency.show', $agent->agency_id) }}">
        <i class='bx bx-arrow-back text-[30px]'></i>
        </a>

        <div class="flex gap-2 items-center">
               {{-- <form action="{{ route('admin.agency.agent.destroy', ['id' => $agent->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this agent?')">
                @csrf
                @method('DELETE')
                <input type="hidden" name="id" value="{{ $agent->id }}">
                <button class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover text-white text-[20px] rounded-lg">Delete Agent</button>
            </form>--}}
            @if($agency->status == 'active')
            {{-- <form action="{{ route('admin.agency.request.update.status', ['id' => $agency->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to disable this agent?')">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="disable">
                <button class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover text-white text-[20px] rounded-lg">Disable Agency</button>
            </form> --}}
            @else
            <button type="button" class="px-6 py-4 text-sm font-semibold bg-gray-500 hover:bg-gray-700 text-white text-[20px] rounded-lg" disabled>Disabled</button>
            @endif
        </div>
    </div>
</section>
<section class="mt-5 grid grid-cols-12 gap-5">
    <div class="xl:col-span-6 col-span-12">
        <img src="{{asset('uploads/agents/photos/' . $agent->photo)}}" alt="" class="w-[152px] h-[152px] object-cover rounded-2xl">
        <div class="mt-10">
            <h1 class="text-[#575757] text-[40px] font-bold">{{$agent->name}}</h1>
            <p class="mt-2 text-[#575757] text-[20px] font-normal">{{$agent->address}}</p>
            <p class="mt-2 text-[#575757] text-base opacity-50 font-normal">{{$agent->city}}, {{$agent->country}}</p>
        </div>

    </div>
    <div class="xl:col-span-6 col-span-12">
        <div class="bg-white h-[296px] px-12 py-9 rounded-[10px]">
            <h1 class="text-[#575757] font-semibold text-2xl">Contact Information</h1>
            <div class="flex gap-[10px] items-center mt-9">
                <i class='bx bxs-phone text-[20px] text-[#575757] font-semibold'></i>
                <p class="text-[20px] text-[#575757] font-semibold">{{$agent->phone_number}}</p>
            </div>
            <div class="flex gap-[10px] items-center mt-4">
                <i class='bx bxs-envelope text-[20px] text-[#575757] font-semibold'></i>
                <p class="text-[20px] text-[#575757] font-semibold">{{$agent->email}}</p>
            </div>
            <div class="flex gap-[10px] mt-4">
                <i class='bx bxs-map text-[20px] text-[#575757] font-semibold'></i>
                <p class="text-[20px] text-[#575757] font-normal">{{$agent->address}}, {{$agent->city}}, {{$agent->country}}</p>
            </div>
        </div>
        <div class="bg-white px-12 py-9 rounded-[10px] mt-5">
            <h1 class="text-[#575757] font-semibold text-2xl">More Information</h1>
            <div class="flex justify-between items-center mt-9">
                <h1 class="text-[20px] text-[#575757] font-semibold">Joined</h1>
                <p class="text-[20px] text-[#575757] font-normal">{{ $agent->created_at->format('d M, Y') }}</p>
            </div>


        </div>
    </div>
</section>


<div class="mt-[135px]">
    <h1 class="text-[#575757] text-2xl font-semibold">Properties by Agent</h1>

    <!-- Buttons -->
    <div class="flex flex-wrap justify-start gap-[10px] w-full mt-8">
        <button class="filter-btn active w-[90px] h-[36px] text-base font-semibold border border-primary text-primary rounded-lg" data-type="all">All</button>
        <button class="filter-btn w-[90px] h-[36px] text-base font-semibold border border-primary text-primary rounded-lg" data-type="rent">Rent</button>
        <button class="filter-btn w-[90px] h-[36px] text-base font-semibold border border-primary text-primary rounded-lg" data-type="sell">Sell</button>
    </div>
</div>

<div class="w-full mt-8 mb-20">
    <div class="grid grid-cols-12 gap-7 mt-8">
        <div class="col-span-12">
            <div class="grid grid-cols-12 gap-7">
                @foreach ($agent->properties as $property)
                    @if ($property->status == 'approved')
                        <div class="property-card col-span-12 sm:col-span-12" data-propertyType="{{$property?->type}}" 
                             data-type="{{ strtolower($property->listing_type) }}"> 
                             {{-- listing_type should be 'rent' or 'sell' --}}
                            <x-property-card-lg :property="$property"></x-property-card-lg>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".filter-btn");
    const cards = document.querySelectorAll(".property-card");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            let type = btn.dataset.type; // "rent", "sell", "all"

            cards.forEach(card => {
                let propertyType = card.dataset.propertytype?.toLowerCase();

                if (type === "all") {
                    card.style.display = "block";
                } else if (propertyType === type.toLowerCase()) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });
    });
});
</script>




<style>
    .filter-btn.active {
        background-color: #EAEAFF;
    }
</style>

@endsection
