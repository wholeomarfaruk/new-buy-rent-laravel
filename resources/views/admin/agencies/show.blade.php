@extends('admin.layouts.app')
@section('title', 'Admin - Agency Detail')
@section('admin.content')


    <section class="flex justify-between" x-data="{ modelOpen: false }">
        <div class="flex justify-between items-center">
            <a href="{{ route('admin.agencies') }}">
                <i class='bx bx-arrow-back text-[30px]'></i>

            </a>
            <h1 style="padding-left:10px;" class="text-[#575757] text-4xl font-semibold">Agency Detail</h1>
        </div>
        <div>

            @if ($agency->status == 'active')
                <!-- <form action="{{ route('admin.agency.request.update.status', ['id' => $agency->id]) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to disapprove this agency?')">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="disable">
                    <button style="background:#00009f;"
                        class="s px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover text-white text-[20px] rounded-lg">Disapprove
                        Agency</button>
                </form> -->

                <button
                    class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover  text-white text-[20px] rounded-lg"
                    @click="modelOpen =!modelOpen">Disapprove</button>
                <!-- <form id="disapprove-agency-form" action="{{ route('admin.agency.request.update.status', ['id' => $agency->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="disable">
                    <button type="submit" style="background:#00009f;"
                        class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover text-white text-[20px] rounded-lg">
                        Disapprove Agency
                    </button>
                </form> -->

                <div x-show="modelOpen"
                    class="alpine-modal fixed hidden z-50 inset-0 bg-gray-900 bg-opacity-60 h-full overflow-hidden w-full"
                    aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen text-start md:items-center sm:block">
                        <div x-cloak @click="modelOpen = false" x-show="modelOpen"
                            x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200 transform"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                            class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-40" aria-hidden="true"></div>

                        <div x-cloak x-show="modelOpen" x-transition:enter="transition ease-out duration-300 transform"
                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave="transition ease-in duration-200 transform"
                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            class="relative m-auto shadow-xl rounded-md bg-[#f7f7f7] max-w-[1146px] p-10 sm:h-[75vh] h-[100vh] sm:top-5 overflow-y-auto scroll-bar">
                            <div class="flex justify-between">
                                <div class="w-full">
                                    <p class="text-[#575757] font-bold text-3xl text-left">Disapprove Agency</p>
                                </div>
                                <button @click="modelOpen = false" class="text-[#575757] focus:outline-none hover:text-gray-700">
                                    <i class="bx bx-x text-[24px]"></i>
                                </button>
                            </div>

                            <form id="disapprove-listing-form" action="{{ route('admin.agency.request.update.status', ['id' => $agency->id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="disapprove">

                                <div class="mt-11 bg-white h-[172px] rounded-[6px]">
                                    <div class="w-full p-5">
                                        <label for="reason" class="text-sm font-semibold text-black">Description</label>
                                        <textarea name="reason" id="reason" cols="10" rows="5" placeholder="Write reason here"
                                            class="w-full mt-2 text-black font-normal border-none focus:outline-none focus:border-transparent placeholder-gray-400">{{ $agency?->reason_of_disapproval }}</textarea>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="px-10 py-3 bg-primary text-white hover:bg-primaryHover mt-9 rounded-lg text-[16px] font-semibold">
                                    Submit
                                </button>
                            </form>

                        </div>
                    </div>
            <script>
                document.getElementById('approve-listing-form').addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'Do you really want to approve this property listing request?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, approve it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            </script>

            <script>
                document.getElementById('disapprove-listing-form').addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'Do you really want to disapprove this property listing request?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, disapprove it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            </script>


        </div>

            @elseif ($agency->status == 'disabled' || $agency->status == 'disapproved' )
                <!-- <form action="{{ route('admin.agency.request.update.status', ['id' => $agency->id]) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to approve this agency?')">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="active">
                    <button type="submit" style="background:#00009f;"
                        class="px-6 py-4 text-sm font-semibold bg-[#1A202C] hover:bg-primaryHover text-white text-[20px] rounded-lg">Approve
                        Agency</button>
                </form> -->
                <form id="approve-agency-form" action="{{ route('admin.agency.request.update.status', ['id' => $agency->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="active">
                    <button type="submit" style="background:#00009f;"
                        class="px-6 py-4 text-sm font-semibold bg-[#1A202C] hover:bg-primaryHover text-white text-[20px] rounded-lg">
                        Approve Agency
                    </button>
                </form>

            @else
                <button type="button" style="background:#00009f;"
                    class="px-6 py-4 text-sm font-semibold bg-secondary hover:bg-gray-700 text-white text-[20px] rounded-lg"
                    disabled>Disapproved</button>
            @endif
        </div>
    </section>

<script>
    document.getElementById('approve-agency-form').addEventListener('submit', function (e) {
        e.preventDefault(); // prevent default form submit

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to approve this agency?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit(); // submit form if confirmed
            }
        });
    });
</script>

<script>
    document.getElementById('disapprove-agency-form').addEventListener('submit', function (e) {
        e.preventDefault(); // stop form from submitting immediately

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to disapprove this agency?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, disapprove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit(); // continue with form submission
            }
        });
    });
</script>



    <section class="mt-5 grid grid-cols-12 gap-5">
        <div class="xl:col-span-6 col-span-12">
            <img src="{{ asset('uploads/agencies/logos/' . $agency->image) }}" alt=""
                class="w-[152px] h-[152px] object-cover rounded-2xl">
            <div class="mt-10">
                <h1 class="text-[#575757] text-[40px] font-bold">{{ $agency->agency_name }}</h1>
                <p class="mt-2 text-[#575757] text-[20px] font-normal">{{ $agency->address }}</p>
                <p class="mt-2 text-[#575757] text-base opacity-50 font-normal">{{ $agency->city }}, {{ $agency->country }}
                </p>
            </div>
            <div class="mt-20">
                <h1 class="text-2xl font-semibold text-[#575757]">About Agency</h1>
                <p class="mt-8">{!! $agency->description !!}</p>
            </div>
        </div>
        <div class="xl:col-span-6 col-span-12">
            <div class="bg-white h-[296px] px-12 py-9 rounded-[10px]">
                <h1 class="text-[#575757] font-semibold text-2xl">Contact Information</h1>
                <div class="flex gap-[10px] items-center mt-9">
                    <i class='bx bxs-phone text-[20px] text-[#575757] font-semibold'></i>
                    <p class="text-[20px] text-[#575757] font-semibold">{{ $agency->phone_number }}</p>
                </div>
                <div class="flex gap-[10px] items-center mt-4">
                    <i class='bx bxs-envelope text-[20px] text-[#575757] font-semibold'></i>
                    <p class="text-[20px] text-[#575757] font-semibold">{{ $agency->email }}</p>
                </div>
                <div class="flex gap-[10px] mt-4">
                    <i class='bx bxs-map text-[20px] text-[#575757] font-semibold'></i>
                    <p class="text-[20px] text-[#575757] font-normal">{{ $agency->address }}, {{ $agency->city }},
                        {{ $agency->country }}</p>
                </div>
            </div>
            <div class="bg-white px-12 py-9 rounded-[10px] mt-5">
                <h1 class="text-[#575757] font-semibold text-2xl">SEO Settings</h1>
                <form action="{{ route('admin.agency.seo.update', $agency->id) }}" method="POST" class="mt-4">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-[#575757] mb-2">SEO Title</label>
                        <input type="text" name="seo_title" value="{{ $agency->seo_title }}" 
                               class="w-full p-2 border rounded" placeholder="SEO Title">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-[#575757] mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="3" 
                                  class="w-full p-2 border rounded" placeholder="Meta Description">{{ $agency->meta_description }}</textarea>
                    </div>
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded">Update SEO</button>
                </form>
            </div>
            <div class="bg-white px-12 py-9 rounded-[10px] mt-5">
                <h1 class="text-[#575757] font-semibold text-2xl">More Information</h1>
                <div class="flex justify-between items-center mt-9">
                    <h1 class="text-[20px] text-[#575757] font-semibold">Joined</h1>
                    <p class="text-[20px] text-[#575757] font-normal">{{ $agency->created_at->format('d M, Y') }}</p>
                </div>
                <div class="flex justify-between items-center mt-5">
                    <h1 class="text-[20px] text-[#575757] font-semibold">Manager</h1>
                    <p class="text-[20px] text-[#575757] font-normal">{{ $agency->user?->name }}</p>
                </div>
                <div class="flex justify-between items-center mt-5">
                    <h1 class="text-[20px] text-[#575757] font-semibold">Active Plan</h1>
                    <p class="text-[20px] text-[#575757] font-normal">{{ $agency->plan?->name }}</p>
                </div>
                <div class="flex justify-between items-center mt-5">
                    <h1 class="text-[20px] text-[#575757] font-semibold">Plan Start Date</h1>
                    <p class="text-[20px] text-[#575757] font-normal">{{ $agency->plan?->created_at->format('d M, Y') }}
                    </p>
                </div>
                <div class="flex justify-between items-center mt-5">
                    <h1 class="text-[20px] text-[#575757] font-semibold">Plan Expiry Date</h1>
                    <p class="text-[20px] text-[#575757] font-normal">
                        {{ $agency->plan?->created_at->addMonths((int) $agency->plan?->duration ?? 0)->format('d M, Y') }}
                    </p>
                </div>
                <div class=" mt-5">
                    <h1 class="text-[20px] text-[#575757] font-semibold">Agents</h1>
                    <hr>
                    <ul class=" mt-4">
                        @foreach ($agency->agents as $agent)
                            <li class=" rounded-[10px]" style="box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); padding: 10px;">
                                <a href="{{ route('admin.agency.agent.show', ['agency' => $agency->id, 'agent' => $agent->id]) }}"
                                    class="flex items-center gap-1">
                                    <img src="{{ asset('uploads/agents/photos/' . $agent->photo) }}" alt=""
                                        class="w-[30px] h-[30px] rounded-full">
                                    <span class="text-[20px] text-[#575757] font-normal">{{ $agent->name }}</span> -
                                    <span class="text-[20px] text-[#575757] font-normal">{{ $agent->phone_number }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <div class="mt-[135px]">
        <h1 class="text-[#575757] text-2xl font-semibold">Properties by Agency</h1>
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
                @foreach ($rent_properties as $property)
                    <div class="property-card col-span-12 sm:col-span-12"
                         data-propertyType="{{ strtolower($property->type) }}"
                         data-type="rent">
                        <x-property-card-lg :property="$property"></x-property-card-lg>
                    </div>
                @endforeach

                @foreach ($sell_properties as $property)
                    <div class="property-card col-span-12 sm:col-span-12"
                         data-propertyType="{{ strtolower($property->type) }}"
                         data-type="sell">
                        <x-property-card-lg :property="$property"></x-property-card-lg>
                    </div>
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

@endsection
