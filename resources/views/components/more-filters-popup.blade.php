{{-- Filter PopUp  Start --}}
<style>
    .modal-scrolled-container {
        overflow-y: auto;
    }

    /* Apply scrollbar styles only for `.custom-scroll` */
    .modal-scrolled-container::-webkit-scrollbar {
        width: 8px;
    }

    .modal-scrolled-container::-webkit-scrollbar-track {
        background: #ddd;
        border-radius: 5px;
    }

    .modal-scrolled-container::-webkit-scrollbar-thumb {
        background: #1534ff;
        border-radius: 5px;
    }

    #advanced-filters-form .radio-label-btn-hidden {
        display: none;
    }

    #advanced-filters-form .radio-label-btn-label {}

    #advanced-filters-form .radio-label-btn-label {
        background-color: transparent;
    }

    #advanced-filters-form .radio-label-btn-hidden:checked~.radio-label-btn-label {
        background-color: #ebebeb !important;
    }
</style>
<div class="fixed inset-0  bg-gray-900 bg-opacity-60 h-full overflow-hidden w-full" id="advanced-filters-modal"
    style="display: none; z-index: 999;">

    <div class="flex items-end justify-center min-h-screen text-center md:items-center sm:block">

        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-40" aria-hidden="true"></div>

        <div
            class="relative mx-auto shadow-xl rounded-md bg-white max-w-[865px]  sm:h-[95vh] h-[100vh] sm:top-5 overflow-y-auto scrollbar-thin  modal-scrolled-container">
            <div class="p-10 flex justify-between">
                <div class="w-full gap-4 rounded flex items-center justify-start">
                    <img src="{{ asset('svgs/orange-filter.svg') }}" alt="">
                    <p class="text-black font-bold text-2xl">{{ __('translation.more filters') }}</p>
                </div>
                <button onclick="document.getElementById('advanced-filters-modal').style.display='none'"
                    class="text-gray-600 focus:outline-none hover:text-gray-700">
                    <i class="bx bx-x text-[24px]"></i>
                </button>
            </div>
            <hr>

            <div class="px-[39px] py-[34px] justify-start items-start text-start">

                <form id="advanced-filters-form" class="w-full"
                    style="border: none; padding: 0; margin: 0; background: transparent;"
                    onsubmit="event.preventDefault(); submitForm(); document.getElementById('advanced-filters-modal').style.display='none'">

                    @php
                        $amenity_categories = \App\Models\AmenityCategory::with('amenities')->get();
                    @endphp

                    {{-- show  on mobile filter --}}
                    <div class=" sm:hidden">
                        @if (!request()->routeIs('home'))
                        <!-- start: Properties page filter: Type (Buy/Rent) -->

                        <h1 class="text-black font-semibold text-base">{{ __('translation.buy/rent') }}</h1>

                        <div class="mt-3">
                            <div class="custom-dropdown-container  border border-primary rounded-lg px-3 py-3">
                                <div class="select-menu">
                                    <div class="select-btn">
                                        <span class="sBtn-text text-sm  text-primary " id="mobile-filter-type"
                                            data-filtervalue="{{ request('type', '') }}">
                                            {{ request('type') == '' || request('type') == 'all' ? __('translation.buy/rent') : (request('type') == 'sell' ? __('translation.buy') : (request('type') == 'rent' ? __('translation.rent') : __('translation.all'))) }}
                                        </span>
                                        <i class='bx bx-caret-down'></i>
                                    </div>
                                    <ul class="options scroll-bar z-10">
                                        <li class="option">
                                            <span class="option-text text-primary"
                                                data-filtervalue="all">{{ __('translation.all') }}</span>
                                        </li>
                                        <li class="option">
                                            <span class="option-text text-primary"
                                                data-filtervalue="sell">{{ __('translation.buy') }}</span>
                                        </li>
                                        <li class="option">
                                            <span class="option-text text-primary"
                                                data-filtervalue="rent">{{ __('translation.rent') }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <hr class="mt-6 mb-3">
                        <!-- end: Properties page filter: Type (Buy/Rent) -->
                        @endif

                        <!-- start: Properties page filter: Categories -->

                        <h1 class=" text-black font-semibold text-base">{{ __('translation.categories') }}</h1>

                        <div class="mt-3">
                            <div class="custom-dropdown-container border border-primary rounded-lg px-3 py-3">
                                <div class="select-menu">
                                    <div class="select-btn">
                                        <span class="sBtn-text text-sm text-primary" id="mobile-filter-category"
                                            data-filtervalue="{{ request('cat', '') }}">{{ request('cat') == '' || request('cat') == 'all' ? __('translation.categories') : (request('cat') == 'Residential' ? __('translation.residential') : (request('cat') == 'Commercial' ? __('translation.commercial') : (request('cat') == 'Hotels' ? __('translation.hotel') : (request('cat') == 'New Development' ? __('translation.new development') : (request('cat') == 'Restaurents' ? __('translation.restaurents') : __('translation.all')))))) }}</span>
                                        <i class='bx bx-caret-down'></i>
                                    </div>
                                    @php
                                        $categories = App\Models\Category::all();

                                    @endphp
                                    <ul class="options scroll-bar z-10">

                                        @foreach ($categories as $category)
                                            <li class="option">
                                                <span class="option-text text-primary"
                                                    data-filtervalue="{{ $category->name }}">

                                                   
                                                    @php
                                                    $locale = app()->getLocale();
                                                    $text = match ($locale) {
                                                        'ar' =>  $category->arabic_name,
                                                        'so' =>  $category->somali_name,
                                                        default => $category->name ?? '',
                                                    };
                                                @endphp
                                                {{ $text }}

                                                </span>
                                            </li>
                                        @endforeach

                                    </ul>
                                </div>
                            </div>

                        </div>

                        <hr class="mt-6 mb-3">
                        

                        <h1 class=" text-black font-semibold text-base">{{ __('translation.location') }}</h1>

                        <div class="mt-3 flex flex-wrap gap-3">
                           

                            <div class="custom-dropdown-container border border-primary rounded-lg px-3 py-3">
                                <div class="select-menu">
                                    <div class="select-btn">
                                        <span class="sBtn-text text-sm text-primary" id="mobile-filter-country"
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


                            <div class="custom-dropdown-container border border-primary rounded-lg px-3 py-3">
                                <div class="select-menu">
                                    <div class="select-btn">
                                        <span class="sBtn-text text-sm text-primary" id="mobile-filter-city"
                                            data-filtervalue="{{ request('city', '') }}">{{ request('city', __('translation.city')) }}</span>
                                        <i class='bx bx-caret-down'></i>
                                    </div>
                                    <ul id="mobile-filter-city-options" class="options scroll-bar z-10">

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


                            <div class="custom-dropdown-container border border-primary rounded-lg px-3 py-3">
                                <div class="select-menu">
                                    <div class="select-btn">
                                        <span class="sBtn-text text-sm text-primary" id="mobile-filter-area_name"
                                            data-filtervalue="{{ request('area_name', '') }}">{{ request('area_name', __('translation.area')) }}</span>
                                        <i class='bx bx-caret-down'></i>
                                    </div>
                                    <ul id="mobile-filter-area_name-options" class="options scroll-bar z-10">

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

                        <hr class="mt-6 mb-3">
                       
                    </div>



                    {{-- Price range --}}
                    <div class="flex flex-wrap lg:gap-[112px] gap-6">
                        <div>
                            <h1 class="text-black font-semibold text-base">{{ __('translation.price range') }}</h1>
                           <div class="flex flex-col sm:flex-row gap-3 sm:gap-[10px] mt-5">
                                <!-- Min Price -->
                                <div class="flex items-center gap-2">
                                    <label for="min_price" class="text-sm text-gray-600 hidden sm:block">Min:</label>
                                    <input id="min_price" name="min_price" type="text"
                                        value="{{ request('min_price', '') }}"
                                        class="w-full sm:w-[220px] h-[39px] border border-primary rounded-lg text-center focus:outline-none text-black text-lg"
                                        placeholder="0$" />
                                </div>
                                    <span class="text-secondary w-[8px]">-</span>
                                <!-- Max Price -->
                                <div class="flex items-center gap-2">
                                    <label for="max_price" class="text-sm text-gray-600 hidden sm:block">Max:</label>
                                    <input id="max_price" name="max_price" type="text"
                                        value="{{ request('max_price', '') }}"
                                        class="w-full sm:w-[220px] h-[39px] border border-primary rounded-lg text-center focus:outline-none text-black text-lg"
                                        placeholder="0$" />
                                </div>
                            </div>




   <script>
    function formatNumberWithCommas(input) {
    let value = input.value.replace(/,/g, ''); // remove existing commas
    if (!isNaN(value) && value !== '') {
        input.value = Number(value).toLocaleString('en-US');
    }
}

document.querySelectorAll('#min_price, #max_price').forEach(input => {
    input.addEventListener('blur', function() {
        formatNumberWithCommas(this);
    });
});

</script>



                        </div>
                    </div>

                    {{-- view amenities --}}

                    <hr class="mt-6">
                    <div class="">


                        @foreach ($amenity_categories as $category)
                            @if ($category->name == 'View')
                                <h1 class="text-black font-semibold text-base mt-5">{{ $category->name }}</h1>

                                <div class="flex flex-wrap items-center gap-[10px] mt-3">
                                    <div class="flex items-center mt-2">


                                        <input id="view_all" name="view_amenities" type="radio" value=""
                                            class="radio-label-btn-hidden" />

                                        <label for="view_all"
                                            class="radio-label-btn-label text-xs font-normal border border-primary rounded-lg text-primary ml-2 px-8 py-3 cursor-pointer peer-checked:bg-secondary  hover:bg-primaryHover hover:text-white">
                                            All
                                        </label>
                                    </div>

                                    @foreach ($category->amenities as $amenity)
                                        <div class="flex items-center mt-2">


                                            <input id="view_{{ $amenity->id }}" name="view_amenities"
                                                type="radio" value="{{ $amenity->id }}"
                                                class="radio-label-btn-hidden"
                                                {{ in_array($amenity->id, explode(',', request('amenities', ''))) ? 'checked' : '' }} />

                                            <label for="view_{{ $amenity->id }}"
                                                class="radio-label-btn-label text-xs font-normal border border-primary rounded-lg text-primary ml-2 px-8 py-2 cursor-pointer peer-checked:bg-secondary  hover:bg-primaryHover hover:text-white">
                                                {{ $amenity->name }}
                                            </label>
                                        </div>
                                    @endforeach

                                </div>
                            @endif
                        @endforeach

                    </div>
                    {{-- furnishing amenities --}}

                    <hr class="mt-6">
                    <div class="">


                        @foreach ($amenity_categories as $category)
                            @if ($category->name == 'Furnishing')
                                <h1 class="text-black font-semibold text-base mt-5">{{ $category->name }}</h1>

                                <div class="flex flex-wrap items-center gap-[10px] mt-3">
                                    <div class="flex items-center mt-2">


                                        <input id="furnishing_all" name="furnishing_amenities" type="radio"
                                            value="" class="radio-label-btn-hidden" />

                                        <label for="furnishing_all"
                                            class="radio-label-btn-label text-xs font-normal border border-primary rounded-lg text-primary ml-2 px-8 py-3 cursor-pointer peer-checked:bg-secondary  hover:bg-primaryHover hover:text-white">
                                            All
                                        </label>
                                    </div>

                                    @foreach ($category->amenities as $amenity)
                                        <div class="flex items-center mt-2">


                                            <input id="furnishing_{{ $amenity->id }}" name="furnishing_amenities"
                                                type="radio" value="{{ $amenity->id }}"
                                                class="radio-label-btn-hidden"
                                                {{ in_array($amenity->id, explode(',', request('amenities', ''))) ? 'checked' : '' }} />

                                            <label for="furnishing_{{ $amenity->id }}"
                                                class="radio-label-btn-label text-xs font-normal border border-primary rounded-lg text-primary ml-2 px-8 py-2 cursor-pointer peer-checked:bg-secondary  hover:bg-primaryHover hover:text-white">
                                                {{ $amenity->name }}
                                            </label>
                                        </div>
                                    @endforeach

                                </div>
                            @endif
                        @endforeach

                    </div>

                    <hr class="mt-6">
                    <div class="mt-6">
                        <h1 class="text-black font-semibold text-base">{{ __('translation.bedrooms') }}</h1>
                        <div class="flex flex-wrap items-center gap-[10px] mt-5 button-group-4">
                            <div class="flex items-center mt-2">


                                <input id="bedrooms_studio" name="bedrooms" type="radio" value="0"
                                    class="radio-label-btn-hidden"
                                    {{ request('bedrooms', '') == '0' ? 'checked' : '' }} />

                                <label for="bedrooms_studio"
                                    class="radio-label-btn-label text-xs font-normal border border-primary rounded-lg text-primary ml-2 px-7 py-2 cursor-pointer peer-checked:bg-secondary  hover:bg-primaryHover hover:text-white">
                                    Studio
                                </label>
                            </div>

                            @for ($i = 1; $i <= 10; $i++)
                                <div class="flex items-center mt-2">


                                    <input id="bedrooms_{{ $i }}" name="bedrooms" type="radio"
                                        value="{{ $i }}" class="radio-label-btn-hidden"
                                        {{ $i == request('bedrooms', '') ? 'checked' : '' }} />

                                    <label for="bedrooms_{{ $i }}"
                                        class="radio-label-btn-label text-xs font-normal border border-primary rounded-lg text-primary ml-2 px-7 py-2 cursor-pointer peer-checked:bg-secondary  hover:bg-primaryHover hover:text-white">
                                        {{ $i }}
                                    </label>
                                </div>
                            @endfor
                            </template>

                        </div>
                    </div>

                    <hr class="mt-6">
                    <div class="mt-6">
                        <h1 class="text-black font-semibold text-base">{{ __('translation.bathrooms') }}</h1>
                        <div class="flex flex-wrap items-center gap-[10px] mt-5 button-group-4">

                            @for ($i = 1; $i <= 5; $i++)
                                <div class="flex items-center mt-2">


                                    <input id="bathrooms_{{ $i }}" name="bathrooms" type="radio"
                                        value="{{ $i }}" class="radio-label-btn-hidden"
                                        {{ $i == request('bathrooms', '') ? 'checked' : '' }} />

                                    <label for="bathrooms_{{ $i }}"
                                        class="radio-label-btn-label text-xs font-normal border border-primary rounded-lg text-primary ml-2 px-7 py-2 cursor-pointer peer-checked:bg-secondary  hover:bg-primaryHover hover:text-white">
                                        {{ $i }}
                                    </label>
                                </div>
                            @endfor
                            </template>

                        </div>
                    </div>




                    {{-- amenities --}}

                    <style>
    /* ORANGE CHECKBOX */
    input[type="checkbox"].custom-orange:checked {
        background-color: #f97316; /* Tailwind orange-500 */
        border-color: #f97316;
    }
    input[type="checkbox"].custom-orange {
        appearance: none;
        -webkit-appearance: none;
        height: 1rem;
        width: 1rem;
        border: 1.5px solid #d1d5db; /* gray-300 */
        border-radius: 0.25rem;
        background-color: #f3f4f6; /* gray-100 */
        display: grid;
        place-content: center;
        position: relative;
    }
    input[type="checkbox"].custom-orange:checked::before {
        content: '✔';
        font-size: 0.75rem;
        color: white;
    }
</style>

<div class="mt-8 space-y-10">
    @foreach ($amenity_categories as $category)
        @if (!in_array($category->name, ['View', 'Furnishing']))
            <div class="mt-4">
                <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">{{ $category->name }}</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($category->amenities as $amenity)
                        <label for="amenity-{{ $amenity->id }}" class="flex items-center space-x-3 bg-gray-50 p-2 rounded shadow-sm hover:shadow-md transition cursor-pointer">
                            <input
                                id="amenity-{{ $amenity->id }}"
                                name="amenities[]"
                                type="checkbox"
                                value="{{ $amenity->id }}"
                                class="custom-orange"
                                {{ in_array($amenity->id, explode(',', request('amenities', ''))) ? 'checked' : '' }}
                            />

                            <span style="    padding-left: 10px;" class="flex items-center space-x-2 text-sm text-gray-700">
                                @if ($amenity->icon)
                                    <i style="padding-bottom: 4px;padding-right: 4px;color:rgb(0 0 124);" class="{{ $amenity->icon }} text-orange-500 text-lg"></i>
                                @endif
                                <span style="color:rgb(0 0 124);">{{ $amenity->name }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>


                    <hr class="mt-6">
                    <div class="flex justify-end mt-6 gap-3">
                        <button onclick="clearAllAdvancedFilters()" id="clear-all-advanced-filters"
                            class="w-[111px] h-[55px] border border-primary hover:bg-[#EAEAFF] rounded-lg text-primary text-[15px] font-semibold">{{ __('translation.clear all') }}</button>
                        <button type="submit" id="advanced-filters-apply"
                            class="w-[202px] h-[55px] bg-primary hover:bg-primaryHover text-white rounded-lg text-[15px] font-semibold">{{ __('translation.show properties') }}</button>
                    </div>
                    <hr class="mt-6">
                </form>
            </div>
        </div>

    </div>


</div>
{{-- Filter PopUp  End --}}
