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
                <a 
                    href="{{route('rolesPerm.dashboard')}}"
                    @elseif(Auth::user()?->role_id == 2)
                    href="{{route('agency.dashboard')}}"
                    @elseif(Auth::user()?->role_id == 3)
                    href="{{route('agent.dashboard')}}"
                   
                     class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ (request()->routeIs('rolesPerm.dashboard') || request()->routeIs('agency.dashboard') || request()->routeIs('agent.dashboard')) ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-home text-xl'></i>
                    <span class="text-sm font-semibold">Dashboard</span>
                </a>
            </li>
            @endif
           
            
            <li>
                <a href="{{ route('rolesPerm.listings') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('rolesPerm.listings') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-calculator text-xl'></i>
                    <span class="text-sm font-semibold">Listings Requests</span>
                </a>
            </li>

           
   
            
            <li class="{{ request()->routeIs('rolesPerm.agencies') || request()->routeIs('rolesPerm.agencies.requests') || request()->routeIs('rolesPerm.agencies.active') || request()->routeIs('rolesPerm.agencies.disabled') ? 'showMenu active' : '' }}">
                <div class="iocn-link rounded-lg">
                    <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('rolesPerm.agencies') || request()->routeIs('rolesPerm.agencies.requests') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bx-bookmarks text-xl'></i>
                        <span class="font-semibold text-sm">Agencies</span>
                    </a>
                </div>
                <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                    <li>
                        <a href="{{ route('rolesPerm.agencies') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.agencies') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Manage Agencies
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.agencies.requests') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.agencies.requests') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            New Agencies Request
                        </a>
                    </li>
                    {{-- <li>
                        <a href="{{ route('rolesPerm.agencies.active') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.agencies.active') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Active Agencies
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.agencies.disabled') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.agencies.disabled') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Disabled Agencies
                        </a>
                    </li> --}}
                </ul>
            </li>
       
            
            <li class="{{  request()->routeIs('rolesPerm.home') || request()->routeIs('rolesPerm.properties') || request()->routeIs('rolesPerm.agencie') || request()->routeIs('rolesPerm.about') || request()->routeIs('rolesPerm.media') || request()->routeIs('rolesPerm.banner_slider.index ') || request()->routeIs('rolesPerm.contact')  || request()->routeIs('rolesPerm.login') ? 'showMenu active' : '' }}">
                <div class="iocn-link rounded-lg">
                    <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('rolesPerm.home') || request()->routeIs('rolesPerm.properties') || request()->routeIs('rolesPerm.agencie') || request()->routeIs('rolesPerm.about')|| request()->routeIs('rolesPerm.media') || request()->routeIs('rolesPerm.banner_slider.index ') || request()->routeIs('rolesPerm.contact') || request()->routeIs('rolesPerm.login') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bx-bookmarks text-xl'></i>
                        <span class="font-semibold text-sm">Website Management</span>
                    </a>
                </div>
                <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                    <li>
                        <a href="{{ route('rolesPerm.banner_slider.index') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.banner_slider.index') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.properties') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.properties') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Properties
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.agencie') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.agencie') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Agencies
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.about') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.about') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            About us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.media') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.media') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Media
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('rolesPerm.contact') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.contact') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Contact
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.login') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.login') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Login/Register
                        </a>
                    </li>
                </ul>
            </li>
           

           

            
            <li>
                <a href="{{ route('rolesPerm.request.plans') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('rolesPerm.request.plans') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-credit-card-front text-xl'></i>
                    <span class="text-sm font-semibold">Plan Revise Requests</span>
                </a>
            </li>
          
     
          
            <li>
                <a href="{{ route('payment-plans') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('rolesPerm.payment-plans') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-credit-card-front text-xl'></i>
                    <span class="text-sm font-semibold">Payment Plans</span>
                </a>
            </li>
            
        
           
            <li>
                <a href="{{ route('rolesPerm.media-blog.index') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('rolesPerm.media-blog.create') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-book-open text-xl'></i>
                    <span class="text-sm font-semibold">Media Blog</span>
                </a>
            </li>
            
         
            

             <li class="{{  request()->routeIs('rolesPerm.user-roles.index') || request()->routeIs('rolesPerm.roles.permissions') ? 'showMenu active' : '' }}">
                <div class="iocn-link rounded-lg">
                    <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('rolesPerm.user-roles.index') || request()->routeIs('rolesPerm.permissions.index') || request()->routeIs('rolesPerm.roles.permissions')  ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bx-bookmarks text-xl'></i>
                        <span class="font-semibold text-sm">Admin Users</span>
                    </a>
                </div>
                <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                    <li>
                        <a href="{{ route('rolesPerm.user-roles.index') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.user-roles.index') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Manage Roles
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.permissions.index') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.roles.permissions') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Manage Permissions
                        </a>
                    </li>
                </ul>
            </li>

           
         

        
            <li class="{{ request()->routeIs('rolesPerm.countries') || request()->routeIs('rolesPerm.cities') || request()->routeIs('rolesPerm.areas') ? 'showMenu active' : '' }}">
                <div class="iocn-link rounded-lg">
                    <a href="#" class="px-4 py-3 w-full rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] {{ request()->routeIs('rolesPerm.countries') || request()->routeIs('rolesPerm.cities') || request()->routeIs('rolesPerm.areas') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bx-map text-xl'></i>
                        <span class="font-semibold text-sm">Location</span>
                    </a>
                </div>
                <ul class="sub-menu arrow sub-menu-1 flex flex-col gap-3">
                    <li>
                        <a href="{{ route('rolesPerm.countries') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.countries') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Counties
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.cities') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.cities') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Cities
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rolesPerm.areas') }}" class="rounded flex items-center gap-3 hover:bg-[#FFEFE1] p-2 {{ request()->routeIs('rolesPerm.areas') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary' }}">
                            Areas
                        </a>
                    </li>
                </ul>
            </li>
        
  
           
                <li>
                    <a href="{{ route('rolesPerm.enquiries') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('rolesPerm.enquiries') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                        <i class='bx bxs-calculator text-xl'></i>
                        <span class="text-sm font-semibold">Enquiries</span>
                    </a>
                </li>
        
       
            <li>
                <a href="{{ route('rolesPerm.users') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('rolesPerm.users') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-user text-xl'></i>
                    <span class="text-sm font-semibold">Subscriber Users</span>
                </a>
            </li>
         
            
           

          

           
                
          

     
            <li>
                <a href="{{ route('agency.revise.plan') }}" class="px-4 py-3 rounded-lg flex items-center gap-3 hover:bg-[#FFEFE1] hover:text-secondary {{ request()->routeIs('agency.revise.plan') ? 'bg-[#FFEFE1] text-[#FF7800]' : 'text-primary hover:text-[#FF7800]' }}">
                    <i class='bx bxs-calculator text-xl'></i>
                    <span class="text-sm font-semibold">Revise Plan</span>
                </a>
            </li>
       
         
        </ul>
     </div>
 </div>
