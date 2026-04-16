@extends('layouts.app')
@section('content')
    @php
        $bgImage = asset('images/residential-banner.png'); // Default image
        $website = \App\Models\Website::all();
        if (isset($website)) {
            $imageValue = $website->where('key', 'about-topbanner-img')->first()->value ?? '';
            $bgImage = $imageValue !== '' ? asset($imageValue) : asset('images/residential-banner.png');
        }
    @endphp

    <section class="relative text-center text-white lg:h-[243px] h-auto bg-cover bg-center"
        style="background-image: url('{{ $bgImage }}');height:400px;">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="relative z-10 flex flex-col h-full">
            <div class="mt-[130px] lg:mb-0 mb-5 container flex items-start">
                <h1 class="md:text-[56px] text-[30px] font-bold">404 - Page Not Found</h1>
            </div>
        </div>
    </section>

    <section class="sm:mt-32 mt-20 container text-center">
        <h2 class="text-[28px] text-primary font-bold mb-4">Oops! The page you're looking for doesn't exist.</h2>
        <p class="text-base text-secondary mb-6">It might have been moved or deleted. Please check the URL or return to the homepage.</p>
        <a href="{{ url('/') }}" class="inline-block px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition-all">
            Go to Homepage
        </a>
    </section>
</br>
@endsection