<style>
    .sticky-header {
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        z-index: 19;
    }


</style>
<header
    class="container flex justify-between sticky-header bg-white  @if (request()->is('properties') ||
            request()->routeIs('property.detail') ||
            request()->routeIs('agency.detail') ||
            request()->routeIs('agent.detail') ||
            request()->is('agencies')) w-full gap-2  @endif items-center py-6 relative"
    x-data="{ modelOpen: false }">
    @if (
        !request()->is('properties') &&
            !request()->routeIs('property.detail') &&
            !request()->is('agencies') &&
            !request()->routeIs('agency.detail') &&
            !request()->routeIs('agent.detail'))
        <button class="block lg:hidden focus:outline-none" id="mobile-menu-button">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
        </button>
    @endif
    <a href="{{ route('home') }}" class="@if (request()->is('properties') ||
            request()->routeIs('property.detail') ||
            request()->routeIs('agency.detail') ||
            request()->routeIs('agent.detail') ||
            request()->is('agencies')) lg:block hidden @endif"><img
            src="{{ asset('svgs/main-logo.svg') }}" alt="" class="sm:w-[175px] w-[140px]"></a>
    <ul
        class="text-primary font-medium md:text-sm lg:text-base text-base lg:flex items-center hidden gap-6 md:gap-4 xl:gap-6">
        <li class="hover:text-secondary {{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}">{{ __('translation.home') }}</a>
        </li>
        <li class="relative hover:text-secondary {{ request()->routeIs('properties') ? 'active' : '' }}">
            <div class="text-primary hover:text-secondary font-medium cursor-pointer" id="propertiesToggle">
                {{ __('translation.properties') }}<i class="bx bx-chevron-down"></i></div>
            <div id="dropdown" class="absolute bg-white rounded-lg w-[200px] mt-10 hidden z-20 shadow-lg p-2">
                <div class="relative group">
                    <div class="px-3 py-2 hover:bg-[#EAEAFF] rounded-lg flex justify-between items-center cursor-pointer"
                        data-category="buy">
                        <span class="text-primary font-medium">{{ __('translation.buy') }}</span>
                        <i class="bx bx-chevron-right text-primary"></i>
                    </div>
                    <div
                        class="subcategories absolute left-full top-0 bg-white rounded-lg p-2 hidden w-[175px] z-30 shadow-lg">
                        @foreach ($categories as $category)
                            <a href="{{ route('properties') }}?type=sell&cat={{ str_replace(' ', '%20', $category->name) }}">
                                <div class="p-2 flex justify-between items-center hover:bg-[#EAEAFF] rounded-lg">
                                    <span class="text-primary font-medium">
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
                                                                    </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="relative group">
                    <div class="px-3 py-2 hover:bg-[#EAEAFF] rounded-lg flex justify-between items-center cursor-pointer"
                        data-category="buy">
                        <span class="text-primary font-medium">{{ __('translation.rent') }}</span>
                        <i class="bx bx-chevron-right text-primary"></i>
                    </div>
                    <div
                        class="subcategories  absolute left-full top-0 bg-white rounded-lg p-2 hidden w-[175px] z-30 shadow-lg">
                        @foreach ($categories as $category)
                            <a
                                href="{{ route('properties') }}?type=rent&cat={{ str_replace(' ', '%20', $category->name) }}">
                                <div class="p-2 flex justify-between items-center hover:bg-[#EAEAFF] rounded-lg">
                                    <span class="text-primary font-medium">
                                        @php
                                            $locale = app()->getLocale();
                                            $text = match ($locale) {
                                                'ar' =>  $category->arabic_name,
                                                'so' =>  $category->somali_name,
                                                default => $category->name ?? '',
                                            };
                                        @endphp
                                        {{ $text }}
                                    </span>                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </li>
        <li class="hover:text-secondary {{ request()->routeIs('agencies') ? 'active' : '' }}"><a
                href="{{ route('agencies') }}">{{ __('translation.agencies') }}</a></li>
        <li class="hover:text-secondary {{ request()->routeIs('about') ? 'active' : '' }}"><a
                href="{{ route('about') }}">{{ __('translation.about-us') }}</a></li>
        <li class="hover:text-secondary {{ request()->routeIs('media-blogs.index') ? 'active' : '' }}"><a
                href="{{ route('media-blogs.index') }}">{{ __('translation.media') }}</a></li>
        <li class="hover:text-secondary {{ request()->routeIs('contact') ? 'active' : '' }}"><a
                href="{{ route('contact') }}">{{ __('translation.contact-us') }}</a></li>
        <!-- <li class="hover:text-secondary {{ request()->routeIs('privacy') ? 'active' : '' }}"><a
                href="{{ route('privacy') }}">{{ __('translation.privacy') }}</a></li>
        <li class="hover:text-secondary {{ request()->routeIs('terms') ? 'active' : '' }}"><a
                href="{{ route('terms') }}">{{ __('translation.terms') }}</a></li> -->
    </ul>
    <div class="lg:flex lg:gap-8 gap-4 items-center hidden">
    <div class="custom-dropdown">
        <button onclick="toggleOptions()"
            class="flex gap-2 md:text-sm lg:text-base text-base font-medium text-primary hover:text-secondary">
            @php
                $currentLanguage = \App\Models\Language::where('code', app()->getLocale())->first();
            @endphp
            {{ $currentLanguage->name ?? 'English' }}
        </button>
        <div class="flex flex-col absolute hidden bg-white shadow-md border border-gray-300 rounded-md top-[65px] w-20"
            style="z-index: 999" id="dropdownOptions">
            
           <?php if(session('locale') != 'en' && session('locale') != ''){ ?>
                <div  onclick="selectOption('en')"
                    class="flex justify-center p-2 text-primary hover:bg-[#EAEAFF] hover:text-secondary">
                    English
                </div>
           <?php } ?>

           <?php if(session('locale') != 'ar'){ ?>
                <div onclick="selectOption('ar')"
                    class="flex justify-center p-2 text-primary hover:bg-[#EAEAFF] hover:text-secondary">
                    عربي
                </div>
            <?php } ?>

            <?php if(session('locale') != 'so'){ ?>
                <div onclick="selectOption('so')"
                    class="flex justify-center p-2 text-primary hover:bg-[#EAEAFF] hover:text-secondary">
                    Somali
                </div>
            <?php } ?>

        </div>
    </div>
        @if (!Auth::check())
            <a href="{{ route('login') }}"
                class="bg-primary hover:bg-primaryHover duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white text-base">{{ __('translation.login/register') }}</a>
        @elseif (Auth::user()->role_id == 1)
            <a href="{{ route('admin.dashboard') }}"
                class="bg-primary hover:bg-primaryHover duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white text-base">{{ __('Dashboard') }}</a>
        @elseif (Auth::user()->role_id == 3)
            <a href="{{ route('agent.dashboard') }}"
                class="bg-primary hover:bg-primaryHover duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white text-base">{{ __('Dashboard') }}</a>
        @elseif(Auth::user()->role->name == 'agency')
            <a href="{{ route('agency.dashboard') }}"
                class="bg-primary hover:bg-primaryHover duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white text-base">{{ __('Dashboard') }}</a>
        @else
            <a href="{{ route('login') }}"
                class="bg-primary hover:bg-primaryHover duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white text-base">{{ __('translation.login/register') }}</a>
        @endif
    </div>
    @if (
        !request()->is('properties') &&
            !request()->routeIs('property.detail') &&
            !request()->routeIs('agency.detail') &&
            !request()->routeIs('agent.detail') &&
            !request()->is('agencies'))

        @if (!Auth::check())
            <a href="{{ route('login') }}"
                class="bg-primary hover:bg-primaryHover lg:hidden block duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white sm:text-base text-xs">{{ __('translation.login') }}</a>
        @elseif (Auth::user()->role_id == 1)
            <a href="{{ route('admin.dashboard') }}"
                class="bg-primary hover:bg-primaryHover lg:hidden block duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white sm:text-base text-xs">{{ __('Dashboard') }}</a>
        @elseif (Auth::user()->role_id == 3)
            <a href="{{ route('agent.dashboard') }}"
                class="bg-primary hover:bg-primaryHover lg:hidden block duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white sm:text-base text-xs">{{ __('Dashboard') }}</a>
        @elseif(Auth::user()->role->name == 'agency')
            <a href="{{ route('agency.dashboard') }}"
                class="bg-primary hover:bg-primaryHover lg:hidden block duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white sm:text-base text-xs">{{ __('Dashboard') }}</a>
        @else
            <a href="{{ route('login') }}"
                class="bg-primary hover:bg-primaryHover lg:hidden block duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white sm:text-base text-xs">{{ __('translation.login') }}</a>
        @endif

        {{-- <a href="{{ route('login') }}"
            class="bg-primary hover:bg-primaryHover lg:hidden block duration-150 ease-out rounded-lg sm:py-[10px] sm:px-6 py-2 px-4 text-white sm:text-base text-xs">{{ __('translation.login') }}</a> --}}
    @endif
    @if (request()->is('properties') ||
            request()->routeIs('property.detail') ||
            request()->routeIs('agency.detail') ||
            request()->routeIs('agent.detail') ||
            request()->is('agencies'))
        <button class="block lg:hidden focus:outline-none" id="mobile-menu-button">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
        </button>
        <div class="flex lg:hidden gap-2 items-center w-full bg-[#EAEAFF] px-5 rounded-[44px] h-[52px]">
            <input type="text" id="search" name="mobile_search" placeholder="Enter keywords" value="{{ request('keyword', '') }}"
                class="mobile_search_input w-full text-black text-sm focus:outline-none h-[52px] sm:h-full bg-[#EAEAFF]">
            <i class='bx bx-search sombar-search-btn cursor-pointer text-white bg-primary p-2 rounded-full'></i>
        </div>
        <div class="lg:hidden block advanced-filters-btn cursor-pointer">
            <img src="{{ asset('svgs/filter-home.svg') }}" alt="Filter icon" class="h-6 w-6">
        </div>
    @endif
    <x-more-filters-popup />
</header>
<!-- Mobile Menu -->
<div class="fixed top-0 left-0 w-full bg-white z-20 h-full shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out"
    id="mobile-menu">
    <div class="flex items-center p-4 border-b">
        <button class="focus:outline-none" id="mobile-menu-close-button">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                </path>
            </svg>
        </button>
        <div class="w-full flex justify-center">
            <a href="{{ route('home') }}"><img src="{{ asset('svgs/main-logo.svg') }}" alt=""
                    class="sm:w-[175px] w-[140px] justify-center"></a>
        </div>
    </div>
    <ul class="text-primary font-medium text-base flex flex-col gap-3 p-4 overflow-y-auto">
        <li>
            @if (!Auth::check())
                <a href="{{ route('login') }}"
                    class="bg-primary hover:bg-primaryHover transition duration-150 ease-out rounded-lg w-full h-12 flex justify-center items-center text-white text-base">{{ __('translation.login/register') }}</a>
            @elseif (Auth::user()->role_id == 1)
                <a href="{{ route('admin.dashboard') }}"
                    class="bg-primary hover:bg-primaryHover transition duration-150 ease-out rounded-lg w-full h-12 flex justify-center items-center text-white text-base">{{ __('Dashboard') }}</a>
            @elseif (Auth::user()->role_id == 3)
                <a href="{{ route('agent.dashboard') }}"
                    class="bg-primary hover:bg-primaryHover transition duration-150 ease-out rounded-lg w-full h-12 flex justify-center items-center text-white text-base">{{ __('Dashboard') }}</a>
            @elseif(Auth::user()->role_id == 2)
                <a href="{{ route('agency.dashboard') }}"
                    class="bg-primary hover:bg-primaryHover transition duration-150 ease-out rounded-lg w-full h-12 flex justify-center items-center text-white text-base">{{ __('Dashboard') }}</a>
            @else
                <a href="{{ route('login') }}"
                    class="bg-primary hover:bg-primaryHover transition duration-150 ease-out rounded-lg w-full h-12 flex justify-center items-center text-white text-base">{{ __('translation.login') }}</a>
            @endif
            {{-- <a href="{{ route('login') }}"
                class="bg-primary hover:bg-primaryHover transition duration-150 ease-out rounded-lg w-full h-12 flex justify-center items-center text-white text-base">{{ __('translation.login') }}</a> --}}
        </li>
        <li class="relative">
            <a href="{{ route('home') }}"
                class="block p-2 rounded-lg hover:bg-gray-200 transition-colors">{{ __('translation.home') }}</a>
        </li>
        <li class="relative">
            <div class="flex justify-between items-center p-2 rounded-lg hover:bg-gray-200 cursor-pointer"
                id="mobile-properties-toggle">
                <span>{{ __('translation.properties') }}</span>
                <i class="bx bx-chevron-down text-primary"></i>
            </div>
            <ul id="mobile-dropdown" class="bg-white p-2 w-full hidden">
                <li class="relative">
                    <div class="flex justify-between items-center p-2 rounded-lg hover:bg-gray-100 cursor-pointer category-toggle"
                        data-category="buy">
                        <span class="text-primary">{{ __('translation.buy') }}</span>
                        <i class="bx bx-chevron-down text-primary"></i>
                    </div>
                    <ul class="subcategory-list hidden p-2">
                       
                       @foreach ($categories as $category)
                            <li class="p-2 flex items-center hover:bg-gray-200 cursor-pointer">
                                <a href="{{ route('properties') }}?type=sell&cat={{ $category->name }}">
                                    @php
                                        $locale = app()->getLocale();
                                        $text = match ($locale) {
                                            'ar' => $category->arabic_name,
                                            'so' => $category->somali_name,
                                            default => $category->name ?? '',
                                        };
                                    @endphp
                                    {{ $text }}
                                </a>
                            </li>
                        @endforeach



                    </ul>
                </li>
                <li class="relative">
                    <div class="flex justify-between items-center p-2 mt-1 rounded-lg hover:bg-gray-200 cursor-pointer category-toggle"
                        data-category="rent">
                        <span class="text-primary">{{ __('translation.rent') }}</span>
                        <i class="bx bx-chevron-down text-primary"></i>
                    </div>
                    <ul class="subcategory-list hidden p-2">
                         @foreach ($categories as $category)
                            <li class="p-2 flex items-center hover:bg-gray-200 cursor-pointer">
                                <a href="{{ route('properties') }}?type=rent&cat={{ $category->name }}">
                                    @php
                                        $locale = app()->getLocale();
                                        $text = match ($locale) {
                                            'ar' => $category->arabic_name,
                                            'so' => $category->somali_name,
                                            default => $category->name ?? '',
                                        };
                                    @endphp
                                    {{ $text }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            </ul>






        </li>
        <li>
            <a href="{{ route('agencies') }}"
                class="block p-2 rounded-lg hover:bg-gray-200 transition-colors">{{ __('translation.agencies') }}</a>
        </li>
        <li>
            <a href="{{ route('about') }}"
                class="block p-2 rounded-lg hover:bg-gray-200 transition-colors">{{ __('translation.about-us') }}</a>
        </li>
        <li>
            <a href="{{ route('media-blogs.index') }}"
                class="block p-2 rounded-lg hover:bg-gray-200 transition-colors">{{ __('translation.media') }}</a>
        </li>
        <li>
            <a href="{{ route('contact') }}"
                class="block p-2 rounded-lg hover:bg-gray-200 transition-colors">{{ __('translation.contact-us') }}</a>
        </li>
        <li>
            <div class="custom-dropdown bg-gray-200  rounded-lg w-full text-primary justify-center">
                <button onclick="toggleOptionsm()"
                    class="flex gap-2 md:text-sm lg:text-base text-base font-medium text-primary hover:text-secondary text-center" style="background-color: transparent; ">
                    <?php
                    if (session('locale') == 'ar') {
                        echo 'عربي';
                    } elseif (session('locale') == 'so') {
                        echo 'Somali';
                    } else {
                        echo 'English';
                    }
                    ?>
                </button>
                <script>
                   
                </script>
                <div class="flex flex-col absolute hidden bg-white shadow-md border border-gray-300 rounded-md top-[65px] w-20"
                    style="z-index: 999;     top: 60%;width: 95%;" id="dropdownOptions2">
                   

                    <?php if(session('locale') != 'en' && session('locale') != ''){ ?>
                    <div onclick="selectOption('en')"
                                class="{{ session('locale') == 'ar' ? '' : '' }}flex justify-center p-2 text-primary hover:bg-[#EAEAFF] hover:text-secondary">
                                English</div>
                    <?php } ?>   
                    <?php if(session('locale') != 'ar'){ ?>        
                            <div onclick="selectOption('ar')"
                                class="{{ session('locale') == 'ar' ? '' : '' }}flex justify-center p-2 text-primary hover:bg-[#EAEAFF] hover:text-secondary">
                                عربي</div>
                    <?php } ?>   
                    <?php if(session('locale') != 'so'){ ?>         
                            <div onclick="selectOption('so')"
                                class="{{ session('locale') == 'so' ? '' : '' }}flex justify-center p-2 text-primary hover:bg-[#EAEAFF] hover:text-secondary">
                                Somali</div>
                        </div>
                    <?php } ?>    
                </div>

        </li>
    </ul>
</div>

<script>
    // document.addEventListener('click', function(event) {
        
    //     var dropdown = document.getElementById("dropdownOptions");
    //     var button = document.querySelector(".custom-dropdown button");

    //     // Check if the clicked target is NOT inside the dropdown or the button
    //     if (!dropdown.contains(event.target) && !button.contains(event.target)) {
    //         dropdown.style.display =  "none" ;
    //         dropdown.hide();; // hide the dropdown
    //     }

    // });


    function toggleOptions() {
        var options = document.getElementById("dropdownOptions");
        options.style.display = (options.style.display === "block") ? "none" : "block";
        options.style.cursor = "pointer";
    }
    function toggleOptionsm() {
        var options = document.getElementById("dropdownOptions2");
        options.style.display = (options.style.display === "block") ? "none" : "block";
        options.style.cursor = "pointer";
    }


    function selectOption(option) {
        var url = "{{ route('lang', ':locale') }}"; 
        url = url.replace(':locale', option);

        $.ajax({
            url: url,
            type: 'GET',
            success: function(data) {
                location.reload();
            }
        });
    }


</script>
