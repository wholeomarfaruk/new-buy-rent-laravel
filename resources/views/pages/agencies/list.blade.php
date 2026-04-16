@extends('layouts.app')

@section('title', $seo?->seo_title ?: 'Agencies')
@section('meta_description', $seo?->meta_description ?: 'Browse all agencies')

@section('content')
    @php
        $bgImage = asset('images/residential-banner.png'); // Default image

        if (isset($website)) {
            $imageValue = $website->where('key', 'agency-topbanner-img')->first()->value ?? '';
            $bgImage = $imageValue !== '' ? asset($imageValue) : asset('images/residential-banner.png');
    } @endphp
    <section class="relative lg:block hidden text-center text-white lg:h-[243px] h-auto bg-cover bg-center  bg-black bg-opacity-40"
        style="background-image: url('{{ $bgImage }}');height:500px;">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative z-10 flex flex-col items-center h-full">
            <div class="mt-[68px] lg:mb-0 mb-5 container" style="margin-top:220px !important;">
                <div class="bg-white text-black p-1 rounded-bl-lg rounded-tl-lg rounded-r-lg shadow-lg w-full">
                    <x-filters route='agencies'></x-filters>
                </div>
            </div>
        </div>
    </section>
    <section class="mt-12 container">
    <h1 class="text-2xl font-normal text-black">{{ $totalAgencies }} results found</h1>

    <div id="agency-container"
         class="grid sm:grid-cols-2 grid-cols-1 md:grid-cols-2 xl:grid-cols-2 gap-6 mt-12">
        <x-agency-card :agencies="$agencies"/>
    </div>

    {{-- ✅ show the button only when there are still results to fetch --}}
    @if ($totalAgencies > $agencies->count())
        <div class="container w-full mt-24 flex justify-center">
            <button
                id="loadMore"
                class="w-[185px] h-[55px] bg-primary hover:bg-primaryHover
                       text-white text-[18px] rounded-lg load-more-data">
                Load More
            </button>
        </div>
    @endif
</section>
    <section class="xl:mt-24 mt-16">
        <x-start-listing :website="$website"></x-start-listing>
    </section>
    <script>
        var ENDPOINT = "{{ route('agencies') }}";
        var page = 1;

        $(".load-more-data").click(function() {
            page++;
            infinteLoadMore(page);
        });

        function infinteLoadMore(page) {
            $.ajax({
                    url: ENDPOINT + "?page=" + page,
                    datatype: "html",
                    type: "get",
                })
                .done(function(response) {
                    if (response.html == '') {
                        $('.load-more-data').hide();
                        return;
                    }
                    $("#agency-container").append(response.html);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    console.log('Server error occured');
                });
        }
    </script>
@endsection
@push('scripts')

<script>
$(document).ready(()=>{
    $("#home_search_btn, .sombar-search-btn").click((e)=>{
            e.preventDefault();
            
            let search;
            if($(window).width() < 640){
                search = $(".mobile_search_input").val();
            } else {
                search = $("input[name='keyword']").val();
            }

            console.log(search);

            window.location.href = `{{ route('agencies') }}?keyword=${search}`;
    });
});

</script>
@endpush
