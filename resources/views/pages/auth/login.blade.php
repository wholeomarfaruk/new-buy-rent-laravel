@extends('layouts.app')
@section('content')
@php
$bgImage = asset('images/login-page.png'); // Default image
$website = \App\Models\Website::all();
if (isset($website)) {

    $imageValue = $website->where('key', 'login-loginbanner-img')->first()->value ?? '';
    $bgImage = $imageValue !== '' ? asset($imageValue) : asset('images/login-page.png');
} @endphp
<section class="relative text-center text-white h-[868px] bg-cover bg-center" style="background-image: url('{{ $bgImage }}');">
        <div class="relative z-10 flex flex-col justify-center items-center  h-full">
            <div class="container items-center justify-center">
                <h1 class="lg:text-[56px] sm:text-[40px] text-[36px] font-bold leading-10">{{ __('translation.login In to Your Sellers Hub') }}</h1>
                <p class="mt-5 sm:text-[24px] text-[20px]">{{ __('translation.unlock your business potential') }}</p>
                <div class="w-full sm:flex justify-center mt-10">
                    <form method="POST" action="{{route('login')}}">
                    @csrf
                        <div class="sm:w-[450px] w-full sm:h-[455px] h-auto bg-white rounded-2xl p-7">
                            @error('invalid')
                            <div class="text-red-500 text-left mb-2">{{ $message }}</div>
                            @enderror
                            @if (session('invalid'))
                                <div class="text-red-500 text-left mb-2">{{ session('invalid') }}</div>
                            @endif
                            @if ($errors->has('invalid'))
                            <div class="text-red-500 text-left mb-2">{{ $errors->first('invalid') }}</div>
                            @endif
                            <div class="w-full p-4 bg-white rounded-2xl border h-[99px]">
                                <label for="email" class="text-sm text-left flex font-semibold text-black">{{ __('translation.email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('translation.enter your email') }}" class="w-full mt-2 text-black font-normal  focus:outline-none focus:border-transparent placeholder-gray-400" required autofocus autocomplete="username">
                            </div>
                            @error('email')
                            <div class="text-red-500 text-left mt-2">{{ $message }}</div>
                            @enderror
                            <div class="w-full p-4 mt-5 bg-white rounded-2xl border h-[99px]">
    <label for="password" class="text-sm text-left flex font-semibold text-black">
        {{ __('translation.password') }}
    </label>

    <div class="relative mt-2">
        <input
            id="password"
            type="password"
            name="password"
            placeholder="{{ __('translation.enter your password') }}"
            class="w-full pr-12 text-black font-normal focus:outline-none focus:border-transparent placeholder-gray-400"
            required
            autocomplete="current-password"
        >

        <!-- Toggle Icon -->
        <span id="togglePassword" class="absolute top-1/2 transform -translate-y-1/2 cursor-pointer text-gray-500" style="right: 10px;">
            <!-- Eye icon -->
            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943
                      9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>

            <!-- Eye-off icon -->
            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.944
                      -9.544-7a9.968 9.968 0 012.25-3.592m1.682-1.682A9.965 9.965 0 0112 5
                      c4.478 0 8.27 2.944 9.544 7a9.973 9.973 0 01-4.423 5.568M15 12a3
                      3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3l18 18" />
            </svg>
        </span>
    </div>
</div>

@error('password')
<div class="text-red-500 text-left mt-2">{{ $message }}</div>
@enderror

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    togglePassword.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';

        // Toggle icons
        eyeOpen.classList.toggle('hidden', !isPassword);
        eyeClosed.classList.toggle('hidden', isPassword);
    });
</script>
                            



@if (session('status'))
<script>
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: "success",
        title: "{{ session('status') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
@endif


    

    @error('invalid')
    <div class="text-red-500 text-left mb-2">{{ $message }}</div>
    @enderror
    @if (session('invalid'))
        <div class="text-red-500 text-left mb-2">{{ session('invalid') }}</div>
    @endif
    @if ($errors->has('invalid'))
        <div class="text-red-500 text-left mb-2">{{ $errors->first('invalid') }}</div>
    @endif




                            <div class="mt-5 flex flex-wrap justify-between items-center">
                                <div class="flex sm:gap-3 gap-2 items-center">
                                    <input type="checkbox" id="custom-checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <p class="text-black sm:text-base text-xs">{{ __('translation.remember me') }}</p>
                                </div>
                                <div>
                                    <a href="{{ route('password.request') }}">
                                        <p class="text-primary sm:text-base text-xs font-semibold">{{ __('translation.forgot password') }} <span class="flip">?</span></p>
                                    </a>
                                </div>
                            </div>
                            <div  class="mt-10">
                                <button type="submit" class="w-full h-[50px] px-full bg-primary hover:bg-primaryHover  rounded-lg text-white text-base font-semibold">{{ __('translation.login') }}</button>
                            </div>
                            <div class="mt-5">
                                <p class="text-sm font-normal text-black">{{ __('translation.do not have an account') }} <span class="flip">?</span>
                                    <a href="{{ route('register') }}" class="text-primary font-bold text-sm">{{ __('translation.request a new account') }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</section>
@endsection
