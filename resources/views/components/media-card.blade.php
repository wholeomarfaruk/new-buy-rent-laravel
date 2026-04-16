{{-- resources/views/components/media-card.blade.php --}}
@foreach ($media as $item)
    <a href="{{ route('media.detail', ['slug' => $item->slug ?: $item->id]) }}">
        <div class="flex xl:flex-row flex-col xl:h-[202px] h-auto hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] rounded-2xl hover:cursor-pointer">
            <div class="xl:max-w-[208px] w-full h-[202px] overflow-hidden">
                <img src="{{ asset('uploads/media/' . $item->image) }}" alt="{{ $item->short_title }}" class="w-full object-cover h-full xl:rounded-tl-2xl rtl:xl:rounded-tl-none rtl:xl:rounded-bl-none rtl:xl:rounded-tr-2xl rtl:xl:rounded-br-2xl xl:rounded-bl-2xl rounded-tl-2xl rounded-tr-2xl xl:rounded-tr-none rounded-l-none">
            </div>
            <div class="p-4 2xl:p-7 border w-full xl:w-[1000px] rounded-2xl">
                <p class="text-[20px] font-semibold text-primary leading-[26px]">
                    @php
                        $locale = app()->getLocale();
                        $short_title = match ($locale) {
                            'ar' =>  $item->arabic_short_title,
                            'so' =>  $item->somali_short_title,
                            default => $item->short_title ?? '',
                        };
                        $limitedContent = Str::limit(strip_tags($short_title), 50);
                    @endphp
                    {{ $limitedContent }}
                </p>
                <p class="text-sm text-black font-normal leading-[24px] mt-4">
                    @php
                        $content = match ($locale) {
                            'ar' =>  $item->arabic_content,
                            'so' =>  $item->somali_content,
                            default => $item->content ?? '',
                        };
                        $contentWithoutImages = preg_replace('/<img[^>]+\>/i', '', $content);
                        $limitedContent = Str::limit(strip_tags($contentWithoutImages), 80);
                    @endphp
                    {{ $limitedContent }}
                </p>
                <div class="flex justify-between mt-4">
                    <div class="flex items-center gap-3">
                        <p class="text-xs text-secondary font-semibold">{{ $item->publisher_name }}</p>
                        <hr class="w-[12px]">
                        <p class="text-xs text-secondary font-semibold">{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </a>
@endforeach
