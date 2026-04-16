
<div
    class="mix {{ $property->category->slug = Str::slug($property->category->name, '_') }} xl:col-span-12 sm:col-span-6 col-span-12 hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] hover:cursor-pointer rounded-2xl">
    <div class="flex xl:flex-row flex-col">
        <div class="relative swiper-property-images h-[360px]  2xl:w-full overflow-hidden" style="width:100% !important;">
            <div class="swiper-wrapper">
                @foreach ($property?->images as $image)
                    <div class="swiper-slide">
                        <a href="{{ route('property.detail', ['property' => $property->id]) }}">
                        <img src="{{ asset($image?->path) }}" alt="Property Image"
                            class="h-[360px] w-full object-contain rounded-tl-2xl rtl:xl:rounded-tl-none rtl:xl:rounded-tr-2xl rtl:xl:rounded-bl-none rtl:xl:rounded-br-2xl xl:rounded-bl-2xl xl:rounded-tr-none rounded-bl-none rounded-tr-2xl">
                        </a>
                    </div>
                @endforeach
            </div>
            <!-- Add Navigation -->
            <div class="swiper-button-next browse-property-next"></div>
            <div class="swiper-button-prev browse-property-prev"></div>
            <!-- Add Pagination -->
            <div class="swiper-pagination swiper-pagination-browse"></div>
            <div class="absolute top-4 right-4 bg-secondary text-white w-[81px] h-[36px] flex justify-center items-center rounded-lg text-sm"
                style="z-index: 1">
                @if ($property?->type == 'Rent')
                    {{ __('translation.for rent') }}
                @elseif($property?->type == 'Sell')
                    {{ __('translation.for sale') }}
                @endif
            </div>
        </div>
        <a href="{{ route('property.detail', ['property' => $property->id]) }}">
        <div
            class="p-8 flex flex-col justify-between border xl:rounded-tr-2xl rtl:xl:rounded-tr-none xl:rounded-br-2xl rtl:xl:rounded-br-none rtl:xl:rounded-tl-2xl rtl:rounded-bl-2xl xl:rounded-bl-none rounded-bl-2xl rounded-br-2xl h-[360px]" style="width: 100%;">
            <div class="flex justify-between">
                <p class="px-3 py-1 bg-[#FFE7F1] text-[#B5185A] text-sm font-semibold rounded">
                    {{ $property?->category->name }}
                    @php
    $subCategory = \App\Models\SubCategory::find($property->sub_category_id);
@endphp
@if($subCategory)
        / {{ $subCategory->name }}
    @endif
                </p>
                <p class="text-black text-base font-normal">{{ $property->created_at->diffForHumans() }}</p>
            </div>
            <p class="text-2xl font-bold mt-[10px] text-primary">{{ number_format($property->price, 0) }} <span
                    class="text-xl font-semibold text-black">{{ $property?->currency }}</span>
                    <span style="    padding-top: 30px;
    font-size: 12px;"> @if ($property->type == 'Rent')
                    
                @elseif($property->type == 'Sell')
                   
                @endif</span>
                </p>
            <p class="text-base text-primary font-bold mt-3"> {{ ucwords($property?->title) }}</p>
            <p class="text-xs text-black font-normal mt-[9px]">{{ ucwords($property->property_area->name) }},
{{ ucwords($property->city->name) }},
{{ ucwords($property->country->name) }}
</p>
            <div class="flex items-center gap-[18px] mt-4 text-secondary text-xs font-semibold">
                <div class="flex items-center gap-[6px]">
                    <img src="{{ asset('svgs/bed.svg') }}" alt="Property Image" class="">
                    <p class="text-xs">{{ $property->bedrooms == 0 ? 'Studio' : $property->bedrooms }}</p>
                </div>
                <div class="flex items-center gap-[6px]">
                    <img src="{{ asset('svgs/bath.svg') }}" alt="Property Image" class="">
                    <p class="text-xs">{{ $property->bathrooms }}</p>
                </div>
                <div class="flex items-center gap-[6px]">
                    <img src="{{ asset('svgs/scale.svg') }}" alt="Property Image" class="">
                    <p class="text-xs">{{ $property->area }} sqm</p>
                </div>


            </div>
           <div class="flex justify-between items-end mt-auto">
        <div style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-start; position: relative;">
  
  <a href="tel:447506460919" style="display: flex; justify-content: center; align-items: center; width: 54px; height: 55px; border: 1px solid #4F46E5; border-radius: 8px; transition: background 0.3s;">
    <i class="bx bxs-phone" style="color: #4F46E5; font-size: 22px;"></i>
  </a>
  <a href="https://wa.me/447506460919" style="display: flex; justify-content: center; align-items: center; width: 54px; height: 55px; border: 1px solid #4F46E5; border-radius: 8px; transition: background 0.3s;">
    <i class="bx bxl-whatsapp" style="color: #4F46E5; font-size: 22px;"></i>
  </a>
  <a href="{{ route('property.detail', ['property' => $property->id]) }}" style="display: flex; justify-content: center; align-items: center; background: #4F46E5; color: #fff; font-weight: 600; border-radius: 8px; padding: 0 16px; height: 55px; text-decoration: none;">
    View Details
  </a>
</div>

        <img src="{{ asset('uploads/agencies/logos/' . $property->agency?->image) }}" class="w-[90px] h-[90px] rounded-lg" alt="Agency Image">
    </div>
            </div>
        </div>
    </a>
    </div>
 


