@extends('layouts.app')

@section('title', $seo->seo_title ?? 'About Us')
@section('meta_description', $seo->meta_description ?? 'Learn more about us')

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
            <h1 class="md:text-[56px] text-[30px] font-bold">About Us</h1>
        </div>   
                </div>

            </div>
        </div>
    </section>
    <section class="sm:mt-32 mt-20 container">
        <div class="grid grid-cols-12">
            <div class="xl:col-span-8 col-span-12">
                <p class="text-base text-secondary font-normal">{{__('translation.company overview')}}</p>
                <h1 class="text-[32px] text-primary font-bold mt-2">{{__('translation.company-overview-title') }}</h1>
               
                <p class="mt-6 sm:w-[80%]">{{__("translation.company-overview-description-text-1")}}</p>
                  <p class="mt-6 sm:w-[80%]">{{__("translation.company-overview-description-text")}}</p>
                <p class="mt-6 sm:w-[80%]">{{__("translation.company-overview-description-text-2")}}</p>
            </div>
            <div class="xl:col-span-4 col-span-12 xl:mt-0 mt-10">
                <img style="background-color: grey;" src="/images/about-us.jpg" alt="" class=" cw-full lg:w-1/2 h-[457px] xl:h-full rounded-2xl object-cover">
            </div>
        </div>
    </section>
    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="text-[32px] font-bold text-primary">{{ __('translation.statistics') }}</h2>
        <div class="grid md:grid-cols-3 grid-cols-1 gap-7 mt-11 items-center justify-center text-center">
            
            <div class="flex justify-center">
                <div
                    class="bg-primary text-white rounded-l-2xl rtl:rounded-l-none rtl:rounded-r-2xl flex justify-center items-center xl:w-[250px] lg:w-[160px] md:w-[140px] w-[120px] p-5">
                    <h2 class="sm:text-[32px] text-[26px] font-normal">{{ __('translation.cities') }}</h2>
                </div>
                <div class="relative">
                    <img src="/images/about-card-3.png" alt="Building Image"
                        class="object-cover h-full w-full rounded-r-2xl rtl:rounded-r-none rtl:rounded-l-2xl">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <span class="text-white sm:text-[64px] text-[35px] font-bold"><count-up>30</count-up>+</span>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div
                    class="bg-primary text-white rounded-l-2xl rtl:rounded-l-none rtl:rounded-r-2xl flex justify-center items-center xl:w-[250px] lg:w-[160px] md:w-[140px] w-[120px] p-5">
                    <h2 class="sm:text-[32px] text-[26px] font-normal">{{ __('translation.agencies') }}</h2>
                </div>
                <div class="relative">
                    <img src="/images/about-card-4.png" alt="Building Image"
                        class="object-cover h-full w-full rounded-r-2xl rtl:rounded-r-none rtl:rounded-l-2xl">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <span class="text-white sm:text-[64px] text-[35px] font-bold"><count-up>100</count-up>+</span>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div
                    class="bg-primary text-white rounded-l-2xl rtl:rounded-l-none rtl:rounded-r-2xl flex justify-center items-center xl:w-[250px] lg:w-[160px] md:w-[140px] w-[120px] p-5">
                    <h2 class="sm:text-[32px] text-[26px] font-normal">{{ __('translation.listings') }}</h2>
                </div>
                <div class="relative">
                    <img src="/images/about-card-1.png" alt="Building Image"
                        class="object-cover h-full w-full rounded-r-2xl rtl:rounded-r-none rtl:rounded-l-2xl">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <span class="text-white sm:text-[64px] text-[35px] font-bold"><count-up>41</count-up>K+</span>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div
                    class="bg-primary text-white rounded-l-2xl rtl:rounded-l-none rtl:rounded-r-2xl flex justify-center items-center xl:w-[250px] lg:w-[160px] md:w-[140px] w-[120px] p-5">
                    <h2 class="sm:text-[32px] text-[26px] font-normal">{{ __('translation.places sold') }}</h2>
                </div>
                <div class="relative">
                    <img src="/images/about-card-2.png" alt="Building Image"
                        class="object-cover h-full w-full rounded-r-2xl rtl:rounded-r-none rtl:rounded-l-2xl">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <span class="text-white sm:text-[64px] text-[35px] font-bold"><count-up>890</count-up>+</span>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div
                    class="bg-primary text-white rounded-l-2xl rtl:rounded-l-none rtl:rounded-r-2xl flex justify-center items-center xl:w-[250px] lg:w-[160px] md:w-[140px] w-[120px] p-5">
                    <h2 class="sm:text-[32px] text-[26px] font-normal">{{ __('translation.agents') }}</h2>
                </div>
                <div class="relative">
                    <img src="/images/about-card-4.png" alt="Building Image"
                        class="object-cover h-full w-full rounded-r-2xl rtl:rounded-r-none rtl:rounded-l-2xl">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <span class="text-white sm:text-[64px] text-[35px] font-bold"><count-up>100</count-up>+</span>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <div
                    class="bg-primary text-white rounded-l-2xl rtl:rounded-l-none rtl:rounded-r-2xl flex justify-center items-center xl:w-[250px] lg:w-[160px] md:w-[140px] w-[120px] p-5">
                    <h2 class="sm:text-[32px] text-[26px] font-normal">{{ __('translation.country') }}</h2>
                </div>
                <div class="relative">
                    <img src="/images/about-card-4.png" alt="Building Image"
                        class="object-cover h-full w-full rounded-r-2xl rtl:rounded-r-none rtl:rounded-l-2xl">
                    <div class="absolute inset-0 flex justify-center items-center">
                        <span class="text-white sm:text-[64px] text-[35px] font-bold"><count-up>100</count-up>+</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="sm:text-[40px] text-[32px] font-bold text-center text-primary">{{__("translation.mission-and-vision")}}</h2>
        <div class="grid md:grid-cols-2 grid-cols-1 gap-7 mt-11">
            <div class="rounded-2xl shadow-lg p-5 bg-[#F2F7FC]">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.mission")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.mission-text")}}
                </p>
            </div>
            <div class="rounded-2xl shadow-lg p-5 bg-[#F2F7FC]">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.vision")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.vision-text")}}
                </p>
            </div>
        </div>
    </section>
    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="sm:text-[40px] text-[32px] font-bold text-center text-primary">{{__("translation.our-services")}}</h2>
        <div class="grid md:grid-cols-2 grid-cols-1 gap-7 mt-11">
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-services-item-1-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-services-item-1-text")}}
                </p>
            </div>
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-services-item-2-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-services-item-2-text")}}
                </p>
            </div>
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-services-item-3-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-services-item-3-text")}}
                </p>
            </div>
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-services-item-4-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-services-item-4-text")}}
                </p>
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

    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="sm:text-[40px] text-[32px] font-bold text-center text-primary">Our Competitive Edge</h2>
        <div class="grid md:grid-cols-2 grid-cols-1 gap-7 mt-11">
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-competitive-edge-item-1-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-competitive-edge-item-1-text")}}
                </p>
            </div>
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-competitive-edge-item-2-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-competitive-edge-item-2-text")}}
                </p>
            </div>
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-competitive-edge-item-3-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-competitive-edge-item-3-text")}}
                </p>
            </div>
            <div
                class="p-5 bg-gradient-to-r from-[#F2F7FC] to-white rounded-2xl border-t-4 border-b-4 border-l-4 border-r-0 border-primary first:border-l-0">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.our-competitive-edge-item-4-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.our-competitive-edge-item-4-text")}}
                </p>
            </div>
        </div>
    </section>


    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="sm:text-[40px] text-[32px] font-bold text-center text-primary">{{__("translation.locations-and-global-presence")}}</h2>
        <h4 class="text-center mt-4 font-bold">{{__("translation.locations-and-global-presence-subtitle")}}</h4>
        <ul class="list-disc list-inside mt-4">
    <li>{{__("translation.locations-and-global-presence-text-1")}}</li>
            <li>{{__("translation.locations-and-global-presence-text-2")}}</li>
        </ul>
        <p>{{__("translation.locations-and-global-presence-text-3")}}</p>
        <section class="mt-28 container">
   <!-- <iframe class="w-full rounded-2xl"
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.64880575195!2d-122.4194153064925!3d37.7749295096503!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808580d64f4d186f%3A0x7f07e19a43f81275!2sSan%20Francisco%2C%20CA%2C%20USA!5e0!3m2!1sen!2sin!4v1623798089351!5m2!1sen!2sin"
    height="400" style="border:0;" loading="lazy"></iframe>  -->
    <div class="w-full  h-auto bg-[#F8F9FA] rounded-2xl   mt-10 lg:h-[1050px]" style="padding:40px;">
        <h2 class="text-primary font-bold" style="padding-bottom:30px;font-weight: bold; font-size: 20px;">Our Locations</h2>
     <img src="{{ asset('images/updatedfooter.png') }}" class="object-cover h-full w-full rounded-lg" alt="">
     <img src="{{ asset('images/footer2.png') }}" class="object-cover h-full w-full rounded-lg" alt="">

    </div>    
  
</section>
    </section>

    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="text-[32px] font-bold text-primary">{{__("translation.technology-and-innovation")}}</h2>
        <p class="mx-auto sm:w-3/4 w-11/12 mt-3">{{__("translation.technology-and-innovation-text-1")}}</p>
        <p class="mx-auto sm:w-3/4 w-11/12 mt-3">{{__("translation.technology-and-innovation-text-2")}}</p>
        <p class="mx-auto sm:w-3/4 w-11/12 mt-3">{{__("translation.technology-and-innovation-text-3")}}</p>
    </section>


    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="sm:text-[40px] text-[32px] font-bold text-center text-primary">{{__("translation.social-responsibility")}}</h2>
        <div class="grid md:grid-cols-2 grid-cols-1  mt-11">
            <div class="rounded-2xl   bg-[#F2F7FC] col-span-1">
                <img src="{{ asset('images/graphic-designer.jpg') }}" class="object-cover w-full h-full rounded-lg" alt="">
            </div>
            <div class="rounded-2xl  bg-[#F2F7FC] col-span-1 p-5">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.social-responsibility-1-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.social-responsibility-1-text")}}
                </p>
            </div>
        </div>
        <div class="grid md:grid-cols-2 grid-cols-1 ">
            <div class="rounded-2xl   bg-[#F2F7FC] col-span-1 p-5">
                <h3 class="text-[32px] font-bold text-primary">{{__("translation.social-responsibility-2-title")}}</h3>
                <p class="text-[16px] font-normal mt-4">
                    {{__("translation.social-responsibility-2-text")}}
                </p>
            </div>
            <div class="rounded-2xl  bg-[#F2F7FC] col-span-1">
                <img src="{{ asset('images/finances.jpg') }}" class="object-cover w-full h-full rounded-lg" alt="">
            </div>
        </div>
    </section>

    <style>
        .custom-border {
            border: 2px solid #00009f;
        }
        .custom-border-top {
            border-top: 1px solid #00009f;
        }
        .custom-border-left {
            border-left: 1px solid #00009f;
        }
        .custom-border-right {
            border-right: 1px solid #00009f;
        }
        .custom-border-bottom {
            border-bottom: 1px solid #00009f;
        }
        .custom-border-none {
            border: none !important;
        }

            @media (max-width: 768px) {
                .custom-border-bottom {
                    border-bottom: none;
                }
                .custom-border-right {
                    border-right: none;
                }
                .custom-border-left {
                    border-left: none;
                }
                .custom-border-top {
                    border-top: none;
                }
            }
        </style>
    </style>
    <section class="sm:mt-[108px] mt-20 container">
        <h2 class="sm:text-[40px] text-[32px] font-bold text-center text-primary">{{__("translation.future-goals")}}</h2>
        <div class="grid md:grid-cols-2 grid-cols-1  mt-11">
            <div class=" border-primary border-r-[1px] p-5 custom-border-right custom-border-bottom">
                <div class="rounded-2xl shadow-lg p-5 bg-[#F2F7FC] ">
                    <h3 class="text-[32px] font-bold text-primary">{{__("translation.future-goals-1-title")}}</h3>
                    <p class="text-[16px] font-normal mt-4">
                        {{__("translation.future-goals-1-text")}}
                    </p>
                </div>
            </div>
            <div class=" border-primary  p-5 custom-border-bottom" >
                <div class="rounded-2xl shadow-lg p-5 bg-[#F2F7FC]">
                    <h3 class="text-[32px] font-bold text-primary">{{__("translation.future-goals-2-title")}}</h3>
                    <p class="text-[16px] font-normal mt-4">
                        {{__("translation.future-goals-2-text")}}
                    </p>
                </div>
            </div>
            <div class=" border-primary custom-border-right p-5" >
                <div class="rounded-2xl shadow-lg p-5 bg-[#F2F7FC]" >
                    <h3 class="text-[32px] font-bold text-primary">{{__("translation.future-goals-3-title")}}</h3>
                    <p class="text-[16px] font-normal mt-4">
                        {{__("translation.future-goals-3-text")}}
                    </p>
                </div>
            </div>
            <div class=" border-primary  p-5">
                <div class="rounded-2xl shadow-lg p-5 bg-[#F2F7FC]">
                    <h3 class="text-[32px] font-bold text-primary">{{__("translation.future-goals-4-title")}}</h3>
                    <p class="text-[16px] font-normal mt-4">
                        {{__("translation.future-goals-4-text")}}
                    </p>
                </div>
            </div>
        </div>
    </section>


    <section id="map" class="sm:mt-[108px] mt-20 container">

       <!--  <div class="map-container flex items-center gap-7 justify-between rounded-2xl shadow-xl mt-11 p-5">
            <div class="w-[40%] h-[500px] p-5">
                <h2 class="text-[32px] font-bold">{{__("translation.head-office-map-1-title")}}</h2>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"> <i class="bx bx-map"></i> {{__("translation.address")}}</p>
                    <p class="text-[16px] font-normal">{{__("translation.head-office-map-1-address")}}</p>
                </div>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"><i class="bx bx-phone"></i> {{__("translation.phone")}}</p>
                    <p class="text-[16px] font-normal">+252615503090, +447506460919, +201080033733</p>
                </div>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"><i class="bx bx-mail-send"></i>{{__(("translation.email"))}}</p>
                    <p class="text-[16px] font-normal">info@sombuyandrent.com</p>
                </div>
            </div>
            <div class="w-[60%] h-[500px]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d15949.38436463604!2d45.297878696007814!3d2.017102011428591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s%3A%20airport%20road%20km4%20%2Cp.o.box%20114%2CMogadishu%2C%20Somalia%20!5e0!3m2!1sen!2sbd!4v1741289375836!5m2!1sen!2sbd"
                    style="width: 100%;" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe> 
                    <img src="{{ asset('uploads\about\about-1.png') }}" style="height: 300px;">
            </div>
        </div> -->
        <!-- <div class="map-container flex items-center gap-7 justify-between rounded-2xl shadow-xl mt-11 p-5">
            <div class="w-[60%] h-[500px]"> -->
                <!-- <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d233667.49930322517!2d90.25487367081577!3d23.781067238446077!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b087026b81%3A0x8fa563bbdd5904c2!2sDhaka!5e0!3m2!1sen!2sbd!4v1739750505570!5m2!1sen!2sbd"
                    style="width: 100%;" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                    <!-- <img src="{{ asset('uploads\about\about-2.png') }}" style="height: 300px;"> -->
            <!-- </div> -->
            <!-- <div class="w-[40%] h-[500px] p-5">
                <h4 class="text-[32px] font-bold">{{__("translation.head-office-map-2-title")}}</h4>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"> <i class="bx bx-map"></i> {{__("translation.address")}}</p>
                    <p class="text-[16px] font-normal">{{__("translation.head-office-map-2-address")}}</p>
                </div>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"><i class="bx bx-phone"></i> {{__("translation.phone")}}</p>
                    <p class="text-[16px] font-normal">+880 1234 5678</p>
                </div>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"><i class="bx bx-mail-send"></i> Email</p>
                    <p class="text-[16px] font-normal">K5w0R@example.com</p>
                </div>
            </div> -->
        <!-- </div> -->
        <!-- <div class="map-container flex items-center gap-7 justify-between rounded-2xl shadow-xl mt-11 p-5">
            <div class="w-[40%] h-[500px] p-5">
                <h2 class="text-[32px] font-bold">{{__("translation.head-office-map-3-title")}}</h2>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"> <i class="bx bx-map"></i> {{__("translation.address")}}</p>
                    <p class="text-[16px] font-normal">{{__("translation.head-office-map-3-address")}}</p>
                </div>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"><i class="bx bx-phone"></i> {{__("translation.phone")}}</p>
                    <p class="text-[16px] font-normal">+252615503090, +447506460919, +201080033733</p>
                </div>
                <div class="mt-4">
                    <p class="text-[20px] font-semibold"><i class="bx bx-mail-send"></i>{{__(("translation.email"))}}</p>
                    <p class="text-[16px] font-normal">info@sombuyandrent.com</p>
                </div>
            </div>
            <div class="w-[60%] h-[500px]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d15949.38436463604!2d45.297878696007814!3d2.017102011428591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s%3A%20airport%20road%20km4%20%2Cp.o.box%20114%2CMogadishu%2C%20Somalia%20!5e0!3m2!1sen!2sbd!4v1741289375836!5m2!1sen!2sbd"
                    style="width: 100%;" height="350" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div> -->
    </section>
    <section class="sm:mt-40 mt-32">
        <x-start-listing :website="$website"></x-start-listing>
    </section>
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
