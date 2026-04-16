@props(['sliders'])
<section class="relative overflow-hidden">
    <div class="swiper-hero-images w-full sm:h-[600px] h-[407px]">
        <div class="swiper-wrapper">
            @if ($sliders && count($sliders) > 0)
               @foreach ($sliders as $item)
               

                <div class="swiper-slide relative swiper-slide-prev" role="group" aria-label="3 / 3" data-swiper-slide-index="0" style="width: 1128px; margin-right: 20px;">
                    <img src="{{ asset($item->image_path) }}" alt="Property Image" class="w-full sm:h-[600px] h-[407px] object-cover">

                                            <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40">
                            <h2 class="text-white text-2xl md:text-4xl font-bold text-center px-4">
                                 {{ $item->title }}
                            </h2>
                        </div>
            <div style="padding-top: 100px;" class="d-none-m absolute inset-0 flex items-center justify-center bg-black bg-opacity-40">
                            <h2 class="text-white text-2xl  md:text-4xl font-bold text-center px-4">
                                 {{ $item->description }}
                            </h2>
                        </div>

                        <style>
                            @media (min-width: 300px) and (max-width: 500px) {
                                .d-none-m {
                                    display: none !important;
                                }
                                }

                        </style>
                                    </div>


            @endforeach
            @else
                @for ($i = 0; $i < 4; $i++)
                    <div class="swiper-slide">
                        <img src="{{ asset('/images/hero-banner.png') }}" alt="Property Image"
                            class="w-full sm:h-[478px] h-[407px] object-cover">
                    </div>
                @endfor
            @endif
        </div>
        <!-- Add Pagination -->
        <div class="swiper-pagination"></div>
    </div>

    <!-- Static Text Section (optional) -->
    <div class="absolute top-0 mt-[146px] container w-full text-white flex flex-col justify-center items-center rounded-lg text-sm"
        style="z-index: 1">
        <h1
            class="text-[43px] lg:text-[64px] md:text-[50px] text-center font-bold sm:leading-[82px] leading-[48px] w-full">
            <!-- {{ __('translation.find your perfect home') }} -->
        </h1>
        <p class="sm:text-lg text-xs md:text-2xl mt-4 font-normal sm:leading-[32px] leading-none text-center w-full">
            <!-- {{ __('translation.discover your dream property with ease') }} -->
        </p>
    </div>
</section>
<section>
    <div class="mt-9 container" id="search-filter">
        <div class="sm:px-0 sm:py-0 px-2 py-5 sm:bg-white bg-[#F1F1F1] rounded-[10px]">
            <div class="w-full flex sm:justify-start justify-center">
                <div class="flex sm:w-full w-[245px] tabs bg-primary sm:bg-transparent rounded-[57px] p-1 sm:rounded-none sm:p-0"
                    id="filter-types">

                    <button
                        class=" active hover:bg-primaryHover sm:w-[77px] sm:h-[54px] w-[60px] h-[37px] text-sm text-white bg-primary focus:outline-none sm:rounded-tl-lg sm:rounded-none rounded-[48px] rtl:sm:rounded-tr-lg rtl:sm:rounded-tl-none"
                        data-filter-type="all">All</button>
                    <button style="margin-left:10px;" 
                        class=" hover:bg-primaryHover sm:w-[116px] sm:h-[54px] w-[96px] h-[37px] text-sm text-white bg-primary focus:outline-none sm:rounded-none rounded-[48px]"
                        data-filter-type="sell">{{ __('translation.buy') }}</button>
                    <button
                        class=" sm:w-[118px] hover:bg-primaryHover sm:h-[54px] w-[100px] h-[37px] text-sm text-white bg-primary focus:outline-none sm:rounded-tr-lg sm:rounded-none rounded-[48px] rtl:sm:rounded-tl-lg rtl:sm:rounded-tr-none"
                        data-filter-type="rent">{{ __('translation.rent') }}</button>

                </div>
            </div>
            <div
                class="bg-white text-black px-5 sm:py-3 sm:rounded-bl-lg sm:rounded-r-lg sm:rounded-none rounded-[44px] shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] w-full sm:mt-0 mt-3 position-relative">

                <x-filters route='home'></x-filters>
                {{-- <div class="tab-content-banner" id="tab-banner-1">
                    <x-filters route='home'></x-filters>
                </div>
                <div class="tab-content-banner hidden" id="tab-banner-2">
                    <x-filters route='home'></x-filters>
                </div>
                <div class="tab-content-banner hidden" id="tab-banner-3">
                    <x-filters route='home'></x-filters>
                </div> --}}
            </div>
        </div>
    </div>
</section>