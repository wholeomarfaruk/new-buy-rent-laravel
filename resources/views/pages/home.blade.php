@extends('layouts.app')

@section('title', $seo->seo_title ?? config('app.name'))
@section('meta_description', $seo->meta_description ?? 'Default home page description')

@push('head')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "SomBuyandRent",
  "url": "https://www.sombuyandrent.com",
  "description": "Find commercial and residential properties to rent or buy: apartments, hotels, offices & more. List your property or browse verified listings globally.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://www.sombuyandrent.com/properties?keyword={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
@endpush

@section('content')
    {{-- hero section --}}
    <x-main-hero :sliders="$sliders"></x-main-hero>
    {{-- hero section end --}}
<style>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 1; 
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.image-object {
  object-fit: cover !important;
}

@media (max-width: 768px) {
  .image-object {
    object-fit: cover !important;
  }
}

</style>



    {{-- Browse property section --}}
    <section class="container mx-auto mt-[85px]">
        <h1 class="sm:text-[32px] text-2xl font-bold text-black">{{ __('translation.browse properties') }}</h1>

<div class="flex sm:flex-row flex-col sm:gap-0 gap-5 mt-[31px] justify-between items-center">
    <div class="flex flex-wrap justify-start gap-4 w-full tab-buttons controls">
        
        <button
    class="filter py-3 px-5 text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg mixitup-control-active"
    data-filter="all">
    All
</button>

@foreach ($categories as $category)
    @php
        $locale = app()->getLocale();
        $text = match ($locale) {
            'ar' =>  $category->arabic_name,
            'so' =>  $category->somali_name,
            default => $category->name ?? '',
        };
    @endphp
    <button data-filter="{{ $category->id }}"
        class="filter py-3 px-5 text-base font-semibold border border-primary text-primary focus:outline-none rounded-lg">
        {{ $text }}
    </button>
@endforeach

    </div>

    <div class="sm:w-[127px] w-full">
        <a href="{{ route('properties') }}">
            <button
                class="w-full h-[55px] bg-primary hover:bg-primaryHover text-white text-base font-semibold rounded-lg">
                {{ __('translation.view all') }}
            </button>
        </a>
    </div>
</div>

     
 

<div class="w-full mt-8 homepageproperties">
    <div id="properties-container" class="grid 2xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-5">
        @foreach ($properties as $property)
            <x-property-card :property="$property" section="browse"></x-property-card>
        @endforeach
    </div>

    <!-- AJAX Pagination -->
    <div id="properties-pagination-home" style="display:none;">
        {{ $properties->links('vendor.pagination.simple-buttons') }}
    </div>
</div>





    </section>


    {{-- Browse property section end --}}

    {{-- register now section --}}
    <section class="mt-[85px]">
        @php
        

            if (isset($middleBanner)) {
              
                 $bgImage = $middleBanner->image_path;
        
        } @endphp

        <div class="relative bg-cover bg-center sm:h-[600px] h-screen parallax-section"
            style="background-image: url('{{ $bgImage }}');">
            <div class="absolute inset-0 bg-black opacity-60"></div>
            <div class="container relative flex flex-col items-center justify-center h-full text-center text-white">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold sm:leading-[62px] max-w-2xl">
                    {{ __('translation.reach thousands of potential buyers and renters') }}
                </h1>
                <p class="text-[20px] font-normal mt-6 max-w-2xl sm:leading-[26px]">
                    {{ __('translation.easily list your property and connect with a vast audience. We ensure attracting serious buyers and renters quickly. Start today and take the first step toward a successful sale or rental!') }}
                </p>
                <a href="{{ route('register') }}"
                    class="bg-primary hover:bg-primaryHover text-white font-semibold mt-16 w-[254px] h-[55px] flex justify-center items-center rounded-lg text-[15px]">
                    {{ __('translation.register Now - Start Listing') }}
                </a>
            </div>
        </div>
    </section>
    {{-- register now section end --}}

    {{-- top agent section --}}
    <section class="mt-[85px] container mx-auto">
        <h1 class="sm:text-[32px] text-2xl font-bold text-black">{{ __('translation.top agents') }}</h1>
        <div class="relative mt-[30px]">
            <div class="swiper-top-agents overflow-hidden p-1">
                <div class="swiper-wrapper">
                    @foreach ($topAgents as $topAgent)
                        <div class="swiper-slide">
                            <a href="{{ route('agent.detail', $topAgent->id) }}">
                                <div
                                    class="hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] rounded-2xl hover:cursor-pointer">
                                    <img src="{{ asset('uploads/agents/photos/' . $topAgent->photo) }}"
                                        alt="Property Image" class="w-full h-[200px] image-object rounded-t-2xl">
                                    <div class="p-4 rounded-b-2xl border">
                                        <p class="text-2xl font-semibold text-black line-clamp-2 overflow-hidden text-ellipsis">

                                            @php
                                                $locale = app()->getLocale();
                                                $textAgent = match ($locale) {
                                                    'ar' =>  $topAgent->ar_name,
                                                    'so' =>  $topAgent->so_name,
                                                    default => $topAgent->name ?? '',
                                                };
                                            @endphp
                                            {{ $textAgent }}</p>
                                        <p class="text-base text-primary font-semibold mt-3 line-clamp-2 overflow-hidden text-ellipsis">
                                            {{ $topAgent->agency->agency_name }}</p>
                                        <p class="text-xs text-black font-normal mt-[9px]">

                                             @php
                                                $locale = app()->getLocale();
                                                $textAgentState = match ($locale) {
                                                    'ar' =>  $topAgent->ar_state,
                                                    'so' =>  $topAgent->so_state,
                                                    default => $topAgent->state ?? '',
                                                };
                                            @endphp
                                            @php
                                                $locale = app()->getLocale();
                                                $textAgentCity = match ($locale) {
                                                    'ar' =>  $topAgent->ar_city,
                                                    'so' =>  $topAgent->so_city,
                                                    default => $topAgent->city ?? '',
                                                };
                                            @endphp
                                            {{ ucfirst($textAgentState) }},
                                            {{ ucfirst($textAgentCity) }}
                                        </p>
                                        <div class="flex items-center gap-[10px] mt-4">
                                            <a href="tel:{{ $topAgent->phone_number }}">
                                                <button
                                                    class="flex justify-center items-center gap-2 w-[110px] h-[45px] border border-primary rounded-lg hover:bg-[#EAEAFF]">
                                                    <i class='bx bxs-phone text-primary text-[22px]'></i>
                                                    <p class="text-primary text-[15px] font-semibold">
                                                        {{ __('translation.call') }}
                                                    </p>
                                                </button>
                                            </a>
                                            <a href="mailto:{{ $topAgent->email }}">
                                                <button
                                                    class="flex justify-center items-center gap-2 w-[110px] h-[45px] border border-primary rounded-lg hover:bg-[#EAEAFF]">
                                                    <i class='bx bxs-envelope text-primary text-[22px]'></i>
                                                    <p class="text-primary text-[15px] font-semibold">
                                                        {{ __('translation.email') }}
                                                    </p>
                                                </button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="top-swiper-navigation">
                    <div class="swiper-button-next top-agent-next right-to-left-next"></div>
                    <div class="swiper-button-prev top-agent-prev right-to-left-prev"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- top agent section end --}}

    {{-- Media center section --}}
    <section class="mt-[85px] container mx-auto">
        <div class="flex justify-between items-center">
            <h1 class="sm:text-[32px] text-xl font-bold text-black">{{ __('translation.media center') }}</h1>
            <div>
                <a href="{{ route('media-blogs.index') }}">
                    <button
                        class="sm:w-[127px] w-[110px] sm:h-[55px] h-[40px] bg-primary hover:bg-primaryHover text-white text-base font-semibold rounded-lg">{{ __('translation.view all') }}</button>
                </a>
            </div>
        </div>
        <x-media-center-blogs :blogs="$mediaBlogs"></x-media-center-blogs>
    </section>
    {{-- Media center section end --}}

    {{-- start listing section starts --}}
    <section class="mt-[86px]">
        <x-start-listing></x-start-listing>
    </section>
    {{-- start listing section ends --}}

    {{-- Frequently Asked Question --}}
    {{-- <section class="mt-[85px] mb-[85px] container mx-auto">
        <h1 class="sm:text-[32px] text-2xl font-bold text-black">Frequently Asked Questions</h1>
        <div class="tab-content-freq mt-[30px]" data-tab="1">
            <div class="grid lg:grid-cols-2 grid-cols-1 gap-5">
                <ul class="accordion" id="accordion-1">
                    <div class="flex flex-col gap-5 w-full">
                        <div>
                            <li class="accordion-item 2xl:p-5 p-4 border border-primary rounded-lg">
                                <div class="accordion-btn cursor-pointer relative">
                                    <div class="icon-wrapper flex justify-center items-center text-black absolute right-0 top-0  w-[10%]">
                                        <i class='bx bx-plus text-xl text-primary'></i>
                                    </div>
                                    <div class="flex flex-wrap justify-between items-center gap-4 relative faqs-accordian w-[90%]">
                                        <h1 class="text-primary sm:text-base text-sm font-semibold">How long does a web design project take?</h1>
                                    </div>
                                </div>
                                <div class="accordion-content mt-4 hidden">
                                    <h1 class="color-h1 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer mattis nunc augue vel lacinia erat euismod ut. Sed eleifend tellus nonole tincidunt aliquet. Fusce aliquam mi felis.</h1>
                                </div>
                            </li>
                        </div>
                        <div>
                            <li class="accordion-item 2xl:p-5 p-4 border border-primary rounded-lg">
                                <div class="accordion-btn cursor-pointer relative">
                                    <div class="icon-wrapper flex justify-center items-center text-black absolute right-0 top-0  w-[10%]">
                                        <i class='bx bx-plus text-xl text-primary'></i>
                                    </div>
                                    <div class="flex flex-wrap justify-between items-center gap-4 relative faqs-accordian w-[90%]">
                                        <h1 class="text-primary sm:text-base text-sm font-semibold">Do you provide ongoing support?</h1>
                                    </div>
                                </div>
                                <div class="accordion-content mt-4 hidden">
                                    <h1 class="color-h1 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer mattis nunc augue vel lacinia erat euismod ut. Sed eleifend tellus nonole tincidunt aliquet. Fusce aliquam mi felis.</h1>
                                </div>
                            </li>
                        </div>
                    </div>
                </ul>
                <ul class="accordion" id="accordion-2">
                    <div class="flex flex-col gap-5 w-full">
                        <div>
                            <li class="accordion-item 2xl:p-5 p-4 border border-primary rounded-lg">
                                <div class="accordion-btn cursor-pointer relative">
                                    <div class="icon-wrapper flex justify-center items-center text-black absolute right-0 top-0  w-[10%]">
                                        <i class='bx bx-plus text-xl text-primary'></i>
                                    </div>
                                    <div class="flex flex-wrap justify-between items-center gap-4 relative faqs-accordian w-[90%]">
                                        <h1 class="text-primary sm:text-base text-sm font-semibold">What factors affect the cost of web design?</h1>
                                    </div>
                                </div>
                                <div class="accordion-content mt-4 hidden">
                                    <h1 class="color-h1 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer mattis nunc augue vel lacinia erat euismod ut. Sed eleifend tellus nonole tincidunt aliquet. Fusce aliquam mi felis.</h1>
                                </div>
                            </li>
                        </div>
                        <div>
                            <li class="accordion-item 2xl:p-5 p-4 border border-primary rounded-lg">
                                <div class="accordion-btn cursor-pointer relative">
                                    <div class="icon-wrapper flex justify-center items-center text-black absolute right-0 top-0  w-[10%]">
                                        <i class='bx bx-plus text-xl text-primary'></i>
                                    </div>
                                    <div class="flex flex-wrap justify-between items-center gap-4 relative faqs-accordian w-[90%]">
                                        <h1 class="text-primary sm:text-base text-sm font-semibold">What is your web design process?</h1>
                                    </div>
                                </div>
                                <div class="accordion-content mt-4 hidden">
                                    <h1 class="color-h1 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer mattis nunc augue vel lacinia erat euismod ut. Sed eleifend tellus nonole tincidunt aliquet. Fusce aliquam mi felis.</h1>
                                </div>
                            </li>
                        </div>
                    </div>
                </ul>
            </div>
        </div>
    </section>   --}}
    {{-- Frequently Asked Question end --}}
    {{-- <script>
        // $(document).ready(function() {
        //     $(".faq-question").click(function() {
        //         $(".faq-answer").slideUp();
        //         $(".faq-icon").text("+");

        //         var answer = $(this).next(".faq-answer");
        //         if (!answer.is(":visible")) {
        //             answer.slideDown();
        //             $(this).find(".faq-icon").text("-");
        //         }
        //     });
        // });
        // $(document).ready(function() {
        //     function Accordion(el, multiple) {
        //         this.el = el || {};
        //         this.multiple = multiple || false;
        //         var links = this.el.find('.accordion-btn');
        //         links.on('click', {
        //             el: this.el,
        //             multiple: this.multiple
        //         }, this.dropdown);
        //     }

        //     Accordion.prototype.dropdown = function(e) {
        //         var $el = e.data.el;
        //         var $this = $(this);
        //         var $next = $this.next('.accordion-content');

        //         $next.slideToggle();
        //         $this.parent().toggleClass('open active');

        //         $this.find('i').toggleClass('bx-plus bx-x');
        //         if ($this.parent().hasClass('active')) {
        //             $this.closest('.accordion-item').css('background-color', '#FFFFFF');
        //             $this.closest('.accordion-item').find('.color-h1').css('color', 'black');
        //         } else {
        //             $this.closest('.accordion-item').css('background-color', '#FFFFFF');
        //             $this.closest('.accordion-item').find('.color-h1').css('color', 'black');
        //         }

        //         if (!e.data.multiple) {
        //             $el.find('.accordion-content').not($next).slideUp().parent().removeClass('open active')
        //                 .find('i').removeClass('bx-x').addClass('bx-plus');
        //             $el.find('.accordion-item').not($this.closest('.accordion-item')).css('background-color',
        //                 '#FFFFFF');
        //             $el.find('.accordion-item').not($this.closest('.accordion-item')).find('.color-h1').css(
        //                 'color', 'black');
        //         }
        //     }

        //     var accordion1 = new Accordion($('#accordion-1'), false);
        //     var accordion2 = new Accordion($('#accordion-2'), false);
        // });

        $(document).ready(function() {


                    $('.tab-button').click(function(e) {
                        // e.preventDefault();

                        var categoryName = $(this).data('tab');
                        console.log("Category:", categoryName);

                        $.ajax({
                            url: '/properties-ajax',
                            data: {
                                cat: categoryName
                            },
                            type: 'GET',
                            success: function(data) {
                                $('#properties-container').empty();

                                function getRelativeTime(date) {
                                    const now = new Date();
                                    const diffInSeconds = Math.floor((now -
                                        date) / 1000);
                                    const diffInMinutes = Math.floor(
                                        diffInSeconds / 60);
                                    const diffInHours = Math.floor(
                                        diffInMinutes / 60);
                                    const diffInDays = Math.floor(diffInHours /
                                        24);

                                    if (diffInDays > 0)
                                        return `${diffInDays} day${diffInDays > 1 ? 's' : ''} ago`;
                                    if (diffInHours > 0)
                                        return `${diffInHours} hour${diffInHours > 1 ? 's' : ''} ago`;
                                    if (diffInMinutes > 0)
                                        return `${diffInMinutes} minute${diffInMinutes > 1 ? 's' : ''} ago`;
                                    return `${diffInSeconds} second${diffInSeconds > 1 ? 's' : ''} ago`;
                                }

                                if (data.properties.length === 0) {
                                    $('#properties-container').html(
                                        '<p class="text-center text-black col-span-12">No properties found</p>'
                                    );
                                } else {
                                    data.properties.forEach(function(property) {
                                        const isForRent = property
                                            .type === 'Rent';
                                        const categoryClass = property
                                            .category.name ===
                                            'Residential' ?
                                            'bg-successed text-success' :
                                            property.category.name ===
                                            'Commercial' ?
                                            'bg-successed text-success' :
                                            property.category.name ===
                                            'Hotels' ?
                                            'bg-successed text-success' :
                                            'bg-successed text-success';

                                        const categoryLabel = property
                                            .category.name ===
                                            'Residential' ?
                                            'Residential' :
                                            property.category.name ===
                                            'Commercial' ?
                                            'Commercial' :
                                            property.category.name ===
                                            'Hotels' ?
                                            'Hotel' :
                                            'Development';

                                        var propertyHtml = `
                                    <a href="/properties/${property.id}">
                                        <div class="hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] rounded-2xl hover:cursor-pointer">
                                            <div class="relative">
                                                ${property.section === 'featured'
                                                    ? `
                                                            <img src="${property.images[0].path}" alt="Property Image" class="w-full h-[200px] object-cover rounded-t-2xl">
                                                            <div class="absolute top-4 right-4 bg-secondary text-white w-[81px] h-[36px] flex justify-center items-center rounded-lg text-sm">
                                                                ${isForRent ? 'For Rent' : 'For Sale'}
                                                            </div>
                                                        `
                                                    : `
                                                            <div class="relative swiper-property-images h-auto xl:w-[360px] 2xl:w-full overflow-hidden">
                                                                <div class="swiper-wrapper">
                                                                    ${property.images
                                                                        .map(image => `
                                                                        <div class="swiper-slide">
                                                                            <img src="${image.path}" alt="Property Image" class="w-full h-[200px] object-cover rounded-t-2xl">
                                                                        </div>
                                                                    `)
                                                                        .join('')}
                                                                </div>
                                                                <div class="swiper-button-next browse-property-next"></div>
                                                                <div class="swiper-button-prev browse-property-prev"></div>
                                                                <div class="swiper-pagination swiper-pagination-browse"></div>
                                                                <div class="absolute top-4 right-4 bg-secondary text-white w-[81px] h-[36px] flex justify-center items-center rounded-lg text-sm" style="z-index: 1">
                                                                    ${isForRent ? 'For Rent' : 'For Sale'}
                                                                </div>
                                                            </div>
                                                        `}
                                            </div>
                                            <div class="p-4 rounded-b-2xl border">
                                                <div class="text-xs ${categoryClass} font-semibold w-[84px] h-[28px] flex justify-center items-center rounded">
                                                    ${categoryLabel}
                                                                                                    </div>
                                                                                                   <p class="text-2xl font-bold mt-[10px] text-primary">
                                                        ${Number(property.price).toLocaleString()}
                                                        <span class="text-[18px] font-normal text-black">${property.currency}</span>
                                                        <span class="pt-[30px] text-[16px]">
                                                            ${property.type === 'Rent' ? '' : property.type === 'Sell' ? '' : ''}
                                                        </span>
                                                    </p>


                                                <p class="text-base text-primary font-semibold mt-3">${property.title}</p>
                                                <p class="text-xs text-black font-normal mt-[9px]">${property.city}, ${property.country}</p>
                                                <div class="flex items-center gap-[18px] mt-4 text-secondary text-xs font-semibold">
                                                    <div class="flex items-center gap-[6px]">
                                                        <img src="{{ asset('svgs/bed.svg') }}" alt="Property Image">
                                                        <p class="text-xs">${property.bedrooms}</p>
                                                    </div>
                                                    <div class="flex items-center gap-[6px]">
                                                        <img src="{{ asset('svgs/bath.svg') }}" alt="Property Image">
                                                        <p class="text-xs">${property.bathrooms}</p>
                                                    </div>
                                                    <div class="flex items-center gap-[6px]">
                                                        <img src="{{ asset('svgs/scale.svg') }}" alt="Property Image">
                                                        <p class="text-xs">${property.area} sqm</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                `;

                                        $('#properties-container')
                                            .append(propertyHtml);
                                    });
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                console.error("Error:", textStatus,
                                errorThrown);
                            }
                        });
                    });

        });
    </script> --}}
    <script>
        var currentRoute = "{{ Route::currentRouteName() }}";
    </script>
@endsection
@push('styles')
    <style>
        #filter-types .active {
            background-color: #fff;
            color: #000;
            font-weight: 600;
            position: relative;
        }

        #filter-types .active:after {
            content: "";
            display: block;
            width: 38px;
            height: 2px;
            background-color: #00009f;
            position: absolute;
            bottom: -3px;
            left: 50%;
            transform: translate(-50%);
        }

        .mixitup-control-active {
            background-color: #e0dede !important;

        }
    </style>
@endpush

@push('scripts')
    <script>
        // variables

        let country_select_value, city_select_value, area_name_select_value, city_select_options_parent,
            area_name_select_options_parent;

        const dcountry_select_value = $('#filter-country'); // value
        const dcity_select_value = $('#filter-city'); // value
        const darea_name_select_value = $('#filter-area_name'); // value
        const dcity_select_options_parent = $('#filter-city-options'); // options
        const darea_name_select_options_parent = $('#filter-area_name-options'); // options

        const mcountry_select_value = $('#mobile-filter-country'); // value
        const mcity_select_value = $('#mobile-filter-city'); // value
        const marea_name_select_value = $('#mobile-filter-area_name'); // value
        const mcity_select_options_parent = $('#mobile-filter-city-options'); // options
        const marea_name_select_options_parent = $('#mobile-filter-area_name-options'); // options

        function updateSelectValues() {
            if ($(window).width() < 640) {
                country_select_value = mcountry_select_value; // value
                city_select_value = mcity_select_value; // value
                area_name_select_value = marea_name_select_value; // value
                city_select_options_parent = mcity_select_options_parent; // options
                area_name_select_options_parent = marea_name_select_options_parent; // options
            } else {
                country_select_value = dcountry_select_value; // value
                city_select_value = dcity_select_value; // value
                area_name_select_value = darea_name_select_value; // value
                city_select_options_parent = dcity_select_options_parent; // options
                area_name_select_options_parent = darea_name_select_options_parent; // options
            }
        }

        $(window).resize(updateSelectValues);
        updateSelectValues(); // Initial call to set the values

        console.log("Desktop");
        console.log(city_select_options_parent);

        function getData() {
    if ($(window).width() < 640) {
        console.log("Mobile get location");

        const country_val = $("#mobile-filter-country").attr("data-filtervalue") || '';
        const city_val = $("#mobile-filter-city").attr("data-filtervalue") || '';
        const area_val = $("#mobile-filter-area_name").attr("data-filtervalue") || '';

        const country_select_value_data =
            country_val.toLowerCase() === 'location' || country_val.toLowerCase() === 'country'
                ? ''
                : country_val;

        const city_select_value_data =
            city_val.toLowerCase() === 'location' || city_val.toLowerCase() === 'city'
                ? ''
                : city_val;

        const area_name_select_value_data =
            area_val.toLowerCase() === 'location' || area_val.toLowerCase() === 'area'
                ? ''
                : area_val;

        // alert(city_select_value_data);

        return {
            country: country_select_value_data,
            city: city_select_value_data,
            area_name: area_name_select_value_data,
        };
    } else {
        const country_val = $("#filter-country").attr("data-filtervalue") || '';
        const city_val = $("#filter-city").attr("data-filtervalue") || '';
        const area_val = $("#filter-area_name").attr("data-filtervalue") || '';

        const country_select_value_data =
            country_val.toLowerCase() === 'location' || country_val.toLowerCase() === 'country'
                ? ''
                : country_val;

        const city_select_value_data =
            city_val.toLowerCase() === 'location' || city_val.toLowerCase() === 'city'
                ? ''
                : city_val;

        const area_name_select_value_data =
            area_val.toLowerCase() === 'location' || area_val.toLowerCase() === 'area'
                ? ''
                : area_val;

        return {
            country: country_select_value_data,
            city: city_select_value_data,
            area_name: area_name_select_value_data,
        };
    }
}


        // methods
        function getCities() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            let currentData = getData(); // Get latest data
            if (currentData.country == '' || currentData.country == null || currentData.country == undefined || currentData
                .country == 'All') {
                city_select_value.attr('data-filtervalue', '').text('City');
                area_name_select_value.attr('data-filtervalue', '').text('Area');
                console.log(currentData.country);
            }

            $.ajax({
                url: '{{ route('cities.getcities') }}',
                type: 'GET',
                dataType: 'json',
                data: {
                    country: currentData.country,
                },
                success: function(response) {
                    city_select_options_parent.empty();
                    city_select_options_parent.append(`
                    <li class="option">
                        <span class="option-text text-primary" data-filtervalue="">{{ __('translation.all') }}</span>
                    </li>
                `);
                    $.each(response, function(index, city) {
                        city_select_options_parent.append(`
                        <li class="option">
                            <span class="option-text text-primary" data-filtervalue="${city.name}">${city.name}</span>
                        </li>
                    `);
                    });
                    getAreas();
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        }

        function getAreas() {
          
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            

            let currentData = getData(); // Get latest data

            console.log(currentData)

            if (currentData.city == '' || currentData.city == null || currentData.city == undefined || currentData.city ==
                'All') {
                area_name_select_value.attr('data-filtervalue', '').text('Area');
                console.log(currentData.city);
            }
            $.ajax({
                url: '{{ route('areas.getareas') }}',
                type: 'GET',
                dataType: 'json',
                data: {
                    city: currentData.city,
                },
                success: function(response) {
                    area_name_select_options_parent.empty();
                    area_name_select_options_parent.append(`
                    <li class="option">
                        <span class="option-text text-primary" data-filtervalue="">{{ __('translation.all') }}</span>
                    </li>
                `);
                    $.each(response, function(index, area) {
                        area_name_select_options_parent.append(`
                        <li class="option">
                            <span class="option-text text-primary" data-filtervalue="${area.name}">${area.name}</span>
                        </li>
                    `);
                    });
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        }

        function dependable_location_handler() {
            getData()
            getCities();

        }
    </script>

    <script>
        var container = document.querySelector("#properties-container");
        if (container) {
            var mixitup = mixitup(container, {
                animation: {
                    effects: 'fade translateY(100px) rotateX(90deg)', // Customize effects
                    duration: 300 // Animation duration in milliseconds
                }
            });


        } else {
            console.error(
                'Container element with ID "properties-container" not found. Please ensure the element exists in the DOM.'
            );
        }


        // Filter ক্লাস
        class Filter {
            constructor() {
                this.min_price = "";
                this.max_price = "";
                this.keyword = "";
                this.cat = "";
                this.type = "";
                this.country = "";
                this.city = "";
                this.area_name = "";
                this.bedrooms = "";
                this.bathrooms = "";
                this.floors = "";
                this.sortby = "";
                this.amenities = [];
            }

            set(key, value) {
                if (this.hasOwnProperty(key)) {
                    this[key] = value;
                } else {
                    console.warn(`Invalid key: ${key}`);
                }
            }

            get(key) {
                return this.hasOwnProperty(key) ? this[key] : null;
            }
        }

        // New sfilter instance
        const sfilter = new Filter();

        // handleAdvancedFiltersForm ফাংশন
        function handleAdvancedFiltersForm(event) {
            event.preventDefault();
            const form = event.target.closest("form");
            sfilter.min_price = form.min_price.value;
            sfilter.max_price = form.max_price.value;
            sfilter.bedrooms = form.bedrooms.value;
            sfilter.bathrooms = form.bathrooms.value;

            sfilter.amenities = Array.from(form.querySelectorAll('input[name="amenities[]"]:checked'), el => el.value).join(
                ',');

            if (sfilter.amenities && Array.from(form.querySelectorAll('input[name="view_amenities"]:checked'), el => el
                    .value).length > 0) {
                sfilter.amenities = sfilter.amenities.concat(',' + Array.from(form.querySelectorAll(
                    'input[name="view_amenities"]:checked'), el => el.value));
            } else {

                sfilter.amenities = sfilter.amenities.concat(Array.from(form.querySelectorAll(
                    'input[name="view_amenities"]:checked'), el => el.value));

            }

            if (sfilter.amenities && Array.from(form.querySelectorAll('input[name="furnishing_amenities"]:checked'), el =>
                    el.value).length > 0) {
                sfilter.amenities = sfilter.amenities.concat(',' + Array.from(form.querySelectorAll(
                    'input[name="furnishing_amenities"]:checked'), el => el.value));
            } else {
                sfilter.amenities = sfilter.amenities.concat(Array.from(form.querySelectorAll(
                    'input[name="furnishing_amenities"]:checked'), el => el.value));
            }



            // Use a proper logging mechanism here if needed
            console.log(sfilter.amenities);
        }


        function clearAllAdvancedFilters(e) {

            const form = document.getElementById("advanced-filters-form");
            form.reset();
            if($(window).width() < 640){
                    //Mobile
                    $("#mobile-filter-category").attr("data-filtervalue", "").text("Categories");
                    $("#mobile-filter-type").attr("data-filtervalue", "").text("Type");
                    $("#mobile-filter-country").attr("data-filtervalue", "").text("Location");
                    $("#mobile-filter-city").attr("data-filtervalue", "").text("City");
                    $("#mobile-filter-area_name").attr("data-filtervalue", "").text("Area");
                }
            filter();
        }

        $("#search-filter").on("click", function(e) {});
        $(document).on("click", function(e) {
            if (!$(e.target).closest("#search-filter").length) {
                $("#live-search-results").addClass("hidden");
            }
        });

        $("#search").on("keyup", function() {

            filter();
        });







        submitForm = () => {
            trigger_Search();
        }


        function filter() {
            dependable_location_handler();
            // console.log("Filter Called");


            if ($(window).width() < 640) {
                console.log("Mobile");

                sfilter.keyword = $("#mobile_search").val();

                sfilter.cat = $("#filter-category").attr("data-filtervalue").toLowerCase() ===
                    'categories' ? '' :
                    $("#mobile-filter-category").attr("data-filtervalue");


                // console.log("type: " + $("#filter-types .active").attr("data-filter-type"))
                sfilter.type = $("#filter-types .active").attr("data-filter-type").toLowerCase() ===
                    'types' ? '' :
                    $("#filter-types .active").attr("data-filter-type");

                sfilter.country = $("#filter-country").attr("data-filtervalue").toLowerCase() ==
                    'location' || $("#filter-country").attr("data-filtervalue").toLowerCase() == 'country' ?
                    '' : $("#filter-country")
                    .attr("data-filtervalue");
                sfilter.city = $("#filter-city").attr("data-filtervalue").toLowerCase() ==
                    'location' || $("#filter-city")
                    .attr("data-filtervalue").toLowerCase() == 'city' ? '' : $("#filter-city").attr("data-filtervalue");
                sfilter.area_name = $("#filter-area_name").attr("data-filtervalue").toLowerCase() ==
                    'location' ||
                    $("#filter-area_name").attr("data-filtervalue").toLowerCase() == 'area' ? '' :
                    $("#filter-area_name")
                    .attr("data-filtervalue");
            } else {
                sfilter.keyword = $("#search").val();

                console.log("type: " + $("#filter-types .active").attr("data-filter-type"))
                sfilter.type = $("#filter-types .active").attr("data-filter-type").toLowerCase() ===
                    'types' ? '' :
                    $("#filter-types .active").attr("data-filter-type");

                sfilter.country = $("#filter-country").attr("data-filtervalue").toLowerCase() ==
                    'location' || $("#filter-country").attr("data-filtervalue").toLowerCase() == 'country' ?
                    '' : $("#filter-country").attr("data-filtervalue");
                sfilter.city = $("#filter-city").attr("data-filtervalue").toLowerCase() ==
                    'location' || $("#filter-city")
                    .attr("data-filtervalue").toLowerCase() == 'city' ? '' : $("#filter-city").attr("data-filtervalue");
                sfilter.area_name = $("#filter-area_name").attr("data-filtervalue").toLowerCase() ==
                    'location' ||
                    $("#filter-area_name").attr("data-filtervalue").toLowerCase() == 'area' ? '' :
                    $("#filter-area_name").attr("data-filtervalue");


            }

            var data = {
                keyword: sfilter.keyword,
                cat: sfilter.cat,
                type: sfilter.type,
                city: sfilter.city,
                country: sfilter.country,
                area_name: sfilter.area_name,
                min_price: sfilter.min_price,
                max_price: sfilter.max_price,
                bedrooms: sfilter.bedrooms,
                bathrooms: sfilter.bathrooms,
                floors: sfilter.floors,
                amenities: sfilter.amenities
            };
            if (Filter.keyword < 2) {
                $("#live-search-results").addClass("hidden");
            } else {
                /*$("#live-search-results")
                    .html("<p>Loading...</p>")
                    .removeClass("hidden"); // Show loading
                $.ajax({
                    // url: "/filter", // Removed - filter endpoint no longer exists
                    type: "GET",
                    data: data,
                    success: function(data) {
                        $("#live-search-results").html(data);
                    },
                });
                */
            }
        }

        var debounceTimer;
        $(document).ready(function(){
  // 1) When you click a main category
  // $(document).on('click', '.option-text', function(e){
  //   e.stopPropagation();
  //   const categoryName = $(this).text().trim();

  //   $('#filter-category')
  //     .text(categoryName)                         // show "Residential"
  //     .attr('data-filtervalue', categoryName)     // use for your URL
  //     .removeAttr('data-parentcategory data-subcategory'); // clear any old sub
  // });

  // 2) When you click a subcategory
  $(document).on('click', '.subcatt', function(e){
    e.stopPropagation();                          // don’t let the hover-close fire
    const subName    = $(this).text().trim();     // e.g. "Apartment"
    const parentName = $(this).data('parent');    // e.g. "Residential"

    $('#filter-category')
      .text(parentName + ' / ' + subName)         // show "Residential / Apartment"
      .attr('data-filtervalue', parentName)          // subcategory for URL
      .attr('data-parentcategory', parentName)    // if you need the parent
      .attr('data-subcategory', subName);  
      $('.select-menu').removeClass('active');
      filter();  
           // store sub too
  });
});

        



        function trigger_Search() {

            filter();
            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(() => {

                if ($(window).width() < 640) {
                    sfilter.keyword = $("#mobile_search").val();
                    
                    sfilter.cat = $("#filter-category").attr("data-filtervalue").toLowerCase() ===
                        'categories' ? '' :
                        $("#mobile-filter-category").attr("data-filtervalue");

                    console.log("type: " + $("#filter-types .active").attr("data-filter-type"))
                    sfilter.type = $("#filter-types .active").attr("data-filter-type").toLowerCase() ===
                        'types' ? '' :
                        $("#filter-types .active").attr("data-filter-type");
                        sfilter.cat = '';
                     sfilter.subcat = '';   

                    sfilter.country = $("#mobile-filter-country").attr("data-filtervalue").toLowerCase() ==
                        'location' || $("#mobile-filter-country").attr("data-filtervalue").toLowerCase() ==
                        'country' ?
                        '' : $("#mobile-filter-country")
                        .attr("data-filtervalue");
                    sfilter.city = $("#mobile-filter-city").attr("data-filtervalue").toLowerCase() ==
                        'location' || $("#mobile-filter-city")
                        .attr("data-filtervalue").toLowerCase() == 'city' ? '' : $("#mobile-filter-city").attr(
                            "data-filtervalue");
                    sfilter.area_name = $("#mobile-filter-area_name").attr("data-filtervalue").toLowerCase() ==
                        'location' ||
                        $("#mobile-filter-area_name").attr("data-filtervalue").toLowerCase() == 'area' ? '' :
                        $("#mobile-filter-area_name")
                        .attr("data-filtervalue");

                        // Country
                     // sfilter.country = '';
// var countryVal = $("#mobile-filter-country").attr("data-filtervalue") || '';
// sfilter.country = (countryVal.toLowerCase() === 'location' || countryVal.toLowerCase() === 'country') ? '' : countryVal;

// // City
// sfilter.city = '';
// var cityVal = $("#mobile-filter-city").attr("data-filtervalue") || '';
// sfilter.city = (cityVal.toLowerCase() === 'location' || cityVal.toLowerCase() === 'city') ? '' : cityVal;

// // Area Name
// sfilter.area_name = '';
// var areaVal = $("#mobile-filter-area_name").attr("data-filtervalue") || '';
// sfilter.area_name = (areaVal.toLowerCase() === 'location' || areaVal.toLowerCase() === 'area') ? '' : areaVal;

                } else {
                    sfilter.keyword = $("#search").val();

                    sfilter.cat = $("#filter-category").attr("data-filtervalue").toLowerCase() ===
                        'categories' ? '' :
                        $(
                            "#filter-category").attr("data-filtervalue");
                        var subcategory = $("#filter-category").attr("data-subcategory") || '';
                        sfilter.subcat = subcategory.toLowerCase() === 'categories' ? '' : subcategory;

                        $(
                            "#filter-category").attr("data-subcategory");

                    console.log("type: " + $("#filter-types .active").attr("data-filter-type"))
                    sfilter.type = $("#filter-types .active").attr("data-filter-type").toLowerCase() ===
                        'types' ? '' :
                        $(
                            "#filter-types .active").attr("data-filter-type");

                    sfilter.country = $("#filter-country").attr("data-filtervalue").toLowerCase() ==
                        'location' || $(
                            "#filter-country").attr("data-filtervalue").toLowerCase() == 'country' ?
                        '' : $(
                            "#filter-country")
                        .attr("data-filtervalue");
                    sfilter.city = $("#filter-city").attr("data-filtervalue").toLowerCase() ==
                        'location' || $(
                            "#filter-city")
                        .attr("data-filtervalue").toLowerCase() == 'city' ? '' : $("#filter-city").attr(
                            "data-filtervalue");
                    sfilter.area_name = $("#filter-area_name").attr("data-filtervalue").toLowerCase() ==
                        'location' ||
                        $(
                            "#filter-area_name").attr("data-filtervalue").toLowerCase() == 'area' ? '' :
                        $(
                            "#filter-area_name")
                        .attr("data-filtervalue");


                }

                window.location.href =
                    "properties?keyword=" + sfilter.keyword +
                    (sfilter.cat.length > 0 ? "&cat=" + sfilter.cat : '') +
                    (sfilter.subcat.length > 0 ? "&subcat=" + sfilter.subcat : '') +
                    (sfilter.type.length > 0 ? "&type=" + sfilter.type : '') +
                    (sfilter.city.length > 0 ? "&city=" + sfilter.city : '') +
                    (sfilter.country.length > 0 ? "&country=" + sfilter.country : '') +
                    (sfilter.area_name.length > 0 ? "&area_name=" + sfilter.area_name : '') +
                    (sfilter.min_price.length > 0 ? "&min_price=" + sfilter.min_price : '') +
                    (sfilter.max_price.length > 0 ? "&max_price=" + sfilter.max_price : '') +
                    (sfilter.bedrooms.length > 0 ? "&bedrooms=" + sfilter.bedrooms : '') +
                    (sfilter.bathrooms.length > 0 ? "&bathrooms=" + sfilter.bathrooms : '') +
                    (sfilter.floors.length > 0 ? "&floors=" + sfilter.floors : '') +
                    (sfilter.amenities.length > 0 ? "&amenities=" + sfilter.amenities : '')
            }, 500); // Debounce for 500ms

        }


        document.addEventListener("DOMContentLoaded", function() {


            var homeSearchBtn = $("#home_search_btn, .sombar-search-btn");
            homeSearchBtn.on("click", function() {

  
                trigger_Search();


            });





            $('#filter-types button').each(function() {
                $(this).on('click', function() {
                    $(this).addClass('active');
                    $(this).siblings().removeClass('active');
                    filter();
                });
            })


        });
    </script>
    <script>
        $(document).ready(function() {



            $(document).on('click', function(event) {
                var modal = $('#advanced-filters-modal');
                if (!$(event.target).closest('.modal-scrolled-container').length &&
                    !$(event.target).closest('#advanced-filters-btn').length &&
                    !$(event.target).closest('.advanced-filters-btn').length) {

                    setTimeout(function() {
                        modal.hide();
                    }, 100); // Short delay to prevent instant closing
                }
            });

            $('.advanced-filters-btn').on('click', function(event) {
                event.stopPropagation(); // Prevent the document click event from triggering
                var modal = $('#advanced-filters-modal');
                if (modal.length) {
                    modal.toggle();
                } else {
                    console.error('Modal element with ID "advanced-filters-modal" not found.');
                }
            });

            // ফর্ম সাবমিট ইভেন্ট হ্যান্ডলার
            if ($('#advanced-filters-form').length > 0) {
                // Toast.fire({
                //     icon: "success",
                //     title: "Form found"
                // });

                $('#advanced-filters-form').on('change', function(e) {

                    handleAdvancedFiltersForm(e);



                })

            } else {
                // Toast.fire({
                //     icon: "error",
                //     title: "Form not found"
                // });
            }

        });
    </script>
    <script>
        // country_select.on('change', function() {
        //     var selectedCountry = $(this).text();
        //     console.log(selectedCountry)
        //     $.ajax({
        //         url: '{{ route('agency.cities.getcities') }}',
        //         type: 'GET',
        //         dataType: 'json',
        //         data: {
        //             country_id: selectedCountry
        //         },
        //         success: function(response) {

        //             var citySelect = $('#filter-city-options');
        //             citySelect.empty();
        //             citySelect.append('<option value="" hidden>Select City</option>');
        //             $.each(response, function(index, city) {
        //                 citySelect.append('<option value="' + city.id + '">' + city.name +
        //                     '</option>');
        //             });
        //         },
        //         error: function(xhr, status, error) {
        //             console.log(error);
        //         }
        //     });
        // });
        // var country_select = $('#filter-city-options');
        // country_select.on('change', function() {
        //     var selectedCountry = $(this).val();
        //     $.ajax({
        //         url: '{{ route('agency.areas.getareas') }}',
        //         type: 'GET',
        //         dataType: 'json',
        //         data: {
        //             city_id: selectedCountry
        //         },
        //         success: function(response) {

        //             var citySelect = $('#filter-area_name-options');
        //             citySelect.empty();
        //             citySelect.append('<option value="" hidden>Select City</option>');
        //             $.each(response, function(index, city) {
        //                 citySelect.append('<option value="' + city.id + '">' + city.name +
        //                     '</option>');
        //             });
        //         },
        //         error: function(xhr, status, error) {
        //             console.log(error);
        //         }
        //     });
        // });

    //     $(document).on("click", ".subcatt", function () {
            
    // const subcategory = $(this).data("filtervalue").trim();
    // const parentCategory = $(this).data("parent").trim();

    // // Set subcategory as filter value, but show "Parent / Sub" in text
    //     $("#filter-category")      // Store parent category separately
    //         .text( subcategory);        // Visible placeholder text
    // });
    </script>







<script>
let activeFilter = 'all'; // default filter

// Handle category filter click
$(document).on('click', '.tab-buttons .filter', function() {
    // Remove from all
    $('.tab-buttons .filter').removeClass('mixitup-control-active');

    // Add to clicked button
    $(this).addClass('mixitup-control-active');

    // Get filter type
    activeFilter = $(this).data('filter') || 'all';

    // Fetch properties with filter applied, reset to page 1
    fetchProperties(1, activeFilter);
});

// Handle pagination click
$(document).on('click', '#properties-pagination button[data-page]', function(e) {
    e.preventDefault();
    let page = $(this).data('page');
    fetchProperties(page, activeFilter);
});

// Reusable AJAX fetch function
function fetchProperties(page, filter) {
    $.ajax({
        url: "{{ route('loadproperties.loadMore') }}",
        type: 'GET',
        data: { page: page, filter: filter },
        success: function(data) {
            $('.homepageproperties').html(data);
        },
        error: function(xhr) {
            console.error("AJAX Error:", xhr.responseText);
        }
    });
}
</script>





@endpush
