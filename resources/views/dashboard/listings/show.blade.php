@extends('dashboard.layouts.app')
@section('title', 'Admin - View Listing Requests')
@section('dashboard.content')

    <div class="flex justify-between items-center" x-data="{ modelOpen: false }">
        <a href="{{ route('rolesPerm.listings') }}">
            <i class='bx bx-arrow-back text-[30px]'></i>
        </a>
        <div class="flex gap-3">
            @if ($property->status == 'pending' || $property->status == 'approved')
                <button
                    class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover  text-white text-[20px] rounded-lg"
                    @click="modelOpen =!modelOpen">Disapprove</button>
            @endif
            @if ($property->status == 'pending' || $property->status == 'disapproved' )
                <!-- <form action="{{ route('rolesPerm.listing.update', ['id' => $property->id]) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to approve this property listing request?')">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="approve">
                    <button
                        class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover  text-white text-[20px] rounded-lg">Approve</button>
                </form> -->
                <form id="approve-listing-form" action="{{ route('rolesPerm.listing.update', ['id' => $property->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="approve">
                    <button
                        class="px-6 py-4 text-sm font-semibold bg-primary hover:bg-primaryHover text-white text-[20px] rounded-lg">
                        Approve
                    </button>
                </form>

            @endif
        </div>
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
                            <p class="text-[#575757] font-bold text-3xl text-left">Disapprove Listing</p>
                        </div>
                        <button @click="modelOpen = false" class="text-[#575757] focus:outline-none hover:text-gray-700">
                            <i class="bx bx-x text-[24px]"></i>
                        </button>
                    </div>
                    <!-- <form action="{{ route('rolesPerm.listing.update', ['id' => $property->id]) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to disapprove this property listing request?')">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="disapprove">
                        <div class="mt-11 bg-white h-[172px] rounded-[6px]">
                            <div class="w-full p-5">
                                <label for="reason" class="text-sm font-semibold text-black">Description</label>
                                <textarea name="reason" id="reason" cols="10" rows="5" placeholder="Write reason here"
                                    class="w-full mt-2 text-black font-normal border-none  focus:outline-none focus:border-transparent placeholder-gray-400">{{$property?->reason_of_disapproval}}</textarea>
                            </div>
                        </div>
                        <button
                           id="submit-form-dissaprove" class="px-10 py-3 bg-primary text-white hover:bg-primaryHover mt-9 rounded-lg text-[16px] font-semibold">Submit</button>
                    </form> -->
                    <form id="disapprove-listing-form" action="{{ route('rolesPerm.listing.update', ['id' => $property->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="disapprove">

                        <div class="mt-11 bg-white h-[172px] rounded-[6px]">
                            <div class="w-full p-5">
                                <label for="reason" class="text-sm font-semibold text-black">Description</label>
                                <textarea name="reason" id="reason" cols="10" rows="5" placeholder="Write reason here"
                                    class="w-full mt-2 text-black font-normal border-none focus:outline-none focus:border-transparent placeholder-gray-400">{{ $property?->reason_of_disapproval }}</textarea>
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
    </div>
    <section class="mt-12">
        <div class="swiper thumbnailswiper">
            <div class="swiper-wrapper main">
                @foreach ($property->images as $image)
                    <div class="swiper-slide">
                        <img src="{{ asset($image->path) }}" alt="Property Image" />
                    </div>
                @endforeach
            </div>
        </div>
        <div class=" bg-white rounded-2xl p-6 sm:mt-9 mt-16 flex items-center">
            <div class="swiper thumbnailswiperslider thumbnail-slider" style="margin-left: 0px">
                <div class="swiper-wrapper overflow-x-auto scroll-bar">
                    @foreach ($property->images as $image)
                        <div class="swiper-slide">
                            <img src="{{ asset($image->path) }}" alt="Property Thumbnail" />
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- <div class="absolute left-sm-mobile sm:left-[80%] md:left-[75%] lg:left-[80%] xl:left-[83%] left-[55%] flex w-[130px] sm:mt-10 mt-[-140px]">
            <div class="swiper-button-next thumbnail-swipper-next"></div>
            <div class="swiper-pagination font-semibold lg:text-[20px] text-base"></div>
            <div class="swiper-button-prev thumbnail-swipper-prev"></div>
        </div> --}}
        </div>
    </section>
    <section class="mt-16">
        <div class="flex gap-[10px]">
            @if ($property->is_featured)
                <div
                    class="w-[84px] h-[36px] bg-[#EAEAFF] flex items-center cursor-auto rounded-lg justify-center text-primary font-semibold">
                    Featured</div>
            @endif
            <div
                class="w-[106px] h-[36px] bg-[#FFE5F9] flex items-center cursor-auto rounded-lg justify-center text-[#811269] font-semibold">
                {{ $property?->category?->name }}</div>
        </div>
    </section>
    <section class="mt-5">
        <div class="grid grid-cols-12">
            <div class="xl:col-span-8 col-span-12">
                <div>
                    <h1 class="text-black font-bold text-[32px] "> {{ ucwords($property?->title) }}</h1>
                    <p class="text-black font-normal mt-1 text-[20px]">{{ $property?->property_location }}</p>
                    <p class="text-base font-medium mt-1 text-primary">{{ $property?->city?->name }},
                        {{ $property?->country?->name }}</p>
                </div>
                <div class="mt-7 flex gap-8">
                    <div>
                        <img src="{{ asset('svgs/bed.svg') }}" alt="" class="w-[22px] h-[19px]">
                        <p class="text-secondary mt-2 font-medium text-[18px]">{{ $property->bedrooms == 0 ? 'Studio' : $property->bedrooms.' Bedrooms' }}</p>
                    </div>
                    <div>
                        <img src="{{ asset('svgs/bath.svg') }}" alt="" class="w-[22px] h-[19px]">
                        <p class="text-secondary mt-2 font-medium text-[18px]">{{ $property?->bathrooms }} Bathrooms</p>
                    </div>
                    <div>
                        <img src="{{ asset('svgs/scale.svg') }}" alt="" class="w-[22px] h-[19px]">
                        <p class="text-secondary mt-2 font-medium text-[18px]">{{ $property?->area }} sqm</p>
                    </div>
                </div>
                <div class="mt-7 flex items-end gap-8">
                    @foreach ($property->amenities as  $amenity)
                    <div>
                        <i class="{{$amenity?->icon}} text-secondary mt-2 font-medium text-[16px]"></i>
                        <p class="text-secondary mt-2 font-medium text-[16px]">{{$amenity->name}}</p>
                    </div>
                    @endforeach


                </div>
            </div>
            <div class="xl:col-span-4 col-span-12">
                <div>
                    <p class="font-semibold text-[40px] xl:justify-end justify-start flex xl:mt-0 mt-5">
                        {{ $property?->price }} <span
                            class="text-[32px] mt-3 ml-1 font-normal">{{ $property?->currency }}</span></p>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-12 xl:gap-10 mb-20">
            <div class="xl:col-span-7 col-span-12">
                <div class="mt-10">
                    <h1 class="font-semibold text-2xl">Description</h1>
                    <div class="mt-8">
                        {!! $property?->description !!}
                    </div>
                </div>
                <div class="mt-10">
                    <h1 class="font-semibold text-2xl">Address</h1>
                    <p class="mt-8 text-black font-normal">{{ $property?->property_location }},<br>
                        {{ $property?->city?->name }} , {{ $property?->country->name }}</p>
                </div>
                <div class="mt-10">
                    <h1 class="font-semibold text-2xl">Agent</h1>
                    <p class="mt-8 text-black font-normal">{{ $property?->agent?->name }}</p>
                    <p class="mt-2 text-black font-normal">{{ $property?->agent?->phone_number }}</p>
                    <p class="mt-1 text-black font-normal">{{ $property?->agent?->email }}</p>
                </div>
            </div>
            <div class="xl:col-span-5 col-span-12">
                <div
                    class="mt-[30px] w-[408px]  h-[120px] border rounded-2xl px-[20px] hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] bg-white">
                    <div class="flex mt-4 items-center gap-6">
                        <div>
                            <img src="{{ asset('uploads/agencies/logos/' . $property->agency->image) }}" alt=""
                                class="rounded-lg w-[100px] h-[85px]">
                        </div>
                        <div>
                            <h1 class="text-[18px] font-semibold text-primary leading-none mb-3">
                                {{ $property?->agency->agency_name }}</h1>
                            <a href="{{ route('agency.detail', ['agency' => $property->agency->id]) }}"
                                class="px-5 py-2 bg-primary hover:bg-primaryHover text-white rounded-lg">View Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
@endsection
