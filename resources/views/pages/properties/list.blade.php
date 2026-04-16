@extends('layouts.app')

@section('title', $seo->seo_title ?? 'Properties')
@section('meta_description', $seo->meta_description ?? 'Browse all properties')

@section('content')
    <section class="relative text-center text-white lg:h-[500px] h-auto bg-cover bg-center lg:block hidden sticky top-0"
        @php
            $bgImage = asset('images/register-now-bg.png'); // Default image

            if (isset($website)) {
                $imageValue = $website->where('key', 'properties-topbanner-img')->first()->value ?? '';
                $bgImage = $imageValue !== '' ? asset($imageValue) : asset('images/register-now-bg.png');
        } @endphp
        style="background-image: url('{{ $bgImage }}');height:500px;">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative z-10 flex flex-col items-center h-full">
            <div class="mt-[200px] lg:mb-0 mb-5 container" style="margin-top:220px !important;">
                <div class="bg-white text-black p-1 rounded-bl-lg rounded-tl-lg rounded-r-lg shadow-lg w-full">
                    <x-filters route="properties">
                    </x-filters>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto mt-[48px]">
        <div class="flex sm:flex-row flex-col sm:gap-0 gap-5 mt-8 justify-between items-center">
            @php
    $selectedCategory = request()->get('cat');
    $selectedSlug = $selectedCategory ? str_replace(' ', '_', strtolower($selectedCategory)) : 'all';
@endphp

@php
    $queryParams = request()->query();
    unset($queryParams['page']); // Remove page parameter for category links
@endphp

<div class="flex flex-wrap justify-start gap-4 w-full controls">
    <a href="{{ route('properties', array_merge($queryParams, ['cat' => ''])) }}"
        class="filter filter-btn {{ $selectedSlug === 'all' ? 'bg-primary text-white' : 'text-primary' }} py-3 px-5 text-base font-semibold border border-primary focus:outline-none rounded-lg hover:bg-primary hover:text-white">
        All ({{ $totalCount }})
    </a>

    @foreach ($categories as $key => $category)
        @php
            $category->slug = str_replace(' ', '_', strtolower($category->name));
            $isActive = $selectedSlug === $category->slug;

            $locale = app()->getLocale();
            $text = match ($locale) {
                'ar' =>  $category->arabic_name,
                'so' =>  $category->somali_name,
                default => $category->name ?? '',
            };
        @endphp
        <a href="{{ route('properties', array_merge($queryParams, ['cat' => $category->name])) }}"
            class="filter filter-btn {{ $isActive ? 'bg-primary text-white' : 'text-primary' }} py-3 px-5 text-base font-semibold border border-primary focus:outline-none rounded-lg hover:bg-primary hover:text-white">
            {{ $text }} ({{ $category->properties_count }})
        </a>
    @endforeach


</div>
<div class="custom-dropdown-container sm:mt-0 mt-2"
                style="width:115px; height:50px; border: 1px solid #00009F; border-radius:8px">
        <div class="select-menu" style="margin-top: 14px;">
            <div class="select-btn" style="display: flex; justify-content:center; gap:5px; margin-left:10px;">
                <span class="sBtn-text font-semibold text-sm text-primary" id="filter-sortby"
                    data-filtervalue="{{ request('sortby', '') }}">
                    {{ request('sortby') == '' ? __('translation.sort by') : (request('sortby') == 'low' ? __('translation.low') : (request('sortby') == 'high' ? __('translation.high') : (request('sortby') == 'new' ? __('translation.new') : request('sortby')))) }}</span>
                <i class='bx bx-caret-down'></i>
            </div>
            <ul class="options scroll-bar z-10" style="min-width: 7rem; margin-top:10px;">
                <li class="option">
                    <span class="option-text text-primary" data-filtervalue="low">{{ __('translation.low') }}</span>
                </li>
                <li class="option">
                    <span class="option-text text-primary"
                        data-filtervalue="high">{{ __('translation.high') }}</span>
                </li>
                <li class="option">
                    <span class="option-text text-primary" data-filtervalue="new">{{ __('translation.new') }}</span>
                </li>

            </ul>
        </div>
    </div>
<!-- Category filtering is now handled server-side -->



        </div>
        <div class="grid grid-cols-12 gap-7 mt-8">


           <div class="xl:col-span-8 col-span-12">
                <div class="grid grid-cols-12 gap-7 targets" id="properties-container-listing">
                    @if ($properties->count() == 0)
                        <p id="no-properties-message" class="text-center text-black col-span-12">

                            {!! trans_db("translation.no-properties-found") !!}
                        </p>
                    @endif

                    @foreach ($properties as $property)
                        <x-property-card-lg :property="$property"></x-property-card-lg>
                    @endforeach
                </div>

                <!-- Custom Pagination -->
                <div id="properties-pagination" class="flex justify-center mt-6 space-x-2" style="gap: 10px;"></div>
            </div>



            @php
                $bgImage2 = asset('images/property-grid-2.png'); // Default image

                if (isset($website)) {
                    $imageValue2 = $website->where('key', 'properties-sidebar-img')->first()->value ?? '';
                    $bgImage2 = $imageValue !== '' ? asset($imageValue2) : asset('images/property-grid-2.png');
                }
            @endphp

            <div class="xl:col-span-4 col-span-12">
                <section class="relative bg-cover bg-center rounded-2xl xl:h-[973px] h-auto"
                    style="background-image: url('{{ $bgImage2 }}');">
                    <div class="padding-mobile-sm p-10 relative flex flex-col  h-full  text-white">
                        <h1 class="text-[40px] font-bold sm:leading-[52px] max-w-2xl">
                            {{ __('translation.reach thousands') }}
                        </h1>
                        <p class="text-base font-normal mt-7 max-w-2xl sm:leading-[24px]">
                            {{ __('translation.easily list your property and connect with a vast audience. We ensure attracting serious buyers and renters quickly. Start today and take the first step toward a successful sale or rental!') }}
                        </p>
                        <a href="{{url('register')}}"
                            class="bg-primary hover:bg-primaryHover text-white font-semibold mt-7 w-[254px] lg:h-[55px] md:h-[40px] h-[55px] button-w-sm flex justify-center items-center rounded-lg text-[15px]">
                            {{ __('translation.register Now - Start Listing') }}
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </section>

<style>


.load-more-wrapper {
    text-align: center;
    padding: 1rem;
}

.load-more {
    display: inline-block;
    background: #00009f;
    font-size: 1rem;
    font-family: 'helvetica', arial, sans-serif;
    padding: 1rem;
    min-width: 8rem;
    cursor: pointer;
    color: white;
    box-shadow: 0 0 8px rgba(0, 0, 0, .05);
    border-radius: 10px;
}

.load-more:disabled {
    opacity: .5;
    color: #aaa;
    cursor: default;
}
    </style>

    <section class="xl:mt-32 mt-16">
        <x-start-listing :website="$website"></x-start-listing>
    </section>

    <script>
        var currentRoute = "{{ Route::currentRouteName() }}";
    </script>
@endsection
@push('styles')
    <style>
        /* .shuffle-item {
                                                                                            position: relative !important;

                                                                                            width: 100%;

                                                                                        } */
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
                country_select_value_data = $('#mobile-filter-country').attr("data-filtervalue").toLowerCase() == 'location' ?
                    '' : $(
                        '#mobile-filter-country').attr("data-filtervalue");
                    // country_select_value_data = '';
                city_select_value_data = $('#mobile-filter-city').attr("data-filtervalue").toLowerCase() == 'location' || $(
                    "#mobile-filter-city")
                    .attr("data-filtervalue").toLowerCase() == 'city' ? '' : $("#mobile-filter-city").attr(
                        "data-filtervalue");
                    // city_select_value_data = '';
                area_name_select_value_data = $("#mobile-filter-area_name").attr("data-filtervalue").toLowerCase() ==
                    'location' || $(
                        "#mobile-filter-area_name").attr("data-filtervalue").toLowerCase() == 'area' ? '' : $(
                            "#mobile-filter-area_name").attr("data-filtervalue");
                        // area_name_select_value_data = '';
            } else {
                country_select_value_data = $('#filter-country').attr("data-filtervalue").toLowerCase() == 'location' ? '' : $(
                    '#filter-country')
                    .attr("data-filtervalue");
                city_select_value_data = $('#filter-city').attr("data-filtervalue").toLowerCase() == 'location' || $(
                    "#filter-city")
                    .attr("data-filtervalue")
                    .toLowerCase() == 'city' ? '' : $("#filter-city").attr("data-filtervalue");
                area_name_select_value_data = $("#filter-area_name").attr("data-filtervalue").toLowerCase() == 'location' || $(
                    "#filter-area_name")
                    .attr("data-filtervalue").toLowerCase() == 'area' ? '' : $("#filter-area_name").attr(
                        "data-filtervalue");
            }

            return {
                country: country_select_value_data,
                city: city_select_value_data,
                area_name: area_name_select_value_data,
            };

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
                success: function (response) {
                    city_select_options_parent.empty();
                    city_select_options_parent.append(`
                            <li class="option">
                                <span class="option-text text-primary" data-filtervalue="">{{ __('translation.all') }}</span>
                            </li>
                        `);
                    $.each(response, function (index, city) {
                        city_select_options_parent.append(`
                                <li class="option">
                                    <span class="option-text text-primary" data-filtervalue="${city.name}">${city.name}</span>
                                </li>
                            `);
                    });
                    getAreas();
                },
                error: function (xhr, status, error) {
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
                success: function (response) {
                    area_name_select_options_parent.empty();
                    area_name_select_options_parent.append(`
                            <li class="option">
                                <span class="option-text text-primary" data-filtervalue="">{{ __('translation.all') }}</span>
                            </li>
                        `);
                    $.each(response, function (index, area) {
                        area_name_select_options_parent.append(`
                                <li class="option">
                                    <span class="option-text text-primary" data-filtervalue="${area.name}">${area.name}</span>
                                </li>
                            `);
                    });
                },
                error: function (xhr, status, error) {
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
        // Filter class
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

        function getadvancefilter() {
            const form = $('#advanced-filters-form')[0];
            sfilter.min_price = form.min_price.value;
            sfilter.max_price = form.max_price.value;
            sfilter.bedrooms = form.bedrooms.value;
            sfilter.bathrooms = form.bathrooms.value;

            sfilter.amenities = Array.from(form.querySelectorAll('input[name="amenities[]"]:checked'), el => el.value).join(
                ',');

            const viewAmenities = Array.from(form.querySelectorAll('input[name="view_amenities"]:checked'), el => el.value);
            const furnishingAmenities = Array.from(form.querySelectorAll('input[name="furnishing_amenities"]:checked'),
                el => el.value);

            if (viewAmenities.length > 0) {
                sfilter.amenities = sfilter.amenities ? sfilter.amenities.concat(',' + viewAmenities) : viewAmenities.join(
                    ',');
            }

            if (furnishingAmenities.length > 0) {
                sfilter.amenities = sfilter.amenities ? sfilter.amenities.concat(',' + furnishingAmenities) :
                    furnishingAmenities.join(',');
            }

        }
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

            const viewAmenities = Array.from(form.querySelectorAll('input[name="view_amenities"]:checked'), el => el.value);
            const furnishingAmenities = Array.from(form.querySelectorAll('input[name="furnishing_amenities"]:checked'),
                el => el.value);

            if (viewAmenities.length > 0) {
                sfilter.amenities = sfilter.amenities ? sfilter.amenities.concat(',' + viewAmenities) : viewAmenities.join(
                    ',');
            }

            if (furnishingAmenities.length > 0) {
                sfilter.amenities = sfilter.amenities ? sfilter.amenities.concat(',' + furnishingAmenities) :
                    furnishingAmenities.join(',');
            }

            // Use a proper logging mechanism here if needed
            // console.log(sfilter.amenities);
        }

        function clearAllAdvancedFilters() {
            const form = document.getElementById('advanced-filters-form'); // Get the form element

            if (form) {

                form.reset(); // Reset form fields
                // Manually clear text inputs, number inputs, and select fields
                form.querySelectorAll('input[type="text"], input[type="number"], select').forEach(input => {
                    input.value = '';
                });

                // Manually uncheck all checkboxes
                form.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                    checkbox.checked = false;
                });

                // Manually reset radio buttons
                form.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.checked = false;
                });
                if($(window).width() < 640){
                    //Mobile
                    $("#mobile-filter-category").attr("data-filtervalue", "").text("Categories");
                    $("#mobile-filter-type").attr("data-filtervalue", "").text("Buy/Rent");
                    $("#mobile-filter-country").attr("data-filtervalue", "").text("Location");
                    $("#mobile-filter-city").attr("data-filtervalue", "").text("City");
                    $("#mobile-filter-area_name").attr("data-filtervalue", "").text("Area");

                }
                filter();

                console.log("All filters cleared!");
            } else {
                console.log("Form not found!");
            }
        }

        function debounce(func, wait) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        const debouncedFilter = debounce(trigger_search, 300);

        submitForm = () => {
            debouncedFilter();
        }



        function filter() {


            dependable_location_handler();
            getadvancefilter();

            if ($(window).width() < 640) {
                //Mobile
                   // keyword
                sfilter.keyword = $("#search").val();

                // categories
                sfilter.cat = $("#mobile-filter-category").attr("data-filtervalue").toLowerCase() == 'categories' ? '' : $("#mobile-filter-category").attr("data-filtervalue");
                // sfilter.cat = '';
                //type
                sfilter.type = $("#mobile-filter-type").attr("data-filtervalue") == 'type' ? '' : $("#mobile-filter-type").attr("data-filtervalue");
                // country
                sfilter.country = $("#mobile-filter-country").attr("data-filtervalue").toLowerCase() == 'location' || $("#mobile-filter-country").attr("data-filtervalue").toLowerCase() == 'country' ? '' : $("#mobile-filter-country").attr("data-filtervalue");
                // sfilter.country = '';
                // city
                // sfilter.city = '';
                sfilter.city = $("#mobile-filter-city").attr("data-filtervalue").toLowerCase() == 'location' || $("#mobile-filter-city").attr("data-filtervalue").toLowerCase() == 'city' || sfilter.country.toLowerCase() == 'country' || sfilter.country.toLowerCase() == 'all' ? '' : $("#mobile-filter-city").attr("data-filtervalue");
                // area_name
                sfilter.area_name = $("#mobile-filter-area_name").attr("data-filtervalue").toLowerCase() == 'location' || $("#mobile-filter-area_name").attr("data-filtervalue").toLowerCase() == 'area' || sfilter.city.toLowerCase() == 'city' || sfilter.city.toLowerCase() == 'all' || sfilter.country.toLowerCase() == 'all' ? '' : $("#mobile-filter-area_name").attr("data-filtervalue");
// sfilter.area_name = '';

            } else {
                //Desktop
                // keyword
                sfilter.keyword = $("#search_keyword_input").val();
                // categories
                sfilter.cat = $("#filter-category").attr("data-filtervalue").toLowerCase() == 'categories' ? '' : $("#filter-category").attr("data-filtervalue");
                //type
                sfilter.type = $("#filter-type").attr("data-filtervalue") == 'type' ? '' : $("#filter-type").attr("data-filtervalue");
                // country
                sfilter.country = $("#filter-country").attr("data-filtervalue").toLowerCase() == 'location' || $("#filter-country").attr("data-filtervalue").toLowerCase() == 'country' ? '' : $("#filter-country").attr("data-filtervalue");
                // city
                sfilter.city = $("#filter-city").attr("data-filtervalue").toLowerCase() == 'location' || $("#filter-city").attr("data-filtervalue").toLowerCase() == 'city' || sfilter.country.toLowerCase() == 'country' || sfilter.country.toLowerCase() == 'all' ? '' : $("#filter-city").attr("data-filtervalue");
                // area_name
                sfilter.area_name = $("#filter-area_name").attr("data-filtervalue").toLowerCase() == 'location' || $("#filter-area_name").attr("data-filtervalue").toLowerCase() == 'area' || sfilter.city.toLowerCase() == 'city' || sfilter.city.toLowerCase() == 'all' || sfilter.country.toLowerCase() == 'all' ? '' : $("#filter-area_name").attr("data-filtervalue");

            }
            // General



            // sortby
            sfilter.sortby = $("#filter-sortby").attr('data-filtervalue').toLowerCase() == 'sortby' ? '' : $("#filter-sortby").attr('data-filtervalue');

            var data = {
                keyword: sfilter.keyword,
                cat: sfilter.cat,
                type: sfilter.type,
                city: sfilter.city || '',
                country: sfilter.country || '',
                area_name: sfilter.area_name || '',
                min_price: sfilter.min_price,
                max_price: sfilter.max_price,
                bedrooms: sfilter.bedrooms,
                bathrooms: sfilter.bathrooms,
                floors: sfilter.floors,
                sortby: sfilter.sortby,
                amenities: sfilter.amenities
            };
            console.log(data);


        }
        let debounceTimer;


 $(document).ready(function(){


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


        function trigger_search() {

           var subcatAttr = $("#filter-category").attr("data-subcategory") || '';
           sfilter.subcat = subcatAttr.toLowerCase() === 'categories' ? '' : subcatAttr;

            console.log('trigger_search called');
            filter();
            console.log('sfilter sortby: ', sfilter.sortby);
            clearTimeout(debounceTimer); // Clear previous timer
            debounceTimer = setTimeout(() => {
                console.log("Search triggered after debounce");
                var params = `${'keyword=' + encodeURIComponent(sfilter.keyword) + '&cat=' + encodeURIComponent(sfilter.cat) +
                    '&subcat=' + encodeURIComponent(sfilter.subcat)  +
                    '&type=' + encodeURIComponent('All') +
                    '&country=' + encodeURIComponent(sfilter.country) +
                    '&city=' + encodeURIComponent(sfilter.city) +
                    '&area_name=' + encodeURIComponent(sfilter.area_name) +
                    '&min_price=' + encodeURIComponent(sfilter.min_price) +
                    '&max_price=' + encodeURIComponent(sfilter.max_price) +
                    '&bedrooms=' + encodeURIComponent(sfilter.bedrooms) +
                    '&bathrooms=' + encodeURIComponent(sfilter.bathrooms) +
                    '&amenities=' + sfilter.amenities +
                    '&sortby=' + encodeURIComponent(sfilter.sortby)
                    }`;

                var url = "/properties?" + params.toString();

                // Check if the URL is being generated correctly
                console.log('URL:', url);

                // Reload the page with new parameters
                // if(confirm('Are you sure you want to search? with '+url)) {
                window.location.href = url;
                // }

            }, 500); // Delay for debounce
        }

        function sortProperties() {

            var sortby = $("#filter-sortby").attr("data-filtervalue").toLowerCase() == 'sortby' ? '' : $(
                "#filter-sortby").data(
                    "filtervalue");

            var url = new URL(window.location.href);
            var params = new URLSearchParams(url.search);
            if (!params.has('sortby')) {
                console.log("Sort properties");
                if (url.search) {
                    url.search += "&sortby=" + sortby;
                } else {
                    url.search = "?sortby=" + sortby;
                }

                window.location.href = url.toString();
            } else {


                trigger_search();
            }
        }


        document.addEventListener("DOMContentLoaded", function () {
            var homeSearchBtn = $(".sombar-search-btn");
            homeSearchBtn.on("click", function () {

                trigger_search();
            });


        });


        // ফর্ম সাবমিট ইভেন্ট হ্যান্ডলার
        if ($('#advanced-filters-form').length > 0) {

            $('#advanced-filters-form').on('change', (e) => handleAdvancedFiltersForm(e));

        } else {

        }




        $(document).on('click', function (event) {
            var modal = $('#advanced-filters-modal');
            if (!$(event.target).closest('.modal-scrolled-container').length &&
                !$(event.target).closest('#advanced-filters-btn').length &&
                !$(event.target).closest('.advanced-filters-btn').length) {

                setTimeout(function () {
                    modal.hide();
                }, 100); // Short delay to prevent instant closing
            }
        });

        $('.advanced-filters-btn').on('click', function (event) {
            event.stopPropagation(); // Prevent the document click event from triggering
            var modal = $('#advanced-filters-modal');
            if (modal.length) {
                modal.toggle();
            } else {
                console.error('Modal element with ID "advanced-filters-modal" not found.');
            }
        });


        // $("#search-filter").on("click", function(e) {});
        // $(document).on("click", function(e) {
        //     if (!$(e.target).closest("#search-filter").length) {
        //         $("#live-search-results").addClass("hidden");
        //     }
        // });
    </script>






<script>
document.addEventListener('DOMContentLoaded', function () {
    const pagerContainer = document.getElementById('properties-pagination');
    if (!pagerContainer) return;

    const currentPage = {{ $properties->currentPage() }};
    const totalPages = {{ $properties->lastPage() }};
    const hasPages = totalPages > 1;

    if (!hasPages) {
        pagerContainer.style.display = 'none';
        return;
    }

    function createButton({text, ariaLabel, disabled = false, classes = '', page = null}) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'px-3 py-1 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-1 ' + classes;
        btn.setAttribute('aria-label', ariaLabel || text);
        btn.disabled = !!disabled;
        if (disabled) {
            btn.setAttribute('aria-disabled', 'true');
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            btn.setAttribute('aria-disabled', 'false');
        }
        if (page !== null) btn.setAttribute('data-page', page);
        btn.textContent = text;
        return btn;
    }

    function buildPager() {
        pagerContainer.innerHTML = '';

        // Prev button
        const prevBtn = createButton({
            text: 'Prev',
            ariaLabel: 'Previous page',
            disabled: currentPage === 1,
            classes: 'bg-white text-gray-700 border hover:bg-gray-100'
        });
        if (currentPage > 1) {
            prevBtn.addEventListener('click', () => {
                const url = new URL(window.location);
                url.searchParams.set('page', currentPage - 1);
                window.location.href = url.toString();
            });
        }
        pagerContainer.appendChild(prevBtn);

        // Page number buttons with ellipsis
        const maxVisible = 5;
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(totalPages, currentPage + 2);

        if (startPage > 1) {
            const btn = createButton({
                text: '1',
                ariaLabel: 'Go to page 1',
                classes: 'bg-white text-gray-700 border hover:bg-gray-100',
                page: 1
            });
            btn.addEventListener('click', () => {
                const url = new URL(window.location);
                url.searchParams.set('page', 1);
                window.location.href = url.toString();
            });
            pagerContainer.appendChild(btn);

            if (startPage > 2) {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '...';
                ellipsis.className = 'px-2 text-gray-500';
                pagerContainer.appendChild(ellipsis);
            }
        }

        for (let p = startPage; p <= endPage; p++) {
            const isActive = p === currentPage;
            const btn = createButton({
                text: String(p),
                ariaLabel: `Go to page ${p}`,
                disabled: false,
                classes: isActive
                    ? 'text-white'
                    : 'bg-white text-gray-700 border hover:bg-gray-100',
                page: p
            });

            if (isActive) {
                btn.style.backgroundColor = '#00009f';
                btn.style.color = '#ffffff';
                btn.setAttribute('aria-current', 'page');
                btn.classList.remove('border');
            } else {
                btn.addEventListener('click', () => {
                    const url = new URL(window.location);
                    url.searchParams.set('page', p);
                    window.location.href = url.toString();
                });
            }

            pagerContainer.appendChild(btn);
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '...';
                ellipsis.className = 'px-2 text-gray-500';
                pagerContainer.appendChild(ellipsis);
            }

            const btn = createButton({
                text: String(totalPages),
                ariaLabel: `Go to page ${totalPages}`,
                classes: 'bg-white text-gray-700 border hover:bg-gray-100',
                page: totalPages
            });
            btn.addEventListener('click', () => {
                const url = new URL(window.location);
                url.searchParams.set('page', totalPages);
                window.location.href = url.toString();
            });
            pagerContainer.appendChild(btn);
        }

        // Next button
        const nextBtn = createButton({
            text: 'Next',
            ariaLabel: 'Next page',
            disabled: currentPage === totalPages,
            classes: 'bg-white text-gray-700 border hover:bg-gray-100'
        });
        if (currentPage < totalPages) {
            nextBtn.addEventListener('click', () => {
                const url = new URL(window.location);
                url.searchParams.set('page', currentPage + 1);
                window.location.href = url.toString();
            });
        }
        pagerContainer.appendChild(nextBtn);
    }

    buildPager();
});
</script>



@endpush
