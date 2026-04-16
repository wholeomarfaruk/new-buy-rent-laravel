@extends('admin.layouts.app')
@section('title', 'Admin - Create User')
@section('admin.content')

<div class="flex  items-center">
    <a href="{{ url('/admin/userslist') }}">
        <i class='bx bx-arrow-back text-[30px]'></i>
    </a>
    <h1 style="padding-left:10px;" class="text-[24px] font-bold text-black">Create New Admin User</h1>
    @if ($errors->any())
    <div 
        id="error-alert" 
        class="relative bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 shadow-md mt-4"
    >
        <div class="flex justify-between items-start">
            <div class="flex items-start space-x-3">
                <svg class="w-4 h-4 mt-1 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.681-1.36 3.446 0l6.518 11.59c.75 1.333-.213 2.99-1.723 2.99H3.462c-1.51 0-2.473-1.657-1.723-2.99l6.518-11.59zM11 14a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm-.25-6.75a.75.75 0 0 0-1.5 0v3.5a.75.75 0 0 0 1.5 0v-3.5z" clip-rule="evenodd" />
                </svg>
                <div>
                    <h3 class="text-base font-semibold mb-1 ml-2">Error:</h3>
                    <ul class="list-disc list-inside text-sm space-y-1 ml-2 mt-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button 
                onclick="document.getElementById('error-alert').style.display='none'" 
                class="text-red-500 hover:text-red-700"
            >
                <svg class="w-5 h-5 mt-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 
                    1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 
                    11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 
                    10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
        </div>
    </div>
@endif



</div>

<section class="mt-12">
    <form action="{{  url('/admin/users/store') }}" method="POST" class="bg-white p-8 rounded-xl shadow-sm max-w-4xl mx-auto">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Enter user name" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary"
                       placeholder="Enter email address" required>
            </div>

    

            <div>
                <label class="block text-sm font-semibold text-black mb-2" for="type">User Type</label>
                 @php
                    use Spatie\Permission\Models\Role;
                    $roles = Role::whereNotIn('id', [1,2, 3])->get();;
                @endphp
                <select name="role" id="role"
                        class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary" required>
                    <option disabled selected>Select role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>

            </div>

            <div>
    <label class="block text-sm font-semibold text-black mb-2" for="password">Password</label>
    <div class="relative">
        <input type="password" name="password" id="password"
               class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary pr-12"
               placeholder="Enter password" required>
        <span id="togglePassword" class="absolute top-1/2 right-3 transform -translate-y-1/2 cursor-pointer text-gray-500"   style="top: 15px;right: 15px;">
            <!-- Eye open -->
            <svg id="eyeOpen1" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 
                         0 8.268 2.943 9.542 7-1.274 4.057-5.065 
                         7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <!-- Eye closed -->
            <svg id="eyeClosed1" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 
                         0-8.27-2.944-9.544-7a9.968 9.968 0 
                         012.25-3.592m1.682-1.682A9.965 9.965 
                         0 0112 5c4.478 0 8.27 2.944 
                         9.544 7a9.973 9.973 0 01-4.423 
                         5.568M15 12a3 3 0 11-6 0 3 
                         3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3l18 18"/>
            </svg>
        </span>
    </div>
</div>

<div>
    <label class="block text-sm font-semibold text-black mb-2" for="password_confirmation">Confirm Password</label>
    <div class="relative">
        <input type="password" name="password_confirmation" id="password_confirmation"
               class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring focus:ring-primary pr-12"
               placeholder="Confirm password" required>
        <span id="togglePassword2" class="absolute top-1/2 right-3 transform -translate-y-1/2 cursor-pointer text-gray-500" style="top: 15px;right: 15px;">
            <!-- Eye open -->
            <svg id="eyeOpen2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 
                         0 8.268 2.943 9.542 7-1.274 4.057-5.065 
                         7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <!-- Eye closed -->
            <svg id="eyeClosed2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 
                         0-8.27-2.944-9.544-7a9.968 9.968 0 
                         012.25-3.592m1.682-1.682A9.965 9.965 
                         0 0112 5c4.478 0 8.27 2.944 
                         9.544 7a9.973 9.973 0 01-4.423 
                         5.568M15 12a3 3 0 11-6 0 3 
                         3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3l18 18"/>
            </svg>
        </span>
    </div>
</div>

<script>
    function setupToggle(inputId, toggleId, eyeOpenId, eyeClosedId) {
        const input = document.getElementById(inputId);
        const toggle = document.getElementById(toggleId);
        const eyeOpen = document.getElementById(eyeOpenId);
        const eyeClosed = document.getElementById(eyeClosedId);

        toggle.addEventListener('click', () => {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            eyeOpen.classList.toggle('hidden', !isPassword);
            eyeClosed.classList.toggle('hidden', isPassword);
        });
    }

    setupToggle('password', 'togglePassword', 'eyeOpen1', 'eyeClosed1');
    setupToggle('password_confirmation', 'togglePassword2', 'eyeOpen2', 'eyeClosed2');
</script>



        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit"
                    class="px-8 py-4 text-white bg-primary hover:bg-primaryHover rounded-lg font-semibold text-[18px]">
                Create User
            </button>
        </div>
    </form>
</section>

@endsection
