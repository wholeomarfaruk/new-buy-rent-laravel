@extends('layouts.app')

@section('title', $seo->seo_title ?? 'Media Center')
@section('meta_description', $seo->meta_description ?? 'Latest news and updates')

@section('content')
@php
    $bgImage = asset('images/residential-banner.png'); // Default image
    $website = \App\Models\Website::all();
    if (isset($website)) {
        $imageValue = $website->where('key', 'media-topbanner-img')->first()->value ?? '';
        $bgImage = $imageValue !== '' ? asset($imageValue) : asset('images/residential-banner.png');
    }
@endphp

<section class="relative text-center text-white lg:h-[243px] h-auto bg-cover bg-center"
        style="background-image: url('{{ $bgImage }}');height:500px;">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="absolute inset-0 flex flex-col items-start justify-end">
            <div class="mt-[130px] lg:mb-0 mb-5  flex items-start px-5">

                 <div class="mt-[130px] lg:mb-0 mb-5 container flex items-start">
            <h1 class="md:text-[56px] text-[30px] font-bold">
                 {{ __('translation.media center') }}
            </h1>
        </div>   
                </div>

            </div>
        </div>
    </section>


<section class="container mt-[72px]" style="margin-bottom: 50px;">
    <h1 class="text-[32px] font-bold text-black">{{ __('translation.recent posts') }}</h1>
    
    <div class="grid xl:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 grid-cols-1 gap-[47px] mt-8" id="media-container">
        @include('components.media-card', ['media' => $media])
    </div>

    @if ($media->hasMorePages())
        <div class="container w-full mt-12 flex justify-center">
            <button id="loadMore"
                class="w-[185px] h-[55px] bg-primary hover:bg-primaryHover text-white text-[18px] rounded-lg load-more-data">
                Load More
            </button>
        </div>
    @endif
</section>


@endsection

@push('scripts')
<script>
    var page = 1;
    var ENDPOINT = "{{ route('media-blogs.index') }}"; // route to frontendIndex

    $(".load-more-data").click(function () {
        page++;
        loadMoreMedia(page);
    });

function loadMoreMedia(page) {
    $.ajax({
        url: ENDPOINT + "?page=" + page,
        type: "GET",
        success: function (response) {
            if (response.html.trim() === '') {
                $("#loadMore").hide();
                return;
            }
            $("#media-container").append(response.html);

            if (!response.hasMorePages) {
                $("#loadMore").hide();
            }
        },
        error: function () {
            console.log("Server error");
        }
    });
}

</script>
@endpush
