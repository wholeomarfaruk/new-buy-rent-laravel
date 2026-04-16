<div class="grid grid-cols-12  items-center">
    <!-- Search bar start -->
    <div style="padding-left: 5px;"
        class="lg:block hidden col-span-12 items-center md:col-span-2 @if ($route == 'properties') lg:col-span-2 @elseif($route == 'agencies')lg:col-span-9 @else lg:col-span-2 @endif  sm:border-r">
        <div class="flex gap-2 items-center justify-center">
            <i class='bx bx-search searching-icons text-primary'></i>
            <input type="text" name="keyword" value="{{ request('keyword', '') }}"
                id="{{ $route == 'properties' ? 'search_keyword_input' : 'search' }}"
                placeholder="{{ __('translation.search with keywords') }}"
                class="w-full text-black text-sm focus:outline-none rounded h-[52px] sm:h-full">
            <i
                class='bx bx-search sombar-search-btn searching-icons-sm cursor-pointer text-primary p-2 rounded-full lg:hidden'></i>
        </div>


    </div>

    @if ($route == 'home')
        <div class="sm:hidden block col-span-12 ">



            <div class="flex gap-2 items-center justify-center">
                <div class="flex items-center justify-between w-full px-3 py-1 bg-white rounded-[44px] lg:hidden">
                    <i class='bx bx-search text-primary '></i>
                    <input type="text" id="mobile_search" name="mobile_search" placeholder="{{ __('translation.search') }}"
                        class="w-full text-black text-sm focus:outline-none rounded h-[40px]"  value="{{ request('keyword', '') }}">
                    <button class="sombar-search-btn text-white bg-primary p-2 rounded-full">
                        <i
                            class='bx bx-search sombar-search-btn cursor-pointer text-white bg-primary p-1 rounded-full'></i>
                    </button>
                </div>
                <div class="flex justify-end">
                    <div class="advanced-filters-btn cursor-pointer">
                        <img src="{{ asset('svgs/filter-home.svg') }}" alt="Filter icon" class="h-6 w-6">
                    </div>
                </div>
            </div>
        </div>
    @endif


    <!-- Search bar end -->
    @if ($route == 'properties')
        <!-- start: Properties page filter: Type (Buy/Rent) -->
        
        <!-- end: Properties page filter: Type (Buy/Rent) -->
    @endif
    <!-- start: Properties page filter: categories -->
 @if ($route !== 'agencies')
   <div class="col-span-12 md:col-span-1 lg:col-span-2 sm:border-r sm:block hidden">
        <div class="custom-dropdown-container selects">
            <div class="select-menu" >
                <div class="select-btn">
                    <span style="padding-left:5px;" class="sBtn-text text-sm text-black opacity-50" id="filter-category"
                        data-filtervalue=" {{ request('cat', '') }}">
                        {{
    (
        request('cat') === '' || request('cat') === 'all'
            ? __('translation.categories')
        : (request('cat') === 'Residential'
            ? __('translation.residential')
        : (request('cat') === 'Commercial'
            ? __('translation.commercial')
        : (request('cat') === 'Hotels'
            ? __('translation.hotel')
        : (request('cat') === 'New Developments'
            ? __('translation.new development')
        : (request('cat') === 'Restaurents'
            ? __('translation.restaurents')
        : __('translation.categories'))))))
    )
}}
{{-- if there’s a subcat, append “ / {translated-subcat}” --}}
@if(request('subcat'))
    / {{ Str::of(request('subcat'))->replace('_', ' ')->title() }}

@endif

                    </span>
                    <i class='bx bx-caret-down'></i>
                </div>
  

  @php
    // categories with subCategories load karo
    $categories = \App\Models\Category::with('subCategories')->get();

    // Translation for "All"
    $allTranslations = [
        'en' => 'All',
        'ar' => 'الكل',
        'so' => 'Dhammaan',
    ];

    $locale = app()->getLocale();
@endphp

<ul class="options scroll-bar z-10">
    <div class="options-scroll scroll-bar z-10">

        {{-- Add "All" manually at the beginning --}}
        <li class="option group">
            <span class="option-text text-primary" data-filtervalue="All">
                {{ $allTranslations[$locale] ?? 'All' }}
            </span>
        </li>

        {{-- Loop categories --}}
        @foreach ($categories as $category)
            <li class="option group">
                <span class="option-text text-primary" data-filtervalue="{{ $category->name }}">
                    @if ($locale == 'ar') 
                        {{ $category->arabic_name }} 
                    @elseif ($locale == 'so') 
                        {{ $category->somali_name }} 
                    @else 
                        {{ $category->name }} 
                    @endif
                </span>

                @if ($category->subCategories->count())
                    <ul style="border-radius:0.35rem; min-height: 275px;height: 275px;max-height: 275px; margin-left:-9px;overflow: hidden;" 
                        class="absolute left-full top-0 mt-0 hidden group-hover:block bg-white border rounded shadow-lg z-50 min-w-[150px]">
                        <div style="border-radius:0.35rem;" class="options-scroll scroll-bar z-10">   
                            @foreach ($category->subCategories as $sub)
                                <li style="width:210px; font-size:14px; text-align: left;" 
                                    class="px-3 rounded text-primary subcatt lli py-4 hover:bg-gray-100 cursor-pointer"  
                                    data-filtervalue="{{ $sub->name }}"
                                    data-parent="{{ $category->name }}">
                                    @if ($locale == 'ar') 
                                        {{ $sub->arabic_name }} 
                                    @elseif ($locale == 'so') 
                                        {{ $sub->somali_name }} 
                                    @else 
                                        {{ $sub->name }} 
                                    @endif
                                </li>
                            @endforeach
                        </div>
                    </ul>
                @endif
            </li>
        @endforeach
    </div>
</ul>


            </div>
        </div>
    </div>
@endif

    <!-- end: Properties page filter: categories -->
<style>
   .selects .select-menu.active .options {
    display: inline-table !important;
} 
.options-scroll {
    max-height: 300px;
    overflow-y: auto;
    display: block;
}
.lli:hover{
    background:#e0e0ff;
}


</style>
   

    <script>
        $(document).ready(function(){
    $('.option.group').hover(
        function() {
            $(this).find('ul').removeClass('hidden').addClass('block');
        },
        function() {
            $(this).find('ul').removeClass('block').addClass('hidden');
        }
    );
});

    </script>
    @if ($route == 'properties' || $route == 'home')
        <!-- Countries filter start -->
        <div
            class="col-span-12 md:col-span-1 @if ($route == 'agencies') lg:col-span-5 @else lg:col-span-2 @endif sm:border-r sm:block hidden">
            <div class="custom-dropdown-container">
                <div class="select-menu">
                    <div class="select-btn">
                        <span style="padding-left:5px;" class="sBtn-text text-sm text-black opacity-50" id="filter-country"
                            data-filtervalue="{{ request('country', '') }}">{{ request('country', __('translation.country')) }}</span>
                        <i class='bx bx-caret-down'></i>
                    </div>
                    <ul id="filter-country-options" class="options scroll-bar z-10">

                        @php
                            $countries = App\Models\Country::all();
                        @endphp
                        <li class="option">
                            <span class="option-text text-primary"
                                data-filtervalue="All">{{ __('translation.all') }}</span>
                        </li>
                        @foreach ($countries as $country)
                            <li class="option">
                                <span class="option-text text-primary"
                                    data-filtervalue="{{ $country->name }}">{{ $country->name }}</span>
                            </li>
                        @endforeach


                    </ul>
                </div>
            </div>
        </div>
        <!-- Countries filter end -->

        <!-- Cities filter start -->
        <div
            class="col-span-12 md:col-span-1 @if ($route == 'agencies') lg:col-span-5 @else lg:col-span-2 @endif sm:border-r sm:block hidden">
            <div class="custom-dropdown-container">
                <div class="select-menu">
                    <div class="select-btn">
                        <span style="padding-left:5px;" class="sBtn-text text-sm text-black opacity-50" id="filter-city"
                            data-filtervalue="{{ request('city', '') }}">{{ request('city', __('translation.city')) }}</span>
                        <i class='bx bx-caret-down'></i>
                    </div>
                    <ul id="filter-city-options" class="options scroll-bar z-10">

                        @php
                            if (
                                request('country') &&
                                request('country') != 'All' &&
                                request('country') != '' &&
                                request('country') != null
                            ) {
                                $country = $countries?->where('name', request('country'))->first();
                                $cities = $country ? $country->cities : [];
                            } else {
                                $cities = [];
                            }
                        @endphp

                        <li class="option">
                            <span class="option-text text-primary"
                                data-filtervalue="All">{{ __('translation.all') }}</span>
                        </li>
                        @foreach ($cities as $city)
                            <li class="option">
                                <span class="option-text text-primary"
                                    data-filtervalue="{{ $city->name }}">{{ $city->name }}</span>
                            </li>
                        @endforeach


                    </ul>
                </div>
            </div>
        </div>
        <!-- Cities filter end -->

        <!-- Areas filter start -->
        <div
            class="col-span-12 md:col-span-1 @if ($route == 'agencies') lg:col-span-5 @elseif($route == 'properties') lg:col-span-1 @else lg:col-span-2 @endif sm:border-r sm:block hidden">
            <div class="custom-dropdown-container">
                <div class="select-menu">
                    <div class="select-btn">
                        <span style="padding-left:5px;" class="sBtn-text text-sm text-black opacity-50" id="filter-area_name"
                            data-filtervalue="{{ request('area_name', '') }}">{{ request('area_name', __('translation.area')) }}</span>
                        <i class='bx bx-caret-down'></i>
                    </div>
                    <ul id="filter-area_name-options" class="options scroll-bar z-10">

                        @php
                            if (
                                request('city') &&
                                request('city') != 'All' &&
                                request('city') != '' &&
                                request('city') != null
                            ) {
                                $areas = $city?->where('name', request('city'))->first()->areas;
                            } else {
                                $areas = [];
                            }

                        @endphp
                        <li class="option">
                            <span class="option-text text-primary"
                                data-filtervalue="All">{{ __('translation.all') }}</span>
                        </li>
                        @foreach ($areas as $area)
                            <li class="option">
                                <span class="option-text text-primary"
                                    data-filtervalue="{{ $area->name }}">{{ $area->name }}</span>
                            </li>
                        @endforeach


                    </ul>
                </div>
            </div>
        </div>

        <!-- Areas filter end -->




        @endif
    @if ($route !== 'agencies')
        <!-- advanced filters btn start -->
        <div class="col-span-12 md:col-span-6 lg:col-span-1 sm:block hidden">
            <div>
                <div class="w-full gap-3 p-2 rounded flex items-center cursor-pointer justify-start advanced-filters-btn"
                    id="advanced-filters-btn">
                    <img src="{{ asset('svgs/filter-home.svg') }}" alt="">
                    <p class="text-black font-semibold text-sm">{{ __('translation.more filters') }}</p>
                </div>
            </div>
        </div>
        <!-- advanced filters btn end -->
    @endif
     @if ($route == 'agencies' )
     <div
        class="col-span-2">
        
    </div>
     @endif
    <!-- search button start -->
    <div
        class="col-span-12 @if ($route == 'home') lg:col-span-1   @elseif ($route == 'properties') lg:col-span-2
    @else lg:col-span-2 @endif
    sm:block hidden">
        <button id="home_search_btn"
            class="sombar-search-btn w-full  @if ($route == 'home') bg-primary text-white hover:bg-primaryHover @else text-primary bg-[#EAEAFF] @endif duration-150 ease-out  h-[54px] rounded-lg">{{ __('translation.search') }}</button>
    </div>
    <!-- search button end -->
    {{-- filter popup start --}}



    <div>
        <!-- Parent component content -->

        <!-- Pass data to the child component -->
        <x-more-filters-popup>
        </x-more-filters-popup>
    </div> {{-- filter popup end   --}}

</div>
{{-- <div class="flex-wrap gap-1 mt-4 filter-section hidden">
    <button class="filter-button w-[147px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.furnished apartment') }}</p>
    </button>
    <button class="filter-button w-[86px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.apartment') }}</p>
    </button>
    <button class="filter-button w-[64px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.houses') }}</p>
    </button>
    <button class="filter-button w-[52px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.villas') }}</p>
    </button>
    <button class="filter-button w-[86px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.banglows') }}</p>
    </button>
    <button class="filter-button w-[93px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.town house') }}</p>
    </button>
    <button class="filter-button w-[89px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.compound') }}</p>
    </button>
    <button class="filter-button w-[80px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.top roof') }}</p>
    </button>
    <button class="filter-button w-[71px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.bulk unit') }}</p>
    </button>
    <button class="filter-button w-[80px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.hold floor') }}</p>
    </button>
    <button class="filter-button w-[77px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.bulk land') }}</p>
    </button>
    <button class="filter-button w-[84px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.farm land') }}</p>
    </button>
</div>
<div class="flex-wrap gap-1 mt-4 filter-section-2 hidden">
    <button class="filter-button w-[89px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.warehouse') }}</p>
    </button>
    <button class="filter-button w-[90px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.shops') }}</p>
    </button>
    <button class="filter-button w-[72px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.garages') }}</p>
    </button>
    <button class="filter-button w-[62px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.offices') }}</p>
    </button>
    <button class="filter-button w-[85px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.showroom') }}</p>
    </button>
    <button class="filter-button w-[115px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.retail spaces') }}</p>
    </button>
    <button class="filter-button w-[80px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.hold floor') }}</p>
    </button>
    <button class="filter-button w-[77px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.bulk unit') }}</p>
    </button>
    <button class="filter-button w-[77px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.bulk land') }}</p>
    </button>
    <button class="filter-button w-[85px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.land bolds') }}</p>
    </button>
    <button class="filter-button w-[84px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.farm land') }}</p>
    </button>
</div>
<div class="flex-wrap gap-1 mt-4 filter-section-3 hidden">
    <button class="filter-button w-[51px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.hotel') }}</p>
    </button>
    <button class="filter-button w-[153px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.furnished apartment') }}</p>
    </button>
    <button class="filter-button w-[116px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.bed & breakfast') }}</p>
    </button>
    <button class="filter-button w-[211px] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.short stay furnished apartment') }}</p>
    </button>
</div> --}}

{{-- <div class="flex-wrap gap-1 mt-4 filter-section-4 hidden">
    <button
        class="filter-button p-2 w-[fit-content] h-[26px] items-center flex justify-center border border-primary rounded-md">
        <p class="text-primary text-xs font-normal">{{ __('translation.new developments') }}</p>
    </button>
</div> --}}

<div id="live-search-results" class="hidden mt-4"
    style="background: #fff; left: 0; top: 100%; padding: 1rem; border: 1px solid gainsboro; border-radius: 10px; max-height: 776px; overflow-y: auto;">
</div>
