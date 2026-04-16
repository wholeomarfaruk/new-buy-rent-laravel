@extends('layouts.app')
@section('title', $property->seo_title ?: $property->title)
@section('meta_description', $property->meta_description ?: $property->short_description)

@section('og_type', 'article')
@section('og_title', $property->title)
@section('og_description', $property->short_description ?: strip_tags($property->description))
@php
    $propertyImage = count($property->images) > 0 ? $property->images[0]->path : 'social-share.png';
    if (!str_starts_with($propertyImage, 'http')) {
        $propertyImage = str_starts_with($propertyImage, '/') ? url($propertyImage) : asset($propertyImage);
    }
@endphp
@section('og_image', $propertyImage)
@section('og_image_alt', $property->title)

@section('content')
<!-- Fancybox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
<?php //echo "<pre>";print_r($property->toArray());echo "</pre>";exit;?>
<!-- Fancybox JS -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

    <section class="container">
        <hr class="">
    </section>
    <section class="mt-8 container">
        <div class="flex gap-[6px] items-center">
            <a href="{{ route('properties') }}"
                class="text-xs font-semibold text-primary">{{ __('translation.properties') }}</a>
            <p class=" font-medium text-xs text-black">/</p>
            <p class="text-black font-medium text-xs">{{ __('translation.property detail') }}</p>
        </div>
    </section>
    <style>
    .main-image-wrapper {
        width: 100%;
        overflow: hidden;
        border-radius: 1rem; /* rounded-xl */
    }

   .main-image {
    width: 100%;
    height: 700px;
    object-fit: cover;
    border-radius: 1rem;
    display: block;
    cursor: pointer;
}

    /* Optional: Make smaller on very small screens (mobile responsiveness) */
    @media (max-width: 480px) {
        .main-image-wrapper {
            height: 220px;
        }
         .main-image {
        height: 100%;
        object-fit: contain;
    }
    }
</style>

    <section class="mt-8 container">
    <!-- Main Image with fixed max height and responsive scaling -->
   <section class="mt-8 container" style="padding: 0px;">
    <!-- Main Image (Fixed 320px height, responsive, clean) -->
    @if(count($property->images))
        <div class="main-image-wrapper">
            <a data-fancybox="gallery" href="{{ asset($property->images[0]->path) }}">
                <img
                    src="{{ asset($property->images[0]->path) }}"
                    alt="Main Image"
                    class="main-image"
                />
            </a>
        </div>
    @endif
</section>



    <!-- Thumbnails with fixed height (150px) and responsive width -->
   <!-- Thumbnails Section -->
<div class="thumbnail-section">
    @foreach ($property->images as $image)
        <a data-fancybox="gallery" href="{{ asset($image->path) }}">
            <div class="thumbnail-wrapper">
                <img
                    src="{{ asset($image->path) }}"
                    alt="Thumbnail"
                    class="thumbnail-image"
                />
            </div>
        </a>
    @endforeach
</div>

</section>
<style>
    .thumbnail-section {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding: 1rem 0;
    }

    .thumbnail-wrapper {
        flex: 0 0 auto;
        width: 150px;
        height: 150px;
        border-radius: 0.5rem; /* rounded */
        border: 1px solid #d1d5db; /* light gray border */
        overflow: hidden;
        transition: border-color 0.3s ease;
    }

    .thumbnail-wrapper:hover {
        border-color: #6366f1; /* hover border (indigo-500 or primary) */
    }

    .thumbnail-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 0.5rem;
        cursor: pointer;
    }

    /* Optional: hide scrollbar in webkit */
    .thumbnail-section::-webkit-scrollbar {
        height: 6px;
    }

    .thumbnail-section::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }
</style>





    <section class="mt-11 container">
        <div class="flex gap-[10px]">
            <span class="bg-[#EAEAFF] cursor-auto rounded-lg text-primary font-semibold px-3 py-1">
                @if ($property->type == 'Rent')
                    {{ __('translation.for rent') }}
                @elseif($property->type == 'Sell')
                    {{ __('translation.for sale') }}
                @endif
            </span>
             @php
    $subCategory = \App\Models\SubCategory::find($property->sub_category_id);
@endphp
            <span
                class="bg-[#FFE5F9] cursor-auto rounded-lg text-[#811269] font-semibold px-2 py-1">{{ $property->category->name }} </span>

                <span class="bg-[#FFE5F9] cursor-auto rounded-lg text-[#811269] font-semibold px-2 py-1">  @if($subCategory)
         {{ $subCategory->name }}
    @endif</span>


        </div>
    </section>
    <section class="container mt-5">
        <div class="grid grid-cols-12">
            <div class="xl:col-span-8 col-span-12">
                <div>
                    <h1 class="text-black font-bold text-[32px] ">{{ ucwords($property->title) }}</h1>
                    <p class="text-black font-normal mt-1 text-[20px]">{{ $property->property_location }},
                        </p>
                    <p class="text-base font-medium mt-1 text-primary">
                        {{ ucwords($property->property_area->name) }},
{{ ucwords($property->city->name) }},
{{ ucwords($property->country->name) }}


                    </p>
                </div>
                <div class="mt-7 p-4 bg-white rounded-xl border">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
        <div class="flex flex-col items-center">
            <img src="{{ asset('svgs/bed.svg') }}" alt="Bed" class="w-[22px] h-[19px]">
            <p class="text-secondary mt-2 font-medium text-[16px]">
                {{ $property->bedrooms == 0 ? 'Studio' : $property->bedrooms . ' Bedrooms' }}
            </p>
        </div>
        <div class="flex flex-col items-center">
            <img src="{{ asset('svgs/bath.svg') }}" alt="Bath" class="w-[22px] h-[19px]">
            <p class="text-secondary mt-2 font-medium text-[16px]">
                {{ $property->bathrooms }} Bathrooms
            </p>
        </div>
        <div class="flex flex-col items-center">
            <img src="{{ asset('svgs/scale.svg') }}" alt="Area" class="w-[22px] h-[19px]">
            <p class="text-secondary mt-2 font-medium text-[16px]">
                {{ $property->area }} sqm
            </p>
        </div>
    </div>
</div>

                <div class="mt-7 p-4 bg-white rounded-xl border">
    <h3 class="text-lg font-semibold text-black mb-4">{{ __('translation.amenities') }}</h3>
    <div class="flex flex-wrap gap-4">
        @foreach ($property->amenities as $amenity)
            <div class="custom-width-class flex items-center gap-2 bg-gray-50 px-3 py-2 rounded shadow-sm hover:shadow-md transition">
                <i class="{{ $amenity?->icon }} text-secondary text-lg"></i>
                <p class="text-secondary text-sm font-medium">{{ $amenity->name }}</p>
            </div>
        @endforeach
    </div>
</div>
<style>
    .custom-width-class {
        width: 100%;
    }

    @media (min-width: 640px) {
        .custom-width-class {
            width: 48%;
        }
    }

    @media (min-width: 1024px) {
        .custom-width-class {
            width: 18%;
        }
    }
</style>

            </div>

            <div class="xl:col-span-4 col-span-12">
                <div>
                    <p class="font-semibold text-[40px] xl:justify-end justify-start flex xl:mt-0 mt-5">
                        {{ number_format($property->price, 0) }} <span
                            class="text-[32px] mt-3 ml-1 font-normal">{{ $property->currency }}</span> <span style="    padding-top: 30px;
    font-size: 16px;"> @if ($property->type == 'Rent')

                @elseif($property->type == 'Sell')

                @endif</span></p>
                </div>
            </div>
        </div>



        <div class="grid grid-cols-12 xl:gap-10">
            <div class="xl:col-span-8 col-span-12">
                <div class="mt-10">
                    <h1 class="font-semibold text-2xl">{{ __('translation.description') }}</h1>
                    <div class="mt-8">
                        {!! $property->description !!}
                    </div>
                      <div class="mt-24">
                      <h1 class="text-black font-bold text-[32px]">{{ __('translation.location') }}</h1>
          <div class="w-full  mx-auto">

<div class="map-embed">
  {!! $property->pinned_map !!}
</div>

<style type="text/css">
    .map-embed{
  position: relative;
  width: 100%;
  height: 600px;        /* fixed height */
  max-width: 100%;
  overflow: hidden;
}

.map-embed iframe{
  position: absolute;
  inset: 0;
  width: 100% !important;   /* override any width/height from the embed */
  height: 100% !important;
  border: 0;
  display: block;
}


</style>

            </div>
        </div>
                </div>
            </div>
            <div class="xl:col-span-4 col-span-12">
                <div class="xl:float-right">
                    <div class="xl:mt-[-71px] mt-10 bg-[#F8F9FA] sm:w-[408px] h-[350px] rounded-2xl">
                        <div class="px-[32px] py-[20px]">
                            @php
                                $contact = $property->agent ?: $property->agency;
                            @endphp

                            <h1 class="text-black font-semibold text-2xl">{{ __('translation.get in touch') }}</h1>
                             <div class="mb-4">
                                <button
                                    id="copy-link-btn"
                                    onclick="copyPropertyLink()"
        class="mt-2 sm:w-[344px] hover:bg-primaryHover w-full h-[50px] flex bg-primary rounded-lg text-white gap-4 items-center justify-center">
                                    <i class="bx bx-link text-[22px]"></i>
                                    <p class="text-base font-semibold text-white" id="copy-link-text">{{ __('translation.copy link') }}</p>
                                </button>
                            </div>
                            <script>
                            function copyPropertyLink() {
                                var url = window.location.href;
                                navigator.clipboard.writeText(url).then(function() {
                                    var btn = document.getElementById('copy-link-btn');
                                    var txt = document.getElementById('copy-link-text');
                                    var icon = btn.querySelector('i');
                                    txt.textContent = 'Copied!';
                                    icon.classList.remove('bx-link');
                                    icon.classList.add('bx-check');
                                    setTimeout(function() {
                                        txt.textContent = '{{ __('translation.copy link') }}';
                                        icon.classList.remove('bx-check');
                                        icon.classList.add('bx-link');
                                    }, 2000);
                                });
                            }
                            </script>
                            <a href="tel:+{{ optional($contact)->phone_number }}">
    <button
        class="mt-2 sm:w-[344px] hover:bg-primaryHover w-full h-[50px] flex bg-primary rounded-lg text-white gap-4 items-center justify-center">
        <i class="bx bxs-phone text-[22px]"></i>
        <p class="text-base font-semibold text-white">{{ optional($contact)->phone_number ? optional($contact)->phone_number : '' }}</p>
    </button>
</a>
@php
    $rawWhatsapp = optional($contact)->whatsapp_number;
    $rawPhone    = optional($contact)->phone_number;

    // Clean and format the number
    $number = $rawWhatsapp ?: $rawPhone;
    $number = preg_replace('/[^0-9+]/', '', $number); // Keep only digits and +

    // Ensure country code is present
    if (!str_starts_with($number, '+')) {
        $number =  ltrim($number, '0'); // Remove leading zeros and add +
    }

    $message = rawurlencode(
        "Hello, I'm interested in getting more information about {$property->title} from sombuyandrent.com or any similar projects that might be available. Property link: " . url()->current() . " Any changes made to this message will result in the enquiry not being sent to the agent."
    );
@endphp


<a href="https://wa.me/{{ ltrim($number, '+') }}?text={{ $message }}"
   target="_blank"
   rel="noopener noreferrer"
   class="wa-btn"
   data-property="{{ $property->id }}"
   data-agent="{{ $property->agent ? optional($contact)->id : '' }}"
   data-agency="{{ $property->agency ? optional($contact)->id : '' }}">

    <button
        class="mt-4 sm:w-[344px] hover:bg-primaryHover w-full h-[50px] flex bg-primary rounded-lg text-white gap-4 items-center justify-center">
        <i class="bx bxl-whatsapp text-[22px]"></i>

        <p class="text-base font-semibold text-white">
            {{ $rawWhatsapp ? '+' . ltrim($rawWhatsapp, '+') : $rawPhone }}
        </p>
    </button>
</a>



                            <a
    href="mailto:{{ optional($contact)->email }}"
    class="mt-4 mb-3 sm:w-[344px] hover:bg-primaryHover w-full h-[50px] flex bg-primary rounded-lg text-white gap-2 items-center text-center justify-center"
>
    <i class="bx bx-envelope sm:text-[22px] text-[20px]"></i>
    <p class="sm:text-base text-sm font-semibold text-white">{{ optional($contact)->email ?? '' }}</p>
</a>

                        </div>
                    </div>
                    <div
                        class="mt-[30px] mb-4 sm:w-[409px] h-[120px] border rounded-2xl px-[20px] hover:shadow-[0px_2px_8px_0px_rgba(99,99,99,0.2)]">
                        <div class="flex justify-between mt-4 items-center">
                           @php
                                $agency = optional($property->agent)->agency ?: $property->agency;
                            @endphp
                           <div>
    <h1 class="text-[20px] font-semibold text-primary w-[95%] leading-none">
        {{ ucwords(optional($agency)->agency_name ?? '') }}
    </h1>
    <p class="mt-3 text-xs font-normal">
        {{ ucwords(optional($agency)->city ?? '') }},
        {{ ucwords(optional($agency)->country ?? '') }}
    </p>
</div>

                            <div>
                                <img src="{{ asset('uploads/agencies/logos/' . (optional($agency)->image ?? '')) }}"
                                    alt="Agency Image" class="rounded-2xl w-[100px] h-[85px]">
                            </div>
                        </div>
                    </div>
                    <x-submit-form route="agencydetail" contact="{{ optional($contact)->phone_number ? '+' . optional($contact)->phone_number : '' }}"
                        whatsapp="{{ optional($contact)->whatsapp_number ? '+' . optional($contact)->whatsapp_number : optional($contact)->phone_number }}" enquiry_sent_route="{{ route('enquiry.store') }}"
                        agency_id="{{ optional($agency)->id ?? '' }}"
                        property_agent_id="{{ optional($contact)->id ?? '' }}"
                        agent_name="{{ optional($contact)->name ?? '' }}"
                        property_id="{{ $property->id }}">

                        >
                    </x-submit-form>
                </div>


            </div>
        </div>
    </section>
    <section class="container mx-auto mt-10">
        <h1 class="sm:text-[32px] text-2xl font-bold text-black">{{ __('translation.similar properties In area') }}</h1>
        <div class="relative mt-8">
            <div class="swiper-featured-properties overflow-hidden p-1">
                <div class="swiper-wrapper">
                     @forelse ($relatedProperties as $related)
                      <div class="swiper-slide">
                        <x-property-card :property="$related" section="related" />
                      </div>
                    @empty
                      <p class="p-4 text-center w-full">No related properties found.</p>
                    @endforelse
                </div>
                <div class="swiper-navigation-sm">
                    <div class="swiper-button-next featured-section-next right-to-left-next"></div>
                    <div class="swiper-button-prev featured-section-prev right-to-left-prev"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="xl:mt-28 mt-16">
        <x-start-listing></x-start-listing>
    </section>

    <script>
    document.querySelectorAll('.wa-btn').forEach(b=>{
        b.onclick=()=>fetch('/track-wa',{
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body:JSON.stringify({
                property_id:b.dataset.property,
                agent_id:b.dataset.agent,
                agency_id:b.dataset.agency
            })
        });
    });
    </script>
@endsection
