@extends('layouts.app')
@section('content')
    @php
        $bgImage = asset('images/residential-banner.png'); // Default image
        $website = \App\Models\Website::all();
        if (isset($website)) {

            $imageValue = $website->where('key', 'about-topbanner-img')->first()->value ?? '';
            $bgImage = $imageValue !== '' ? asset($imageValue) : asset('images/residential-banner.png');
    } @endphp

   <section class="relative text-center text-white lg:h-[243px] h-auto bg-cover bg-center"
        style="background-image: url('{{ $bgImage }}');height:500px;">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="absolute inset-0 flex flex-col items-start justify-end">
            <div class="mt-[130px] lg:mb-0 mb-5  flex items-start px-5">

                 <div class="mt-[130px] lg:mb-0 mb-5 container flex items-start">
            <h1 class="md:text-[56px] text-[30px] font-bold">Terms & Conditions</h1>
        </div>
                </div>

            </div>
        </div>
    </section>
    <section class="sm:mt-32 mt-20 container">
        <div class="grid grid-cols-12">
            <div class="xl:col-span-8 col-span-12">
                <p class="text-base text-secondary font-normal">{!! trans_db('translation.company overview') !!}</p>
                <h1 class="text-[32px] text-primary font-bold mt-2">{!! trans_db('translation.company-overview-title') !!}</h1>
                <div class="mt-6 sm:w-[80%]">{!! trans_db("translation.company-overview-description-text-1") !!}</div>

                <div class="mt-6 sm:w-[80%]">{!! trans_db("translation.company-overview-description-text-2") !!}</div>
            </div>
            <div class="xl:col-span-4 col-span-12 xl:mt-0 mt-10">
                <!-- <img style="background-color: grey;" src="/images/about-us.jpg" alt="" class=" cw-full lg:w-1/2 h-[457px] xl:h-full rounded-2xl object-cover"> -->
            </div>
        </div>
    </section>


    <!-- <section class="sm:mt-[108px] mt-20 container   py-10">
        <h1 class="text-[32px] font-bold text-black">{{__("translation.target-market")}}</h1>
        <div class="grid sm:grid-cols-2 grid-cols-1 gap-7 mt-11">
            <div class=" rounded-2xl ">
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.target-market-text")}}
                </p>
            </div>
            <div class="h-[500px]">
                <img src="/images/target-market.webp" alt="Target Market Image"
                    class="object-cover h-full w-full rounded-2xl ">
            </div>
        </div>

    </section> -->




  <br/>
@endsection
@push('styles')
    <style>
        .map-container {
            display: flex;

        }

        .map-container div {
            width: 50%;
        }

        @media screen and (max-width: 768px) {
            .map-container {
                flex-direction: column;
                flex-wrap: wrap;

            }

            .map-container div {
                width: 100%;
            }

        }
    </style>
@endpush
@push('scripts')
    <script type="module"
        src="https://cdn.jsdelivr.net/gh/lekoala/formidable-elements@master/dist/count-up.min.js"></script>


@endpush
