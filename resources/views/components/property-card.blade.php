<style>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 1; 
  -webkit-box-orient: vertical;
  overflow: hidden;
}

}
</style>

@props([
  'property' => null,
  'section'  => 'browse',
])

@if (! $property)
  {{-- gracefully bail --}}
  <div class="p-4">No data</div>
@else
  <div class="hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)] rounded-2xl hover:cursor-pointer mix {{ $property->category->slug }}"
  style="height: 400px; display: flex; flex-direction: column;">
    <a href="{{ route('property.detail', $property->id) }}">
      <div class="relative">
        @if ($section === 'browse' || $section === 'featured' || $section === 'related')
          <div class="relative swiper-property-images h-auto xl:w-[260px] 2xl:w-full overflow-hidden">
            <div class="swiper-wrapper">
              @foreach ($property->images as $image)
                <div class="swiper-slide">
                  <img src="{{ asset($image->path) }}" alt="Property Image"
                    class="w-full h-[200px] image-object rounded-t-2xl">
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
              @if ($property->type === 'Rent')
                {{ __('translation.for rent') }}
              @elseif($property->type === 'Sell')
                {{ __('translation.for sale') }}
              @endif
            </div>
          </div>
        @else
          {{-- Fallback single image if section not matched --}}
          <img src="{{ asset($property->images->first()->path ?? 'images/no-image.jpg') }}" alt="Property Image"
            class="w-full h-[200px] object-cover rounded-t-2xl">
        @endif
      </div>

      <div class="p-4 rounded-b-2xl border">
        {{-- Category Tag --}}
        <div class="text-xs bg-successed text-success font-semibold w-[84px] h-[28px] flex justify-center items-center rounded">
          @switch($property->category->name)
            @case('Residential')
              {{ __('translation.residential') }}
              @break
            @case('Commercial')
              {{ __('translation.commercial') }}
              @break
            @case('Hotels')
              {{ __('translation.hotel') }}
              @break
            @default
              {{ __('translation.development') }}
          @endswitch
        </div>

        {{-- Price --}}
        <p class="text-2xl font-bold mt-[10px] text-primary">
          {{ number_format($property->price, 0) }}
          <span class="text-[18px] font-normal text-black">{{ $property->currency }}</span>
          <span style="    padding-top: 30px;
    font-size: 12px;"> @if ($property->type == 'Rent')
                    
                @elseif($property->type == 'Sell')
                   
                @endif</span>
        </p>

        {{-- Title --}}
        <p class="text-base text-primary font-semibold mt-3 line-clamp-2 overflow-hidden text-ellipsis">{{ ucwords($property->title) }}</p>

        {{-- Location --}}
        <p class="text-xs text-black font-normal mt-[9px]">
        
         {{ ucfirst($property->city->name) }},    
         {{ ucfirst($property->country->name) }}

        </p>

        {{-- Property Features --}}
        <div class="flex items-center gap-[18px] mt-4 text-secondary text-xs font-semibold">
          <div class="flex items-center gap-[6px]">
            <img src="{{ asset('svgs/bed.svg') }}" alt="Bed Icon">
            <p class="text-xs">{{ $property->bedrooms == 0 ? 'Studio' : $property->bedrooms }}</p>
          </div>
          <div class="flex items-center gap-[6px]">
            <img src="{{ asset('svgs/bath.svg') }}" alt="Bath Icon">
            <p class="text-xs">{{ $property->bathrooms }}</p>
          </div>
          <div class="flex items-center gap-[6px]">
            <img src="{{ asset('svgs/scale.svg') }}" alt="Area Icon">
            <p class="text-xs">{{ $property->area }} sqm</p>
          </div>
        </div>
      </div>
    </a>
  </div>
@endif
