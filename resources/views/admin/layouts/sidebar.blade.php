 <!-- Desktop sidebar -->
 <div
     class="w-[250px] h-screen sidebar scroll-bar relative flex-shrink-0 hidden lg:flex flex-col  gap-4 bg-white text-black px-4 py-5">
     <div class="h-full">

         <!-- logo Icon  -->
         <div class="flex items-center">
             <div>
                 <img src="{{ asset('svgs/main-logo.svg') }}" />
             </div>
         </div>
         <!-- nav Links -->
         <ul class="nav-links " style="padding-bottom: 100px" >
      
            @if(Auth::user()?->role_id == 1 || Auth::user()?->role_id == 2 || Auth::user()?->role_id == 3)
            <li>
                <a @if(Auth::user()?->role_id == 1)
                    href="{{route('admin.dashboard')}}"
                    @elseif(Auth::user()?->role_id == 2)
                    href="{{route('agency.dashboard')}}"
                    @elseif(Auth::user()?->role_id == 3)
                    href="{{route('agent.dashboard')}}"
                    @endif
                     class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ (request()->routeIs('admin.dashboard') || request()->routeIs('agency.dashboard') || request()->routeIs('agent.dashboard')) ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-home text-xl'></i>
                    <span class="text-sm font-semibold">Dashboard</span>
                </a>
            </li>
            @endif
            

            


            @if(Auth::user()?->role_id == 1) 

        
                @if(Auth::user()?->id == 1 || in_array('listings requests', hasPermission()))
                    <li>
                        <a href="{{ route('admin.listings') }}" 
                           class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary 
                           {{ request()->routeIs('admin.listings') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                            <i class='bx bxs-calculator text-xl'></i>
                            <span class="text-sm font-semibold">Listings Requests</span>
                        </a>
                    </li>
                @endif



                    {{-- Agencies --}}
                    @if(Auth::user()?->id == 1 || in_array('manage agencies', hasPermission()) || in_array('new agency request', hasPermission()))
                        <li class="{{ request()->routeIs('admin.agencies*') ? 'showMenu active' : '' }}">
                            <div class="iocn-link rounded-lg">
                                <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.agencies*') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                    <i class='bx bx-bookmarks text-xl'></i>
                                    <span class="font-semibold text-sm">Agencies</span>
                                </a>
                            </div>
                            <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                                @if(Auth::user()?->id == 1 || in_array('manage agencies', hasPermission()))
                                    <li>
                                        <a href="{{ route('admin.agencies') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.agencies') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                                            Manage Agencies
                                        </a>
                                    </li>
                                @endif

                                @if(Auth::user()?->id == 1 || in_array('new agency request', hasPermission()))
                                    <li>
                                        <a href="{{ route('admin.agencies.requests') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.agencies.requests') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                                            New Agencies Request
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif


                    {{-- Website Management --}}
                    @if(Auth::user()?->id == 1 || in_array('website management', hasPermission()))
                        <li class="{{ request()->routeIs('admin.home') || request()->routeIs('admin.properties') || request()->routeIs('admin.agencie') || request()->routeIs('admin.about') || request()->routeIs('admin.media') || request()->routeIs('admin.banner_slider.index') || request()->routeIs('admin.contact')  || request()->routeIs('admin.login') ? 'showMenu active' : '' }}">
                            <div class="iocn-link rounded-lg">
                                <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.home') || request()->routeIs('admin.properties') || request()->routeIs('admin.agencie') || request()->routeIs('admin.about')|| request()->routeIs('admin.media') || request()->routeIs('admin.banner_slider.index') || request()->routeIs('admin.contact') || request()->routeIs('admin.login') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                    <i class='bx bx-bookmarks text-xl'></i>
                                    <span class="font-semibold text-sm">Website Management</span>
                                </a>
                            </div>
                            <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                                <li><a href="{{ route('admin.banner_slider.index') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.banner_slider.index') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Home</a></li>
                                <li><a href="{{ route('admin.properties') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.properties') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Properties</a></li>
                                <li><a href="{{ route('admin.agencie') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.agencie') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Agencies</a></li>
                                <li><a href="{{ route('admin.about') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.about') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">About us</a></li>
                                <li><a href="{{ route('admin.media') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.media') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Media</a></li>
                                <li><a href="{{ route('admin.contact') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.contact') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Contact</a></li>
                                <li><a href="{{ route('admin.login') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.login') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Login/Register</a></li>
                            </ul>
                        </li>
                    @endif


                    {{-- Plan Revise Requests --}}
                    @if(Auth::user()?->id == 1 || in_array('plans revise requests', hasPermission()))
                        <li>
                            <a href="{{ route('admin.request.plans') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.request.plans') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                <i class='bx bxs-credit-card-front text-xl'></i>
                                <span class="text-sm font-semibold">Plan Revise Requests</span>
                            </a>
                        </li>
                    @endif


                    {{-- Payment Plans --}}
                    @if(Auth::user()?->id == 1 || in_array('payment plans', hasPermission()))
                        <li>
                            <a href="{{ route('admin.payment-plans') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.payment-plans') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                <i class='bx bxs-credit-card-front text-xl'></i>
                                <span class="text-sm font-semibold">Payment Plans</span>
                            </a>
                        </li>
                    @endif


                    {{-- Media Blog --}}
                    @if(Auth::user()?->id == 1 || in_array('media blog', hasPermission()))
                        <li>
                            <a href="{{ route('admin.media-blog.index') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.media-blog.create') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                <i class='bx bxs-book-open text-xl'></i>
                                <span class="text-sm font-semibold">Media Blog</span>
                            </a>
                        </li>
                    @endif

                    {{-- WhatsApp Clicks --}}
                    {{-- @if(Auth::user()?->id == 1) --}}
                        <li>
                            <a href="{{ route('admin.whatsapp.clicks') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.whatsapp.clicks') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                <i class='bx bxl-whatsapp text-xl'></i>
                                <span class="text-sm font-semibold">WhatsApp Clicks</span>
                            </a>
                        </li>
                    {{-- @endif --}}

                    {{-- SEO Management --}}
                    @if(Auth::user()?->role_id == 1)
                        <li>
                            <a href="{{ route('admin.seo.index') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.seo.*') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                <i class='bx bx-search-alt text-xl'></i>
                                <span class="text-sm font-semibold">SEO Management</span>
                            </a>
                        </li>
                    @endif

                    {{-- Settings --}}
                    @if(Auth::user()?->role_id == 1)
                        <li class="{{ request()->routeIs('admin.languages*') ? 'showMenu active' : '' }}">
                            <div class="iocn-link rounded-lg">
                                <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.languages*') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                    <i class='bx bx-cog text-xl'></i>
                                    <span class="font-semibold text-sm">Settings</span>
                                </a>
                            </div>
                            <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                                <li><a href="{{ route('admin.languages.index') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.languages.index') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Languages</a></li>
                                <li><a href="{{ route('admin.translations.index') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.translations.index') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Translations</a></li>
                            </ul>
                        </li>
                    @endif


                    {{-- Users Management --}}
                    @if(Auth::user()?->id == 1 || in_array('admin users', hasPermission()))
                        <li class="{{ request()->routeIs('admin.userslist') || request()->routeIs('admin.users.edit') || request()->routeIs('admin.roles') || request()->routeIs('admin.roles.create') || request()->routeIs('admin.roles.edit') || request()->routeIs('admin.permissions.index') || request()->routeIs('admin.roles.permissions') ? 'showMenu active' : '' }}">
                            <div class="iocn-link rounded-lg">
                                <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.userslist') || request()->routeIs('admin.users.edit') || request()->routeIs('admin.roles') || request()->routeIs('admin.roles.create') || request()->routeIs('admin.roles.edit') || request()->routeIs('admin.permissions.index') || request()->routeIs('admin.roles.permissions')  ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                    <i class='bx bx-bookmarks text-xl'></i>
                                    <span class="font-semibold text-sm">Users Management</span>
                                </a>
                            </div>
                            <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                                <li><a href="{{ route('admin.userslist') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.userslist') || request()->routeIs('admin.users.edit') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Users</a></li>
                                <li><a href="{{ route('admin.roles') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.roles') || request()->routeIs('admin.roles.create') || request()->routeIs('admin.roles.edit') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Roles</a></li>
                                <li><a href="{{ route('admin.roles.permissions') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.permissions.index') || request()->routeIs('admin.roles.permissions') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Permissions</a></li>
                            </ul>
                        </li>
                    @endif


                    {{-- Location --}}
                    @if(Auth::user()?->id == 1 || in_array('location', hasPermission()))
                        <li class="{{ request()->routeIs('admin.countries') || request()->routeIs('admin.cities') || request()->routeIs('admin.areas') ? 'showMenu active' : '' }}">
                            <div class="iocn-link rounded-lg">
                                <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('admin.countries') || request()->routeIs('admin.cities') || request()->routeIs('admin.areas') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                    <i class='bx bx-map text-xl'></i>
                                    <span class="font-semibold text-sm">Location</span>
                                </a>
                            </div>
                            <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                                <li><a href="{{ route('admin.countries') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.countries') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Countries</a></li>
                                <li><a href="{{ route('admin.cities') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.cities') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Cities</a></li>
                                <li><a href="{{ route('admin.areas') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('admin.areas') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">Areas</a></li>
                            </ul>
                        </li>
                    @endif


                    {{-- Enquiries --}}
                    @if(Auth::user()?->id == 1 || in_array('enquiries', hasPermission()))
                        <li>
                            <a href="{{ route('admin.enquiries') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('admin.enquiries') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                <i class='bx bxs-calculator text-xl'></i>
                                <span class="text-sm font-semibold">Enquiries</span>
                            </a>
                        </li>
                    @endif


                    {{-- Subscriber Users --}}
                    @if(Auth::user()?->id == 1 || in_array('subscriber users', hasPermission()))
                        <li>
                            <a href="{{ route('admin.users') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('admin.users') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                                <i class='bx bxs-user text-xl'></i>
                                <span class="text-sm font-semibold">Subscriber Users</span>
                            </a>
                        </li>
                    @endif

 


            @endif






            
           
            <!-- Agency Sidebar  -->
            @if(Auth::user()?->role_id == 3)
            <li>
                <a href="@if(Auth::user()?->role_id == 3) {{ route('agent.listings') }} @endif" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('agency.listings') || request()->routeIs('agent.listings') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-calculator text-xl'></i>
                    <span class="text-sm font-semibold">Listings</span>
                </a>
            </li>
            @endif
            @if(Auth::user()?->role_id == 2)
            <li>
                <a href="{{route('agency.listings')}}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('agency.listings')  ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-calculator text-xl'></i>
                    <span class="text-sm font-semibold">Listings</span>
                </a>
            </li>

            @endif
            @if(Auth::user()?->role_id == 2)
            <li class="{{ request()->routeIs('agency.management') || request()->routeIs('agency.management.agents') ? 'showMenu active' : '' }}">
                <div class="iocn-link rounded-lg">
                    <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('agency.management') || request()->routeIs('agency.management.agents') || request()->routeIs('agency.management.agent.add') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bx-bookmarks text-xl'></i>
                        <span class="font-semibold text-sm">Agency Management</span>
                    </a>
                </div>
                <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                    <li>
                        <a href="{{ route('agency.management') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('agency.management') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Agency
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('agency.management.agents') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('agency.management.agents') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Agents
                        </a>
                    </li>
                </ul>
            </li>
            @endif

            @if(Auth::user()?->role_id == 2)
                <li>
                    <a href="{{ route('agency.enquiries') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('agency.enquiries') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bxs-calculator text-xl'></i>
                        <span class="text-sm font-semibold">Enquiries</span>
                    </a>
                </li>
            @endif

            @if(Auth::user()?->role_id == 3)
                <li>
                    <a href="{{ route('agent.enquiries') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('agent.enquiries') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bxs-calculator text-xl'></i>
                        <span class="text-sm font-semibold">Enquiries</span>
                    </a>
                </li>
            @endif

            @if(Auth::user()?->role_id == 2)
            @can('manage plans')
            <li>
                <a href="{{ route('agency.revise.plan') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('agency.revise.plan') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-calculator text-xl'></i>
                    <span class="text-sm font-semibold">Revise Plan</span>
                </a>
            </li>
            @endcan
            @endif
        
        </ul>
     </div>
 </div>
