<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Find commercial and residential properties to rent or buy: apartments, hotels, offices & more. List your property or browse vetted listings globally.')">
    <meta name="google-site-verification" content="l_VP0BG0cjdVZyFiiqVvqxh4NdrYfV_1MxhcdAEAPc4" />

    <!-- Open Graph Meta Tags for Social Media Sharing -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', 'Find commercial and residential properties to rent or buy: apartments, hotels, offices & more. List your property or browse vetted listings globally.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    @php
        $ogImage = trim(view()->yieldContent('og_image')) ?: asset('social-share.png');
        if (!str_starts_with($ogImage, 'http')) {
            $ogImage = url($ogImage);
        }
    @endphp
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_image_alt', config('app.name'))">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', config('app.name'))">
    <meta name="twitter:description" content="@yield('og_description', 'Find commercial and residential properties to rent or buy: apartments, hotels, offices & more. List your property or browse vetted listings globally.')">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @if(request()->is('properties*'))
    <link rel="canonical" href="{{ url('/properties') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}">
    @endif

    <!-- Favicons for all platforms -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon_io/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon_io/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon_io/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('png_logo.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('png_logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('png_logo.png') }}">
    <link rel="manifest" href="{{ asset('favicon_io/site.webmanifest') }}">
    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3G2Z7GSQZZ"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-3G2Z7GSQZZ');
    </script>

    @vite('resources/css/app.css')


    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>

    <!-- fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

    <!-- Swiper CDN - CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Dropzone CDN - CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/min/dropzone.min.css" rel="stylesheet" />

    {{-- Sweetalert2 --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.17.2/dist/sweetalert2.min.css" rel="stylesheet">

    {{-- Alpine cdn --}}
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>

    <!-- jquery link -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    {{-- Sweetalert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.17.2/dist/sweetalert2.all.min.js"></script>

    <!-- Swiper CDN - JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Dropzone CDN - JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.1/min/dropzone.min.js"></script>

    <!-- Mixitup 3 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mixitup/3.3.1/mixitup.min.js"></script>



    {{-- custom css --}}
    @vite('resources/css/custom.css')
    <link rel="stylesheet" href="{{ asset('css/pagination-spacing.css') }}">
    @stack('styles')
    @stack('head')

</head>

<body>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
    </script>
    @session('success')
        <script>
            Toast.fire({
                icon: "success",
                title: "{{ session('success') }}"
            });
        </script>
    @endsession
    @session('error')
        <script>
            Toast.fire({
                icon: "error",
                title: "{{ session('error') }}"
            });
        </script>
    @endsession
    @session('warning')
        <script>
            Toast.fire({
                icon: "warning",
                title: "{{ session('warning') }}"
            });
        </script>
    @endsession
    @session('info')
        <script>
            Toast.fire({
                icon: "info",
                title: "{{ session('info') }}"
            });
        </script>
    @endsession
    @include('layouts.header')

    <main>
        @yield('content')
    </main>
    @include('layouts.footer')
    @vite('resources/js/swiper.js')
    {{-- @vite('resources/js/custom.js') --}}
    <script src="{{ asset('assets/js/custom.js') }}"></script>



<script>
function updateProperties() {
    let width = $(window).width();
    let $container = $("#properties-container");
    let $properties = $container.children("div"); // all property cards
    let limit = 0;

    if (width > 1535) {
        limit = 5;
    } else if (width >= 1024 && width <= 1535) {
        limit = 4;
    } else if (width >= 768 && width < 1024) {
        limit = 3;
    } else if (width >= 640 && width < 768) {
        limit = 2;
    } else if (width >= 300 && width < 640) {
        limit = 4;
    } else {
        limit = $properties.length; // fallback: show all
    }

    // Show all, then remove extra
    $properties.show();
    if ($properties.length > limit) {
        $properties.slice(limit).remove();
    }
}

// Run on page load and resize
$(document).ready(updateProperties);
$(window).on("resize", function() {
    // reload the page properties again (only if you fetch dynamically)
    // or just call function if static
    updateProperties();
});
</script>


    @stack('scripts')
</body>

</html>
