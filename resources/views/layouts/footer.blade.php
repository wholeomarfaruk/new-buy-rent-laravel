<div class="mx-auto">
    <div class="w-full lg:h-[244px] h-auto bg-primary">
        <div class="grid grid-cols-12 container mx-auto">
            <div class="md:col-span-8 lg:col-span-9 xl:col-span-10 col-span-12 mt-12">
            <a href="{{ route('home') }}"><img src="{{ asset('svgs/footer-logo.svg') }}" alt="" class="w-[185px] h-[54px]"></a>
                <div class="flex flex-wrap gap-3 lg:gap-5 text-white mt-8">
                <p class="text-sm font-normal">{{ __('translation.locations:') }}</p>    
                <p class="text-sm font-bold">{{ __('translation.Somalia') }}</p>
                    <p class="text-sm font-bold">{{ __('translation.Kenya') }}</p>    
                    
                    
                    <!-- <p class="text-sm font-bold">{{ __('translation.England') }}</p> -->
                    <p class="text-sm font-bold">{{ __('translation.Egypt') }}</p>
                    <p class="text-sm font-bold">{{ __('translation.Turkey') }}</p>
                    <p class="text-sm font-bold">{{ __('UK') }}</p>
                    <p class="text-sm font-bold">{{ __('translation.USA') }}</p>
                </div>
            </div>
            <div class="md:col-span-4 lg:col-span-3 xl:col-span-2 col-span-12 md:mt-20 mt-10">
                <h1 class="text-white font-normal text-[18px]">{{ __('translation.follow us') }}</h1>
                <div class="mt-5 flex gap-4">
                    <div class="w-[32px] h-[32px] bg-white hover:bg-[#EAEAFF] cursor-pointer flex justify-center items-center rounded">
                        <a target="_blank"  href="https://web.facebook.com/SombuyandrentPropertyFinder"><i style="padding-top: 7px; font-size: 30px;" class='bx bxl-facebook text-[18px] text-primary'></i></a>
                    </div>
                    <!-- <div class="w-[32px] h-[32px] bg-white hover:bg-[#EAEAFF] cursor-pointer flex justify-center items-center rounded">
                       <a href="https://www.facebook.com/share/2VRMroiokU51zxey/?mibextid=WC7FNe"> <i style="padding-top: 7px; font-size: 20px;"  class='bx bxl-instagram-alt text-[18px] text-primary'></i></a>
                    </div> -->
                    <div class="w-[32px] h-[32px] bg-white hover:bg-[#EAEAFF] cursor-pointer flex justify-center items-center rounded">
                        <a target="_blank"  href="https://www.linkedin.com/company/sombuyandrent"> <i style="padding-top: 7px; font-size: 30px;"  class='bx bxl-linkedin text-[18px] text-primary'></i></a>
                    </div>
                    <div class="w-[32px] h-[32px] bg-white hover:bg-[#EAEAFF] cursor-pointer flex justify-center items-center rounded">
                         <a target="_blank"  href="https://x.com/sombuyrent?s=11"><i style="padding-top: 7px; font-size: 30px;" class="fa-brands fa-x-twitter text-[18px] text-primary"></i> 
                        
                         </a>
                    </div>
                    <div class="w-[32px] h-[32px] bg-white hover:bg-[#EAEAFF] cursor-pointer flex justify-center items-center rounded">
                        <a target="_blank"  href="https://youtube.com/@sombuyandrent?si=3BjsAcA_nf6fIEVc"><i style="padding-top: 7px; font-size: 30px;"  class='bx bxl-youtube text-[18px] text-primary' ></i></a>
                    </div>
                     <div class="w-[32px] h-[32px] bg-white hover:bg-[#EAEAFF] cursor-pointer flex justify-center items-center rounded">
                        <a target="_blank"  href="https://www.instagram.com/sombuyandrentpropertyfinder/"><i style="padding-top: 7px; font-size: 30px;"  class='bx bxl-instagram text-[18px] text-primary' ></i></a>
                    </div>
                    <div class="w-[32px] h-[32px] bg-white hover:bg-[#EAEAFF] cursor-pointer flex justify-center items-center rounded">
                        <a target="_blank"  href="https://www.tiktok.com/@sombuyandrent"><i style="padding-top: 7px; font-size: 30px;"  class='bx bxl-tiktok text-[18px] text-primary' ></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mx-auto opacity-20">
            <hr class="mt-[14px]">
        </div>
        <div class="flex flex-wrap gap-2 container mx-auto text-white mt-6">
            <p class="text-sm font-bold"><a href="{{ route('privacy') }}">{{ __('translation.privacy policy') }}</a></p>
            <p class="text-sm font-bold"> <a href="{{ route('terms') }}">{{ __('translation.terms & conditions') }}</a></p>
            <p class="text-sm font-normal lg:mb-0 mb-5">{{ __('© 2025 sombuyandrent all rights reserved. ') }}</p>
        </div>
    </div>
</div>