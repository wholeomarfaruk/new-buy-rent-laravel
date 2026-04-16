@props(['blogs'])

<div class="mt-[30px] grid grid-cols-12 gap-5">
    @if ($blogs->count())
        {{-- First Item --}}
        @php $firstBlog = $blogs->first(); @endphp
        <div class="xl:col-span-6 col-span-12 h-full">
            <div class="md:h-[666px] hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] rounded-2xl rounded-b-2xl border hover:cursor-pointer">
              <a href="{{ route('media.detail', $firstBlog->id) }}">  <img src="{{ asset('uploads/media/' . $firstBlog->image) }}" alt="Media Image"
                    class="w-full  h-[202px] object-cover rounded-t-2xl" style="height:330px;">
                </a>  
                  
                <div class="sm:p-8 p-4 ">
                    <a href="{{ route('media.detail', $firstBlog->id) }}"> 
                    <p class="sm:text-[30px] text-[20px] font-semibold text-primary sm:leading-[36px] 2xl:w-[70%]  w-full" style="height: 72px;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;white-space:normal;">
                       
                        @php
                                $locale = app()->getLocale();
                                $short_title = match ($locale) {
                                    'ar' =>  $firstBlog->arabic_short_title,
                                    'so' =>  $firstBlog->somali_short_title,
                                    default => $firstBlog->short_title ?? '',
                                };
                                $limitedContent = Str::limit(strip_tags($short_title), 80);
                            @endphp
                            {{ $limitedContent }} 
                    </p>
                    <p class="sm:text-base text-sm leading-[24px] text-black font-normal mt-6 lg:w-[90%] 2xl:w-[80%] w-full">
                      
                    @php
                                $locale = app()->getLocale();
                                $description = match ($locale) {
                                    'ar' =>  $firstBlog->arabic_content,
                                    'so' =>  $firstBlog->somali_content,
                                    default => $firstBlog->content ?? '',
                                };
                                $contentWithoutImages = preg_replace('/<img[^>]+\>/i', '', $description);

                                // Strip HTML tags and limit to 150 characters
                                $limitedContent = Str::limit(strip_tags($contentWithoutImages), 100);
                            @endphp

                            {{ $limitedContent }}
                    </p>
                    <hr class="mt-6 sm:block hidden">
                    <div class="flex justify-between mt-6">
                        <div class="flex items-center gap-3">
                            <p class="text-xs text-secondary font-semibold">{{ $firstBlog->publisher_name ?? 'Admin' }}</p>
                            <hr class="w-[12px]">
                            <p class="text-xs text-secondary font-semibold">{{ $firstBlog->created_at->format('M d, Y') }}</p>
                        </div>
                        <a href="{{ route('media.detail', $firstBlog->id) }}" style="padding-top: 30px;">
                            <button class="sm:flex hover:bg-primaryHover hidden justify-center items-center w-[130px] sm:h-[45px] h-[40px] bg-primary rounded-lg">
                                <p class="text-white sm:text-base text-sm font-semibold">{{ __('translation.read more') }}</p>
                                <i class='bx bx-chevron-right text-white text-[25px] rtl:rotate-180'></i>
                            </button>
                        </a>
                    </div>
                </div>
                            </a>
            </div>
        </div>

        {{-- Remaining Items --}}
        <div class="xl:col-span-6 col-span-12">
            <div class="grid xl:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 grid-cols-1 gap-[30px]">
                @foreach ($blogs->skip(1)->take(3) as $blog)
                <a href="{{ route('media.detail', $blog->id) }}">
                    <div class="flex xl:flex-row flex-col xl:h-[202px] h-auto hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] rounded-2xl hover:cursor-pointer">
                        <div class="xl:max-w-[208px] w-full h-[202px] overflow-hidden">
                            <img src="{{ asset('uploads/media/' . $blog->image) }}" alt="Media Image"
                                class="w-full object-cover h-full xl:rounded-tl-2xl rtl:xl:rounded-tl-none rtl:xl:rounded-tr-2xl rtl:xl:rounded-br-2xl xl:rounded-bl-2xl rtl:xl:rounded-bl-none rounded-tl-2xl rounded-tr-2xl xl:rounded-tr-none rounded-l-none">
                        </div>
                        <div class="p-4 2xl:p-7 flex-1 xl:rounded-tr-2xl rtl:xl:rounded-tr-none rtl:xl:rounded-tl-2xl rtl:xl:rounded-bl-2xl xl:rounded-br-2xl rtl:xl:rounded-br-none rounded-bl-2xl xl:rounded-bl-none rounded-br-2xl border">
                            <p class="text-[20px] font-semibold text-primary leading-[26px]">
                            @php
                                $locale = app()->getLocale();
                                $short_title = match ($locale) {
                                    'ar' =>  $blog->arabic_short_title,
                                    'so' =>  $blog->somali_short_title,
                                    default => $blog->short_title ?? '',
                                };
                                $limitedContent = Str::limit(strip_tags($short_title), 80);
                            @endphp
                            {{ $limitedContent }} </p>
                            <p class="text-sm text-black font-normal leading-[24px] mt-4">
                            @php
                                $locale = app()->getLocale();
                                $description = match ($locale) {
                                    'ar' =>  $blog->arabic_content,
                                    'so' =>  $blog->somali_content,
                                    default => $blog->content ?? '',
                                };
                                $contentWithoutImages = preg_replace('/<img[^>]+\>/i', '', $description);

                                // Strip HTML tags and limit to 150 characters
                                $limitedContent = Str::limit(strip_tags($contentWithoutImages), 100);
                            @endphp

                            {{ $limitedContent }}
                            </p>
                            <div class="flex justify-between mt-4">
                                <div class="flex items-center gap-3">
                                    <p class="text-xs text-secondary font-semibold">{{ $blog->publisher_name ?? 'Admin' }}</p>
                                    <hr class="w-[12px]">
                                    <p class="text-xs text-secondary font-semibold">{{ $blog->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>    
                @endforeach
            </div>
        </div>
    @else
        <p class="col-span-12 text-center text-gray-500">{{ __('No media blogs found.') }}</p>
    @endif
</div>
