@php
    $banner = \DB::table('banners')
        ->where('type', 'join_us_banner')
        ->first();
@endphp

<div class="relative bg-cover bg-center xl:h-[188px] h-auto"
     style="background-image: url('{{ $banner?->image_path ? asset($banner->image_path) : asset("default-banner.jpg") }}');">
    <div class="absolute inset-0 bg-black opacity-60"></div>
    <div class="container relative flex sm:flex-row flex-col sm:justify-between gap-5 sm:pb-0 pb-6 pt-6 items-center h-full text-white">
        <h1 class="md:text-[26px] lg:text-[32px] text-[20px] flex text-center sm:text-start font-bold lg:leading-[41px] lg:max-w-[40%] sm:max-w-[50%]">
            {{ __('translation.reach thousands of potential buyers and renters') }}
        </h1>
        <a href="{{ route('register') }}"
           class="bg-primary hover:bg-primaryHover text-white font-semibold lg:w-[311px] w-[250px] h-[50px] lg:h-[75px] flex justify-center items-center rounded-lg md:text-[18px] text-sm">
            {{ __('translation.register Now - Start Listing') }}
        </a>
    </div>
</div>
