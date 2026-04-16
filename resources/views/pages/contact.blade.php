@extends('layouts.app')

@section('title', $seo->seo_title ?? 'Contact Us')
@section('meta_description', $seo->meta_description ?? 'Get in touch with us')

@section('content')
@php
$bgImage = asset('images/residential-banner.png'); // Default image
$website = \App\Models\Website::all();
if (isset($website)) {

    $imageValue = $website->where('key', 'contact-topbanner-img')->first()->value ?? '';
    $bgImage = $imageValue !== '' ? asset($imageValue) : asset('images/residential-banner.png');
} @endphp

  
  <section class="relative text-center text-white lg:h-[243px] h-auto bg-cover bg-center"
        style="background-image: url('{{ $bgImage }}');height:500px;">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="absolute inset-0 flex flex-col items-start justify-end">
            <div class="mt-[130px] lg:mb-0 mb-5  flex items-start px-5">

                 <div class="mt-[130px] lg:mb-0 mb-5 container flex items-start">
            <h1 class="md:text-[56px] text-[30px] font-bold"> {{ __('translation.contact-us') }}</h1>
        </div>   
                </div>

            </div>
        </div>
    </section>

<section class="mt-[113px] container">
    <div class="grid grid-cols-12 lg:gap-10">
        <div class="lg:col-span-4 col-span-12">
            <h1 class="text-primary text-[32px] font-semibold">{{ __('translation.contacts') }}</h1>
            <div class="relative lg:h-[706px]  bg-[#F8F9FA] rounded-2xl mt-10 p-[30px]">
                
                <h1 class="text-primary font-semibold xl:text-[20px] lg:text-[18px] sm:text-[20px] text-base"><a href="mailto:info@Sombuyandrent.com" ><i style="padding;right:3px;" class="bx bx-envelope text-[20px]"></i> info@Sombuyandrent.com</a></h1>
                <p class="mt-7 text-primary font-semibold xl:text-[20px] lg:text-[18px] sm:text-[20px] text-base">
                  <!-- First Number: WhatsApp -->
                  <i class="bx bxl-whatsapp text-[20px] text-blue-600 "></i>
                  <a href="https://wa.me/252615503090" target="_blank" class="text-blue-600">+252 61 550 3090</a><br>

                  <!-- Second Number: WhatsApp -->
                  <i class="bx bxl-whatsapp text-[20px] text-blue-600"></i>
                  <a href="https://wa.me/447506460919" target="_blank" class="text-blue-600">+447 50 646 0919</a><br>

                  <!-- Third Number: Phone Call -->
                   <i class="bx bxl-whatsapp text-[20px] text-blue-600 "></i>
                  <a href="https://wa.me/201080033733" target="_blank" class="text-blue-600">+201 08 003 3733</a>
                </p>

                <h1 class="mt-8 font-semibold text-primary  xl:text-[20px] lg:text-[18px] sm:text-[20px] text-base"><i class="bx bx-map text-[20px]"></i> {{ __('translation.headquarters address') }}</h1>
                <p style="padding-bottom: 15px;" class="text-black font-normal  xl:text-[20px] lg:text-[18px] sm:text-[20px] text-base">Airport road km4 </br> P.O.Box 114 </br> Mogadishu, Somalia </p>

                
                 <p  class="text-black font-normal  xl:text-[20px] lg:text-[18px] sm:text-[20px] text-base">288 Lordship Lane </br>Tottenham N17 7QU</br>London, United kingdom</p>
                
                <div class="">
                    <style>
                      .responsive-img {
    width: 60%;
}

@media (min-width: 768px) {
    .responsive-img {
        width: 70%;
    }
}

@media (min-width: 1024px) {
    .responsive-img {
        margin-top:20px;
        width:40%;
    }
}

@media (min-width: 1280px) {
    .responsive-img {
        width: 40%;
    }
}

@media (min-width: 1366px) {
    .responsive-img {
        width: 45%;
    }
}
@media (min-width: 1440px) {
    .responsive-img {
        width: 35%;
    }


    @media (min-width: 2560px) {
    .responsive-img {
        width: 25%;
    }
    @media (min-width: 2730px) {
    .responsive-img {
        width: 25%;
    }

    @media (min-width: 3000px) {
    .responsive-img {
        width: 25%;
    }
}





                    </style>
                    <img class=" responsive-img" src="{{ asset('images/247.png') }}">
                </div>
                <div class="lg:absolute lg:bottom-7 bottom-0 lg:mt-0 mt-8">
                    <h1 class="text-[18px] font-normal text-black">{{ __('translation.follow us') }}</h1>
                    <div class="mt-4 flex gap-4">
                        <div class="w-[32px] h-[32px] bg-primary hover:bg-primaryHover cursor-pointer flex justify-center items-center rounded">

                            <a target="_blank" href="https://web.facebook.com/SombuyandrentPropertyFinder"><i style="padding-top: 7px; font-size: 20px;" class='bx bxl-facebook text-[18px] text-white'></i></a>
                        </div>
                        <div class="w-[32px] h-[32px] bg-primary hover:bg-primaryHover cursor-pointer flex justify-center items-center rounded">
                            <a target="_blank"  href="https://youtube.com/@sombuyandrent?si=3BjsAcA_nf6fIEVc"><i style="padding-top: 7px; font-size: 20px;" class='bx bxl-youtube text-[18px] text-white' ></i></a>
                        </div>
                        <div class="w-[32px] h-[32px] bg-primary hover:bg-primaryHover cursor-pointer flex justify-center items-center rounded">
                          <a target="_blank"  href="https://www.linkedin.com/company/sombuyandrent"> <i style="padding-top: 7px; font-size: 20px;" class='bx bxl-linkedin text-[18px] text-white'></i></a>
                        </div>
                        <div class="w-[32px] h-[32px] bg-primary hover:bg-primaryHover cursor-pointer flex justify-center items-center rounded">
                          <a target="_blank"  href="https://x.com/sombuyrent?s=11">  <i style="padding-top: 7px; font-size: 20px;" class='fa-brands fa-x-twitter text-[18px] text-white'></i></a>
                        </div>
                        <div class="w-[32px] h-[32px] bg-primary hover:bg-primaryHover cursor-pointer flex justify-center items-center rounded">
                          <a target="_blank"  href="https://www.instagram.com/sombuyandrentpropertyfinder/">  <i style="padding-top: 7px; font-size: 20px;" class='bx bxl-instagram text-[18px] text-white'></i></a>
                        </div>
                        <div class="w-[32px] h-[32px] bg-primary hover:bg-primaryHover cursor-pointer flex justify-center items-center rounded">
                          <a target="_blank"  href="https://www.tiktok.com/@sombuyandrent">  <i style="padding-top: 7px; font-size: 20px;" class='bx bxl-tiktok text-[18px] text-white'></i></a>
                        </div>
                       <!--  <div class="w-[32px] h-[32px] bg-primary hover:bg-primaryHover cursor-pointer flex justify-center items-center rounded">
                            <i class='bx bxl-youtube text-[18px] text-white' ></i>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <div class="lg:col-span-8 col-span-12 lg:mt-0 mt-10" >
            <h1 class="text-primary text-[32px] font-semibold" style="margin-left:25px;">{{ __('translation.get in touch') }}</h1>
            <x-submit-form route='contact' enquiry_sent_route="{{ route('enquiry.store') }}"></x-submit-form>
        </div>
    </div>
</section>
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
<section class="mt-28">
    <x-start-listing :website="$website"></x-start-listing>
</section>
@endsection
